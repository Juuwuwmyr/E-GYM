<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DateRangeHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $hasReqArch   = Schema::hasColumn('event_requests', 'archived_at');
        $hasSchedArch = Schema::hasColumn('gymnasium_schedules', 'archived_at');

        $reqBase = DB::table('event_requests')->whereNull('deleted_at');
        if ($hasReqArch) {
            $reqBase->whereNull('archived_at');
        }
        $schedBase = DB::table('gymnasium_schedules')->whereNull('deleted_at')->whereIn('status', ['approved', 'reserved']);
        if ($hasSchedArch) {
            $schedBase->whereNull('archived_at');
        }

        // ── Live stats ────────────────────────────────────────────────
        $stats = [
            'total'     => (clone $reqBase)->count(),
            'pending'   => (clone $reqBase)->whereIn('status', ['pending', 'review'])->count(),
            'approved'  => (clone $reqBase)->where('status', 'approved')->count(),
            'scheduled' => (clone $schedBase)->count(),
        ];

        // ── Recent requests (latest 8) ────────────────────────────────
        $recentCols = [
            'r.id',
            'r.reference_number as ref',
            'r.event_name as event',
            'r.event_purpose as purpose',
            'r.event_date',
            'r.status',
            'r.created_at',
            'u.name as org',
        ];
        if (DateRangeHelper::hasEndDateColumn('event_requests')) {
            $recentCols[] = 'r.end_date';
        }
        $recent = DB::table('event_requests as r')
            ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
            ->whereNull('r.deleted_at')
            ->orderByDesc('r.created_at')
            ->limit(8)
            ->select($recentCols)
            ->get()
            ->map(fn($r) => [
                'id'      => $r->id ?? 0,
                'ref'     => $r->ref ?? '—',
                'event'   => $r->event ?? '—',
                'purpose' => $r->purpose ?? '—',
                'org'     => $r->org ?? '—',
                'date'    => isset($r->event_date) ? DateRangeHelper::formatDateRange($r->event_date, $r->end_date ?? null) : '—',
                'status'  => $r->status ?? 'pending',
            ])
            ->toArray();

        // ── Upcoming scheduled events (next 30 days) ──────────────────
        $upQ = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->limit(6);
        DateRangeHelper::applyActiveOrFuture($upQ, now()->toDateString(), now()->addDays(30)->toDateString());
        if ($hasSchedArch) {
            $upQ->whereNull('archived_at');
        }
        $upcoming = $upQ->get()
            ->map(fn($s) => [
                'day'   => isset($s->event_date) ? \Carbon\Carbon::parse($s->event_date)->format('d') : '—',
                'mon'   => isset($s->event_date) ? \Carbon\Carbon::parse($s->event_date)->format('M') : '—',
                'title' => $s->event_title ?? 'Untitled Event',
                'time'  => (isset($s->start_time) && isset($s->end_time))
                    ? date('g:i A', strtotime($s->start_time)) . ' – ' . date('g:i A', strtotime($s->end_time))
                    : '—',
                'color' => $this->statusColor($s->status ?? 'pending'),
            ])
            ->toArray();

        return view('admin.dashboard.index', compact('stats', 'recent', 'upcoming'));
    }

    private function statusColor(string $status): string
    {
        return match($status) {
            'approved' => '#10B981',
            'reserved' => '#3B82F6',
            'completed'=> '#94A3B8',
            default    => '#F59E0B',
        };
    }
}
