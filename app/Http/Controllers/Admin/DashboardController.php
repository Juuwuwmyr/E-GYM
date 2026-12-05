<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Live stats ────────────────────────────────────────────────
        $stats = [
            'total'     => DB::table('event_requests')->whereNull('deleted_at')->count(),
            'pending'   => DB::table('event_requests')->whereNull('deleted_at')->whereIn('status', ['pending', 'review'])->count(),
            'approved'  => DB::table('event_requests')->whereNull('deleted_at')->where('status', 'approved')->count(),
            'scheduled' => DB::table('gymnasium_schedules')->whereNull('deleted_at')->whereIn('status', ['approved', 'reserved'])->count(),
        ];

        // ── Recent requests (latest 8) ────────────────────────────────
        $recent = DB::table('event_requests as r')
            ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
            ->whereNull('r.deleted_at')
            ->orderByDesc('r.created_at')
            ->limit(8)
            ->select(
                'r.id',
                'r.reference_number as ref',
                'r.event_name as event',
                'r.event_purpose as purpose',
                'r.event_date',
                'r.status',
                'r.created_at',
                'u.name as org'
            )
            ->get()
            ->map(fn($r) => [
                'id'      => $r->id,
                'ref'     => $r->ref,
                'event'   => $r->event,
                'purpose' => $r->purpose ?? '—',
                'org'     => $r->org ?? '—',
                'date'    => \Carbon\Carbon::parse($r->event_date)->format('M d, Y'),
                'status'  => $r->status,
            ])
            ->toArray();

        // ── Upcoming scheduled events (next 30 days) ──────────────────
        $upcoming = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->where('event_date', '>=', now()->toDateString())
            ->where('event_date', '<=', now()->addDays(30)->toDateString())
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->limit(6)
            ->get()
            ->map(fn($s) => [
                'day'   => \Carbon\Carbon::parse($s->event_date)->format('d'),
                'mon'   => \Carbon\Carbon::parse($s->event_date)->format('M'),
                'title' => $s->event_title,
                'time'  => date('g:i A', strtotime($s->start_time)) . ' – ' . date('g:i A', strtotime($s->end_time)),
                'color' => $this->statusColor($s->status),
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
