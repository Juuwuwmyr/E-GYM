<?php

namespace App\Http\Controllers;

use App\Support\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PushSubscriptionController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        [$userId, $role] = $this->resolveActor($request);
        if ($userId === null) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized.'], 401);
        }

        if (!Schema::hasTable('push_subscriptions')) {
            return response()->json(['ok' => false, 'message' => 'Push table missing. Run php artisan migrate --force on server.'], 503);
        }

        $validated = $request->validate([
            'endpoint'        => 'required|url|max:2000',
            'keys.p256dh'     => 'required|string|max:255',
            'keys.auth'       => 'required|string|max:255',
            'contentEncoding' => 'nullable|string|max:32',
        ]);

        $endpoint = trim((string) $validated['endpoint']);
        $hash     = hash('sha256', $endpoint);
        $encoding = trim((string) ($validated['contentEncoding'] ?? 'aes128gcm')) ?: 'aes128gcm';

        $existing = DB::table('push_subscriptions')
            ->where('endpoint_hash', $hash)
            ->where('user_role', $role)
            ->where('user_id', $userId)
            ->first(['id']);

        $row = [
            'user_id'          => $userId,
            'user_role'        => $role,
            'endpoint'         => $endpoint,
            'public_key'       => trim((string) $validated['keys']['p256dh']),
            'auth_token'       => trim((string) $validated['keys']['auth']),
            'content_encoding' => substr($encoding, 0, 32),
            'user_agent'       => substr((string) $request->userAgent(), 0, 500),
            'updated_at'       => now(),
        ];

        if ($existing) {
            DB::table('push_subscriptions')->where('id', (int) $existing->id)->update($row);
        } else {
            $row['endpoint_hash'] = $hash;
            $row['created_at']    = now();
            DB::table('push_subscriptions')->insert($row);
        }

        return response()->json(['ok' => true, 'message' => 'Phone notifications enabled for this device.']);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        [$userId, $role] = $this->resolveActor($request);
        if ($userId === null) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized.'], 401);
        }

        if (!Schema::hasTable('push_subscriptions')) {
            return response()->json(['ok' => true]);
        }

        $validated = $request->validate([
            'endpoint' => 'required|string|max:2000',
        ]);

        $hash = hash('sha256', trim((string) $validated['endpoint']));

        DB::table('push_subscriptions')
            ->where('endpoint_hash', $hash)
            ->where('user_id', $userId)
            ->where('user_role', $role)
            ->delete();

        return response()->json(['ok' => true, 'message' => 'Notifications disabled on this device.']);
    }

    public function test(Request $request): JsonResponse
    {
        [$userId, $role] = $this->resolveActor($request);
        if ($userId === null) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized.'], 401);
        }

        if (!WebPushService::isConfigured()) {
            return response()->json([
                'ok'      => false,
                'message' => 'VAPID keys are not configured yet. Run php artisan pwa:vapid-keys on the server.',
            ], 422);
        }

        if (!Schema::hasTable('push_subscriptions')) {
            return response()->json(['ok' => false, 'message' => 'Push table missing. Run php artisan migrate --force.'], 503);
        }

        $hasSub = DB::table('push_subscriptions')
            ->where('user_id', $userId)
            ->where('user_role', $role)
            ->exists();

        if (!$hasSub) {
            return response()->json([
                'ok'      => false,
                'message' => 'No active push subscription yet. Tap "Enable Phone Alerts" first.',
            ], 404);
        }

        $targetUrl = $role === 'admin'
            ? route('admin.requests.index', [], false)
            : route('organizer.requests.index', [], false);

        $sent = WebPushService::sendToUser($userId, $role, [
            'title' => 'MGSO-GymSched Test Alert',
            'body'  => 'Mobile push notifications are active on this device!',
            'url'   => $targetUrl,
            'tag'   => 'mgso-test-' . time(),
        ]);

        return response()->json([
            'ok'      => $sent > 0,
            'sent'    => $sent,
            'message' => $sent > 0
                ? 'Test notification sent! Check your phone notification bar.'
                : 'Push service rejected or expired the subscription. Please re-enable alerts.',
        ], $sent > 0 ? 200 : 422);
    }

    /**
     * @return array{0: int|null, 1: string}
     */
    private function resolveActor(Request $request): array
    {
        if (str_starts_with(ltrim($request->path(), '/'), 'admin')) {
            $adminId = session('admin_id');
            return (isset($adminId) && is_numeric($adminId)) ? [(int) $adminId, 'admin'] : [null, 'admin'];
        }

        $organizerId = session('organizer_id');
        return (isset($organizerId) && is_numeric($organizerId)) ? [(int) $organizerId, 'organizer'] : [null, 'organizer'];
    }
}
