<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

        $date          = \Carbon\Carbon::create($year, $month, 1);
        $hasArchivedAt = Schema::hasColumn('gymnasium_schedules', 'archived_at');

        $schedQuery = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved', 'completed'])
            ->whereYear('event_date', $year)
            ->whereMonth('event_date', $month)
            ->orderBy('event_date')
            ->orderBy('start_time');
        if ($hasArchivedAt) {
            $schedQuery->whereNull('archived_at');
        }
        $schedules = $schedQuery->get();

        $calEvents = [];
        foreach ($schedules as $s) {
            if (!isset($s->event_date)) {
                continue;
            }
            $day = (int) \Carbon\Carbon::parse($s->event_date)->format('j');
            if (!isset($calEvents[$day])) {
                $calEvents[$day] = [];
            }
            $calEvents[$day][] = $s;
        }

        $upcomingQuery = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->where('event_date', '>=', now()->toDateString())
            ->where('event_date', '<=', now()->addDays(30)->toDateString())
            ->orderBy('event_date')
            ->orderBy('start_time');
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

        return view('admin.schedule.index', compact(
            'calEvents', 'schedules', 'upcoming', 'archivedSchedules', 'stats', 'year', 'month', 'date'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'org'    => 'nullable|string|max:255',
            'date'   => 'required|date',
            'start'  => 'required|string|max:20',
            'end'    => 'required|string|max:20|after:start',
            'status' => 'nullable|in:approved,reserved,completed',
            'notes'  => 'nullable|string|max:1000',
        ], [
            'end.after' => 'End time must be after start time.',
        ]);

        DB::table('gymnasium_schedules')->insert([
            'event_title'    => trim($validated['title']),
            'organizer_name' => isset($validated['org']) ? trim($validated['org']) : null,
            'event_date'     => $validated['date'],
            'start_time'     => $validated['start'],
            'end_time'       => $validated['end'],
            'status'         => $validated['status'] ?? 'approved',
            'notes'          => $validated['notes'] ?? null,
            'created_by'     => session('admin_id'),
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $targetDate = \Carbon\Carbon::parse($validated['date']);
        $successMsg = '"' . trim($validated['title']) . '" added to the schedule.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $successMsg]);
        }

        return redirect()->route('admin.schedule.index', [
            'year'  => $targetDate->format('Y'),
            'month' => $targetDate->format('n'),
        ])->with('success', $successMsg);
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
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : redirect()->route('admin.schedule.index')->with('success', $msg);
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'check_date' => 'required|date',
            'start_time' => 'required|string|max:20',
            'end_time'   => 'required|string|max:20|after:start_time',
        ], [
            'end_time.after' => 'End time must be after start time.',
        ]);

        $conflicts = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->where('event_date', $validated['check_date'])
            ->whereIn('status', ['approved', 'reserved'])
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                  ->where('end_time', '>', $validated['start_time']);
            })
            ->get();

        $targetDate = \Carbon\Carbon::parse($validated['check_date']);
        $dateLabel  = $targetDate->format('F d, Y');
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
