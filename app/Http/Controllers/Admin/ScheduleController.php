<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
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

        $date          = Carbon::create($year, $month, 1);
        $hasArchivedAt = Schema::hasColumn('gymnasium_schedules', 'archived_at');

        $schedQuery = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved', 'completed'])
            ->orderBy('event_date')
            ->orderBy('start_time');
        DateRangeHelper::applyMonthOverlap($schedQuery, $year, $month);
        if ($hasArchivedAt) {
            $schedQuery->whereNull('archived_at');
        }
        $schedules = $schedQuery->get();

        $calEvents = [];
        foreach ($schedules as $s) {
            foreach (DateRangeHelper::expandRowDaysInMonth($s, $year, $month) as $day) {
                if (!isset($calEvents[$day])) {
                    $calEvents[$day] = [];
                }
                $calEvents[$day][] = $s;
            }
        }

        $upcomingQuery = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->orderBy('event_date')
            ->orderBy('start_time');
        DateRangeHelper::applyActiveOrFuture(
            $upcomingQuery,
            now()->toDateString(),
            now()->addDays(30)->toDateString()
        );
        if ($hasArchivedAt) {
            $upcomingQuery->whereNull('archived_at');
        }
        $upcoming = $upcomingQuery->get();

        $archivedSchedules = $hasArchivedAt
            ? DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereNotNull('archived_at')
                ->orderByDesc('archived_at')
                ->limit(25)
                ->get()
            : collect();

        $activeSchedBase = DB::table('gymnasium_schedules')->whereNull('deleted_at');
        if ($hasArchivedAt) {
            $activeSchedBase->whereNull('archived_at');
        }

        $stats = [
            'total'     => (clone $activeSchedBase)->count(),
            'approved'  => (clone $activeSchedBase)->where('status', 'approved')->count(),
            'reserved'  => (clone $activeSchedBase)->where('status', 'reserved')->count(),
            'completed' => (clone $activeSchedBase)->where('status', 'completed')->count(),
            'archived'  => $hasArchivedAt ? DB::table('gymnasium_schedules')->whereNull('deleted_at')->whereNotNull('archived_at')->count() : 0,
        ];

        $occupiedDates = DateRangeHelper::occupiedDatesMap(
            $date->copy()->subMonth()->startOfMonth()->toDateString(),
            $date->copy()->addMonths(12)->endOfMonth()->toDateString()
        );

        return view('admin.schedule.index', compact(
            'calEvents', 'schedules', 'upcoming', 'archivedSchedules', 'occupiedDates', 'stats', 'year', 'month', 'date'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'org'       => 'nullable|string|max:255',
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
            'start'     => 'required|string|max:20',
            'end'       => 'required|string|max:20|after:start',
            'status'    => 'nullable|in:approved,reserved,completed',
            'notes'     => 'nullable|string|max:1000',
        ], [
            'date_to.after_or_equal' => 'End date must be on or after start date.',
            'end.after'              => 'End time must be after start time.',
        ]);

        $from    = Carbon::parse($validated['date_from']);
        $to      = Carbon::parse($validated['date_to']);
        $isRange = $to->gt($from);
        $hasEnd  = DateRangeHelper::hasEndDateColumn('gymnasium_schedules');

        if ($isRange && !$hasEnd) {
            $msg = 'Multi-day schedules require the end_date column. Please run php artisan migrate.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withInput()->with('error', $msg);
        }

        $occupied = DateRangeHelper::findOccupiedSchedule($from->toDateString(), $to->toDateString());
        if ($occupied) {
            $rangeLbl = DateRangeHelper::formatDateRange($occupied->event_date, $occupied->end_date ?? null);
            $msg = "Cannot add schedule: \"{$occupied->event_title}\" already exists on {$rangeLbl}.";
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withInput()->with('error', $msg);
        }

        // Always insert ONE single row (with end_date when multi-day)
        $insert = [
            'event_title'    => trim($validated['title']),
            'organizer_name' => isset($validated['org']) && trim($validated['org']) !== '' ? trim($validated['org']) : null,
            'event_date'     => $from->toDateString(),
            'start_time'     => $validated['start'],
            'end_time'       => $validated['end'],
            'status'         => $validated['status'] ?? 'approved',
            'notes'          => $validated['notes'] ?? null,
            'created_by'     => session('admin_id'),
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        if ($hasEnd) {
            $insert['end_date'] = $isRange ? $to->toDateString() : null;
        }

        DB::table('gymnasium_schedules')->insert($insert);

        $daysCount = $from->diffInDays($to) + 1;
        $label = $isRange
            ? '"' . trim($validated['title']) . '" added (' . DateRangeHelper::formatDateRange($from->toDateString(), $to->toDateString()) . ', ' . $daysCount . ' days).'
            : '"' . trim($validated['title']) . '" added to the schedule.';

        ActivityLogger::admin($request, 'Schedule Added', 'Gym Schedule',
            '"' . trim($validated['title']) . '" added for ' . DateRangeHelper::formatDateRange($from->toDateString(), $to->toDateString()) . '.',
            'success', 'GymnasiumSchedule');

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $label]);
        }

        return redirect()->route('admin.schedule.index', [
            'year'  => $from->format('Y'),
            'month' => $from->format('n'),
        ])->with('success', $label);
    }

    public function update(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Invalid schedule ID.'], 422)
                : redirect()->route('admin.schedule.index')->with('error', 'Invalid schedule ID.');
        }

        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'org'       => 'nullable|string|max:255',
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
            'start'     => 'required|string|max:20',
            'end'       => 'required|string|max:20|after:start',
            'status'    => 'nullable|in:approved,reserved,completed',
            'notes'     => 'nullable|string|max:1000',
        ], [
            'date_to.after_or_equal' => 'End date must be on or after start date.',
            'end.after'              => 'End time must be after start time.',
        ]);

        $s = DB::table('gymnasium_schedules')
            ->where('id', (int) $id)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($s) || !isset($s->id)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Schedule entry not found.'], 404)
                : redirect()->route('admin.schedule.index')->with('error', 'Schedule entry not found.');
        }

        if (!empty($s->event_request_id)) {
            $msg = 'Events from organizer requests cannot be edited by admin.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 403)
                : redirect()->route('admin.schedule.index')->with('error', $msg);
        }

        $from    = Carbon::parse($validated['date_from']);
        $to      = Carbon::parse($validated['date_to']);
        $isRange = $to->gt($from);
        $hasEnd  = DateRangeHelper::hasEndDateColumn('gymnasium_schedules');

        if ($isRange && !$hasEnd) {
            $msg = 'Multi-day schedules require the end_date column. Please run php artisan migrate.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withInput()->with('error', $msg);
        }

        $newStatus = $validated['status'] ?? $s->status;
        if (in_array($newStatus, ['approved', 'reserved'], true)) {
            $occupied = DateRangeHelper::findOccupiedSchedule($from->toDateString(), $to->toDateString(), null, (int) $id);
            if ($occupied) {
                $rangeLbl = DateRangeHelper::formatDateRange($occupied->event_date, $occupied->end_date ?? null);
                $msg = "Cannot update schedule: \"{$occupied->event_title}\" already occupies {$rangeLbl}.";
                return $request->expectsJson()
                    ? response()->json(['ok' => false, 'message' => $msg], 422)
                    : back()->withInput()->with('error', $msg);
            }
        }

        $cleanTitle = trim($validated['title']);
        $endDateVal = $isRange ? $to->toDateString() : null;

        DB::transaction(function () use ($s, $validated, $from, $endDateVal, $hasEnd, $newStatus, $cleanTitle) {
            $schedUpdate = [
                'event_title'    => $cleanTitle,
                'organizer_name' => isset($validated['org']) && trim($validated['org']) !== '' ? trim($validated['org']) : null,
                'event_date'     => $from->toDateString(),
                'start_time'     => $validated['start'],
                'end_time'       => $validated['end'],
                'status'         => $newStatus,
                'notes'          => isset($validated['notes']) && trim($validated['notes']) !== '' ? trim($validated['notes']) : null,
                'updated_at'     => now(),
            ];
            if ($hasEnd) {
                $schedUpdate['end_date'] = $endDateVal;
            }

            DB::table('gymnasium_schedules')->where('id', (int) $s->id)->update($schedUpdate);
        });

        $label = '"' . $cleanTitle . '" updated successfully.';

        ActivityLogger::admin($request, 'Schedule Updated', 'Gym Schedule',
            '"' . $cleanTitle . '" updated to ' . DateRangeHelper::formatDateRange($from->toDateString(), $to->toDateString()) . ' (' . $newStatus . ').',
            'info', 'GymnasiumSchedule', (int) $s->id);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $label]);
        }

        return redirect()->route('admin.schedule.index', [
            'year'  => $from->format('Y'),
            'month' => $from->format('n'),
        ])->with('success', $label);
    }

    public function destroy(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Invalid schedule ID.'], 422);
            }
            return redirect()->route('admin.schedule.index')->with('error', 'Invalid schedule ID.');
        }

        $s = DB::table('gymnasium_schedules')
            ->where('id', (int) $id)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($s) || !isset($s->id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Schedule entry not found.'], 404);
            }
            return redirect()->route('admin.schedule.index')->with('error', 'Schedule entry not found.');
        }

        DB::table('gymnasium_schedules')
            ->where('id', (int) $id)
            ->update(['deleted_at' => now()]);

        ActivityLogger::admin($request, 'Schedule Deleted', 'Gym Schedule',
            '"' . ($s->event_title ?? 'Event') . '" permanently removed from the schedule.',
            'danger', 'GymnasiumSchedule', (int) $id);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Event removed from the schedule.']);
        }

        return redirect()->route('admin.schedule.index')
            ->with('success', 'Event removed from the schedule.');
    }

    public function archive(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            $msg = 'Invalid schedule ID.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->route('admin.schedule.index')->with('error', $msg);
        }

        if (!Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
            $msg = 'Archive column is not migrated yet. Please run php artisan migrate.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->route('admin.schedule.index')->with('error', $msg);
        }

        $s = DB::table('gymnasium_schedules')->where('id', (int) $id)->whereNull('deleted_at')->first();
        if (!isset($s) || !isset($s->id)) {
            $msg = 'Schedule entry not found.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 404)
                : redirect()->route('admin.schedule.index')->with('error', $msg);
        }

        DB::table('gymnasium_schedules')->where('id', (int) $id)->update([
            'archived_at' => now(),
            'updated_at'  => now(),
        ]);

        $msg = '"' . ($s->event_title ?? 'Event') . '" archived.';

        ActivityLogger::admin($request, 'Schedule Archived', 'Gym Schedule',
            '"' . ($s->event_title ?? 'Event') . '" archived from the schedule.',
            'info', 'GymnasiumSchedule', (int) $id);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : redirect()->route('admin.schedule.index')->with('success', $msg);
    }

    public function restore(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            $msg = 'Invalid schedule ID.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->route('admin.schedule.index')->with('error', $msg);
        }

        if (!Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
            $msg = 'Archive column is not migrated yet.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->route('admin.schedule.index')->with('error', $msg);
        }

        $s = DB::table('gymnasium_schedules')->where('id', (int) $id)->whereNull('deleted_at')->first();
        if (!isset($s) || !isset($s->id)) {
            $msg = 'Schedule entry not found.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 404)
                : redirect()->route('admin.schedule.index')->with('error', $msg);
        }

        DB::table('gymnasium_schedules')->where('id', (int) $id)->update([
            'archived_at' => null,
            'updated_at'  => now(),
        ]);

        $msg = '"' . ($s->event_title ?? 'Event') . '" restored to schedule.';

        ActivityLogger::admin($request, 'Schedule Restored', 'Gym Schedule',
            '"' . ($s->event_title ?? 'Event') . '" restored to the schedule.',
            'success', 'GymnasiumSchedule', (int) $id);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : redirect()->route('admin.schedule.index')->with('success', $msg);
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'check_date'    => 'required|date',
            'check_date_to' => 'nullable|date|after_or_equal:check_date',
            'start_time'    => 'required|string|max:20',
            'end_time'      => 'required|string|max:20|after:start_time',
        ], [
            'end_time.after' => 'End time must be after start time.',
        ]);

        $fromDate = $validated['check_date'];
        $toDate   = $validated['check_date_to'] ?? $fromDate;

        $q = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                  ->where('end_time', '>', $validated['start_time']);
            });

        if (Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
            $q->whereNull('archived_at');
        }

        DateRangeHelper::applyDateOverlap($q, $fromDate, $toDate);
        $conflicts = $q->get();

        $targetDate = Carbon::parse($fromDate);
        $dateLabel  = DateRangeHelper::formatDateRange($fromDate, $toDate !== $fromDate ? $toDate : null, 'F d, Y');
        $available  = $conflicts->isEmpty();

        if ($available) {
            $message = "{$dateLabel} ({$validated['start_time']} – {$validated['end_time']}) is available for booking.";
        } else {
            $titles  = $conflicts->pluck('event_title')->join(', ');
            $message = "{$dateLabel} has a conflict with: {$titles}. Please choose another date or time.";
        }

        return redirect()->route('admin.schedule.index', [
            'year'  => $targetDate->format('Y'),
            'month' => $targetDate->format('n'),
        ])->with('conflict_result', [
            'available' => $available,
            'message'   => $message,
            'conflicts' => $conflicts->toArray(),
        ]);
    }
}
