<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Support\DateRangeHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $year  = (int) $request->input('year', now()->format('Y'));
        $month = (int) $request->input('month', now()->format('n'));

        if ($month < 1 || $month > 12) {
            $month = (int) now()->format('n');
        }
        if ($year < 2020 || $year > 2100) {
            $year = (int) now()->format('Y');
        }

        $date = Carbon::create($year, $month, 1);

        try {
            $hasArch = Schema::hasColumn('gymnasium_schedules', 'archived_at');

            $monthQ = DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereIn('status', ['approved', 'reserved', 'completed'])
                ->orderBy('event_date')
                ->orderBy('start_time');
            DateRangeHelper::applyMonthOverlap($monthQ, $year, $month);
            if ($hasArch) {
                $monthQ->whereNull('archived_at');
            }
            $monthSchedules = $monthQ->get();

            $calEvents = [];
            foreach ($monthSchedules as $s) {
                foreach (DateRangeHelper::expandRowDaysInMonth($s, $year, $month) as $day) {
                    $calEvents[$day][] = $s;
                }
            }

            $upQ = DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereIn('status', ['approved', 'reserved'])
                ->orderBy('event_date')
                ->orderBy('start_time')
                ->limit(12);
            DateRangeHelper::applyActiveOrFuture($upQ, now()->toDateString());
            if ($hasArch) {
                $upQ->whereNull('archived_at');
            }
            $upcoming = $upQ->get();
        } catch (\Throwable) {
            $monthSchedules = collect();
            $calEvents      = [];
            $upcoming       = collect();
        }

        return view('organizer.schedule.index', compact(
            'monthSchedules',
            'calEvents',
            'upcoming',
            'year',
            'month',
            'date'
        ));
    }

    public function check(Request $request)
    {
        $request->validate([
            'check_date' => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required|after:start_time',
        ], [
            'end_time.after' => 'End time must be after start time.',
        ]);

        $confQ = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->where('start_time', '<', $request->end_time)
            ->where('end_time', '>', $request->start_time)
            ->orderBy('event_date')
            ->orderBy('start_time');
        DateRangeHelper::applyDateOverlap($confQ, $request->check_date);
        if (Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
            $confQ->whereNull('archived_at');
        }
        $conflicts = $confQ->get();

        $dateLabel = Carbon::parse($request->check_date)->format('F d, Y');
        $timeLabel = date('g:i A', strtotime($request->start_time)) . ' – ' . date('g:i A', strtotime($request->end_time));
        $available = $conflicts->isEmpty();

        $message = $available
            ? "{$dateLabel} ({$timeLabel}) is available for booking."
            : "{$dateLabel} ({$timeLabel}) overlaps with an existing scheduled event.";

        $targetDate = Carbon::parse($request->check_date);

        return redirect()->route('organizer.schedule.index', [
            'year'       => $targetDate->format('Y'),
            'month'      => $targetDate->format('n'),
            'check_date' => $request->check_date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
        ])->with('org_conflict_result', [
            'available'  => $available,
            'message'    => $message,
            'date'       => $request->check_date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'conflicts'  => $conflicts->toArray(),
        ]);
    }
}
