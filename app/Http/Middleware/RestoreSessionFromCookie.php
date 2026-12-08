<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restores PHP session from a persistent remember-me cookie when the
 * session has been lost (browser closed/tab closed/session expired).
 *
 * Runs INSIDE the web middleware group so the session driver and
 * cookie decryption are both available.
 */
class RestoreSessionFromCookie
{
    public const ADMIN_COOKIE     = 'mgso_admin_remember';
    public const ORGANIZER_COOKIE = 'mgso_org_remember';
    public const TTL_MINUTES      = 60 * 24 * 7; // 7 days in minutes

    public function handle(Request $request, Closure $next): Response
    {
        // Only attempt restore on web requests (not API / health checks)
        if ($request->is('up', 'api/*')) {
            return $next($request);
        }

        // ── Restore ADMIN session ──────────────────────────────────
        if (!$request->session()->get('admin_logged_in')) {
            $rawCookie = $request->cookie(self::ADMIN_COOKIE);
            if ($rawCookie) {
                $this->restoreAdmin($request, (string) $rawCookie);
            }
        }

        // ── Restore ORGANIZER session ──────────────────────────────
        if (!$request->session()->get('organizer_id')) {
            $rawCookie = $request->cookie(self::ORGANIZER_COOKIE);
            if ($rawCookie) {
                $this->restoreOrganizer($request, (string) $rawCookie);
            }
        }

        return $next($request);
    }

    // ─────────────────────────────────────────────────────────────

    private function restoreAdmin(Request $request, string $raw): void
    {
        try {
            $payload = $this->decode($raw);
            if (!$payload) return;

            $user = DB::table('users')
                ->where('id', (int) $payload['id'])
                ->whereIn('role', ['admin', 'staff'])
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->first();

            if (!$user) return;
            if (!$this->verifyToken($payload['token'], $user)) return;

            $request->session()->put([
                'admin_logged_in' => true,
                'admin_id'        => (int) $user->id,
                'admin_name'      => $user->name,
                'admin_email'     => $user->email,
                'admin_role'      => $user->role,
            ]);
            $request->session()->save();

        } catch (\Throwable $e) {
            // Never break the request
        }
    }

    private function restoreOrganizer(Request $request, string $raw): void
    {
        try {
            $payload = $this->decode($raw);
            if (!$payload) return;

            $user = DB::table('users')
                ->where('id', (int) $payload['id'])
                ->where('role', 'organizer')
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->first();

            if (!$user) return;
            if (!$this->verifyToken($payload['token'], $user)) return;

            $request->session()->put([
                'organizer_id'    => (int) $user->id,
                'organizer_name'  => $user->name,
                'organizer_email' => $user->email,
            ]);
            $request->session()->save();

        } catch (\Throwable $e) {
            // Never break the request
        }
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function decode(string $raw): ?array
    {
        $decoded = base64_decode($raw, true);
        if ($decoded === false) return null;

        $payload = json_decode($decoded, true);
        if (!is_array($payload)) return null;
        if (empty($payload['id']) || empty($payload['token'])) return null;

        return $payload;
    }

    private function verifyToken(string $token, object $user): bool
    {
        $expected = hash_hmac(
            'sha256',
            $user->id . $user->email . $user->password,
            config('app.key')
        );
        return hash_equals($expected, $token);
    }

    // ── Static helper used by controllers to build the payload ────

    public static function buildPayload(object $user): string
    {
        $token = hash_hmac(
            'sha256',
            $user->id . $user->email . $user->password,
            config('app.key')
        );
        return base64_encode(json_encode(['id' => $user->id, 'token' => $token]));
    }
}
