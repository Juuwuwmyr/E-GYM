<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Support\DateRangeHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $id        = (int) $organizerId;
        $stats     = $this->getStats($id);
        $requests  = $this->getRequests($id);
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
                ->orderByDesc('updated_at')
                ->limit(5)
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
            $q = DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereIn('status', ['approved', 'reserved'])
                ->orderBy('event_date')
                ->orderBy('start_time')
                ->limit(5);
            DateRangeHelper::applyActiveOrFuture($q, now()->toDateString());
            if (Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
                $q->whereNull('archived_at');
            }
            return $q->get()
                ->map(fn($r) => (array) $r)
                ->toArray();
        } catch (\Throwable) {
            return [];
        }
    }
}
