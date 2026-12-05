<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $organizerId = session('organizer_id');

        $stats     = $this->getStats($organizerId);
        $requests  = $this->getRequests($organizerId);
        $schedules = $this->getSchedules();

        return view('organizer.dashboard', compact('stats', 'requests', 'schedules'));
    }

    private function getStats(int $id): array
    {
        try {
            $all = DB::table('event_requests')
                ->where('organizer_id', $id)
                ->whereNull('deleted_at')
                ->get();

            return [
                'total'    => $all->count(),
                'pending'  => $all->whereIn('status', ['pending', 'review'])->count(),
                'approved' => $all->where('status', 'approved')->count(),
                'rejected' => $all->where('status', 'rejected')->count(),
            ];
        } catch (\Throwable) {
            return ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
        }
    }

    private function getRequests(int $id): array
    {
        try {
            return DB::table('event_requests')
                ->where('organizer_id', $id)
                ->whereNull('deleted_at')
                ->orderByDesc('created_at')
                ->limit(10)
                ->get()
                ->map(fn($r) => (array) $r)
                ->toArray();
        } catch (\Throwable) {
            return [];
        }
    }

    private function getSchedules(): array
    {
        try {
            return DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereIn('status', ['approved', 'reserved'])
                ->where('event_date', '>=', now()->toDateString())
                ->orderBy('event_date')
                ->orderBy('start_time')
                ->limit(6)
                ->get()
                ->map(fn($r) => (array) $r)
                ->toArray();
        } catch (\Throwable) {
            return [];
        }
    }
}
