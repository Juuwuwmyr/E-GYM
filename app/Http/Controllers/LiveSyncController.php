<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LiveSyncController extends Controller
{
    public function adminSync(Request $request): JsonResponse
    {
        $adminId = session('admin_id');
        if (!isset($adminId) || !is_numeric($adminId)) {
            return response()->json(['authenticated' => false], 401);
        }

        try {
            $reqAgg = DB::table('event_requests')
                ->whereNull('deleted_at')
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN status IN ('pending','review') THEN 1 ELSE 0 END) as pending_cnt,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_cnt,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_cnt,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_cnt,
                    SUM(CASE WHEN status = 'rescheduled' THEN 1 ELSE 0 END) as rescheduled_cnt,
                    COALESCE(MAX(updated_at), '') as max_upd
                ")
                ->first();

            $schedAgg = DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->selectRaw("COUNT(*) as total, COALESCE(MAX(updated_at), '') as max_upd")
                ->first();

            $userAgg = DB::table('users')
                ->whereNull('deleted_at')
                ->selectRaw("COUNT(*) as total, COALESCE(MAX(updated_at), '') as max_upd")
                ->first();

            $pendingCount = isset($reqAgg->pending_cnt) ? (int) $reqAgg->pending_cnt : 0;

            $checksum = md5(json_encode([
                'rt' => (int) ($reqAgg->total ?? 0),
                'rp' => $pendingCount,
                'ra' => (int) ($reqAgg->approved_cnt ?? 0),
                'rr' => (int) ($reqAgg->rejected_cnt ?? 0),
                'rc' => (int) ($reqAgg->cancelled_cnt ?? 0),
                'rs' => (int) ($reqAgg->rescheduled_cnt ?? 0),
                'ru' => (string) ($reqAgg->max_upd ?? ''),
                'st' => (int) ($schedAgg->total ?? 0),
                'su' => (string) ($schedAgg->max_upd ?? ''),
                'ut' => (int) ($userAgg->total ?? 0),
                'uu' => (string) ($userAgg->max_upd ?? ''),
            ]));

            $navNotifs = DB::table('event_requests as r')
                ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
                ->whereNull('r.deleted_at')
                ->whereIn('r.status', ['pending', 'review'])
                ->orderByDesc('r.created_at')
                ->limit(5)
                ->select('r.id', 'r.reference_number', 'r.event_name', 'r.status', 'r.created_at', 'u.name as org')
                ->get()
                ->map(fn($n) => [
                    'id'       => (int) $n->id,
                    'ref'      => (string) $n->reference_number,
                    'title'    => Str::limit((string) $n->event_name, 35),
                    'status'   => (string) $n->status,
                    'org'      => (string) ($n->org ?? '—'),
                    'time_ago' => isset($n->created_at) ? Carbon::parse($n->created_at)->diffForHumans() : '',
                    'url'      => route('admin.requests.index') . '?status=' . urlencode((string) $n->status),
                ])
                ->values()
                ->all();

            $navRecent = DB::table('event_requests as r')
                ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
                ->whereNull('r.deleted_at')
                ->whereIn('r.status', ['approved', 'rejected', 'cancelled', 'rescheduled'])
                ->orderByDesc('r.updated_at')
                ->limit(5)
                ->select('r.id', 'r.reference_number', 'r.event_name', 'r.status', 'r.updated_at', 'u.name as org')
                ->get()
                ->map(fn($n) => [
                    'id'       => (int) $n->id,
                    'ref'      => (string) $n->reference_number,
                    'title'    => Str::limit((string) $n->event_name, 35),
                    'status'   => (string) $n->status,
                    'org'      => (string) ($n->org ?? '—'),
                    'time_ago' => isset($n->updated_at) ? Carbon::parse($n->updated_at)->diffForHumans() : '',
                    'url'      => route('admin.requests.index') . '?q=' . urlencode((string) $n->reference_number),
                ])
                ->values()
                ->all();

            $latestRow = DB::table('event_requests as r')
                ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
                ->whereNull('r.deleted_at')
                ->orderByDesc('r.updated_at')
                ->select('r.id', 'r.reference_number', 'r.event_name', 'r.status', 'r.updated_at', 'u.name as org')
                ->first();

            $latestEvent = null;
            if (isset($latestRow) && isset($latestRow->id)) {
                $latestEvent = [
                    'id'     => (int) $latestRow->id,
                    'key'    => $latestRow->id . ':' . $latestRow->status . ':' . (string) $latestRow->updated_at,
                    'ref'    => (string) $latestRow->reference_number,
                    'event'  => Str::limit((string) $latestRow->event_name, 40),
                    'status' => (string) $latestRow->status,
                    'org'    => (string) ($latestRow->org ?? 'Organizer'),
                    'ts'     => isset($latestRow->updated_at) ? strtotime((string) $latestRow->updated_at) : 0,
                ];
            }

            return response()->json([
                'authenticated' => true,
                'checksum'      => $checksum,
                'pending_count' => $pendingCount,
                'nav_notifs'    => $navNotifs,
                'nav_recent'    => $navRecent,
                'latest_event'  => $latestEvent,
            ]);
        } catch (\Throwable) {
            return response()->json(['authenticated' => true, 'error' => 'sync_failed'], 500);
        }
    }

    public function organizerSync(Request $request): JsonResponse
    {
        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return response()->json(['authenticated' => false], 401);
        }

        $oid = (int) $organizerId;

        try {
            $myAgg = DB::table('event_requests')
                ->where('organizer_id', $oid)
                ->whereNull('deleted_at')
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_cnt,
                    SUM(CASE WHEN status = 'review' THEN 1 ELSE 0 END) as review_cnt,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_cnt,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_cnt,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_cnt,
                    SUM(CASE WHEN status = 'rescheduled' THEN 1 ELSE 0 END) as rescheduled_cnt,
                    COALESCE(MAX(updated_at), '') as max_upd
                ")
                ->first();

            $schedAgg = DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->selectRaw("COUNT(*) as total, COALESCE(MAX(updated_at), '') as max_upd")
                ->first();

            $unreadCount = DB::table('event_requests')
                ->where('organizer_id', $oid)
                ->whereNull('deleted_at')
                ->whereIn('status', ['approved', 'rejected', 'review', 'cancelled', 'rescheduled'])
                ->where('updated_at', '>=', now()->subDays(7))
                ->count();

            $checksum = md5(json_encode([
                'mt'  => (int) ($myAgg->total ?? 0),
                'mp'  => (int) ($myAgg->pending_cnt ?? 0),
                'mr'  => (int) ($myAgg->review_cnt ?? 0),
                'ma'  => (int) ($myAgg->approved_cnt ?? 0),
                'mj'  => (int) ($myAgg->rejected_cnt ?? 0),
                'mc'  => (int) ($myAgg->cancelled_cnt ?? 0),
                'ms'  => (int) ($myAgg->rescheduled_cnt ?? 0),
                'mu'  => (string) ($myAgg->max_upd ?? ''),
                'st'  => (int) ($schedAgg->total ?? 0),
                'su'  => (string) ($schedAgg->max_upd ?? ''),
            ]));

            $navNotifs = DB::table('event_requests')
                ->where('organizer_id', $oid)
                ->whereNull('deleted_at')
                ->orderByDesc('updated_at')
                ->limit(6)
                ->get()
                ->map(function ($on) {
                    $subnote = '';
                    $subnoteColor = '#64748B';
                    if (!empty($on->admin_remarks)) {
                        $subnote = Str::limit((string) $on->admin_remarks, 48);
                        $subnoteColor = '#065F46';
                    } elseif (!empty($on->rejection_reason)) {
                        $subnote = Str::limit((string) $on->rejection_reason, 48);
                        $subnoteColor = '#991B1B';
                    }

                    return [
                        'id'            => (int) $on->id,
                        'ref'           => (string) $on->reference_number,
                        'title'         => Str::limit((string) $on->event_name, 32),
                        'status'        => (string) $on->status,
                        'status_label'  => $on->status === 'review' ? 'For Review' : ucfirst((string) $on->status),
                        'subnote'       => $subnote,
                        'subnote_color' => $subnoteColor,
                        'time_ago'      => isset($on->updated_at) ? Carbon::parse($on->updated_at)->diffForHumans() : '',
                        'url'           => route('organizer.requests.index') . '?q=' . urlencode((string) $on->reference_number),
                    ];
                })
                ->values()
                ->all();

            $latestRow = DB::table('event_requests')
                ->where('organizer_id', $oid)
                ->whereNull('deleted_at')
                ->orderByDesc('updated_at')
                ->first();

            $latestEvent = null;
            if (isset($latestRow) && isset($latestRow->id)) {
                $latestEvent = [
                    'id'     => (int) $latestRow->id,
                    'key'    => $latestRow->id . ':' . $latestRow->status . ':' . (string) $latestRow->updated_at,
                    'ref'    => (string) $latestRow->reference_number,
                    'event'  => Str::limit((string) $latestRow->event_name, 40),
                    'status' => (string) $latestRow->status,
                    'ts'     => isset($latestRow->updated_at) ? strtotime((string) $latestRow->updated_at) : 0,
                ];
            }

            return response()->json([
                'authenticated' => true,
                'checksum'      => $checksum,
                'unread_count'  => (int) $unreadCount,
                'nav_notifs'    => $navNotifs,
                'latest_event'  => $latestEvent,
            ]);
        } catch (\Throwable) {
            return response()->json(['authenticated' => true, 'error' => 'sync_failed'], 500);
        }
    }
}
