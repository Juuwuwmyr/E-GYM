<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // Which month/year to display
        $year  = (int) $request->input('year',  now()->format('Y'));
        $month = (int) $request->input('month', now()->format('n'));

        // Clamp navigation
        $date = \Carbon\Carbon::create($year, $month, 1);

        // All active schedules for this month from DB
        $schedules = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved', 'completed'])
            ->whereYear('event_date', $year)
            ->whereMonth('event_date', $month)
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get();

        // Map to calendar: keyed by day number
        $calEvents = [];
        foreach ($schedules as $s) {
            $day = (int) \Carbon\Carbon::parse($s->event_date)->format('j');
            if (!isset($calEvents[$day])) $calEvents[$day] = [];
            $calEvents[$day][] = $s;
        }

        // Upcoming schedules (next 30 days) for the sidebar list
        $upcoming = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->where('event_date', '>=', now()->toDateString())
            ->where('event_date', '<=', now()->addDays(30)->toDateString())
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get();

        // Stats
        $stats = [
            'total'     => DB::table('gymnasium_schedules')->whereNull('deleted_at')->count(),
            'approved'  => DB::table('gymnasium_schedules')->whereNull('deleted_at')->where('status','approved')->count(),
            'reserved'  => DB::table('gymnasium_schedules')->whereNull('deleted_at')->where('status','reserved')->count(),
            'completed' => DB::table('gymnasium_schedules')->whereNull('deleted_at')->where('status','completed')->count(),
        ];

        return view('admin.schedule.index', compact(
            'calEvents', 'schedules', 'upcoming', 'stats', 'year', 'month', 'date'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'date'   => 'required|date',
            'start'  => 'required',
            'end'    => 'required',
        ]);

        DB::table('gymnasium_schedules')->insert([
            'event_title'      => $request->title,
            'organizer_name'   => $request->org,
            'event_date'       => $request->date,
            'start_time'       => $request->start,
            'end_time'         => $request->end,
            'status'           => $request->status ?? 'approved',
            'notes'            => $request->notes,
            'created_by'       => session('admin_id'),
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect()->route('admin.schedule.index', [
            'year'  => \Carbon\Carbon::parse($request->date)->format('Y'),
            'month' => \Carbon\Carbon::parse($request->date)->format('n'),
        ])->with('success', '"' . $request->title . '" added to the schedule.');
    }

    public function destroy(string $id)
    {
        $s = DB::table('gymnasium_schedules')->where('id', $id)->first();

        DB::table('gymnasium_schedules')
            ->where('id', $id)
            ->update(['deleted_at' => now()]);

        return redirect()->route('admin.schedule.index')
            ->with('success', 'Event removed from the schedule.');
    }

    public function check(Request $request)
    {
        $request->validate([
            'check_date' => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        $conflicts = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->where('event_date', $request->check_date)
            ->whereIn('status', ['approved', 'reserved'])
            ->where(function ($q) use ($request) {
                $q->where(function ($q2) use ($request) {
                    $q2->where('start_time', '<', $request->end_time)
                       ->where('end_time',   '>', $request->start_time);
                });
            })
            ->get();

        $dateLabel = \Carbon\Carbon::parse($request->check_date)->format('F d, Y');
        $available = $conflicts->isEmpty();

        if ($available) {
            $message = "{$dateLabel} ({$request->start_time} – {$request->end_time}) is available for booking.";
        } else {
            $titles  = $conflicts->pluck('event_title')->join(', ');
            $message = "{$dateLabel} has a conflict with: {$titles}. Please choose another date or time.";
        }

        return redirect()->route('admin.schedule.index', [
            'year'  => \Carbon\Carbon::parse($request->check_date)->format('Y'),
            'month' => \Carbon\Carbon::parse($request->check_date)->format('n'),
        ])->with('conflict_result', [
            'available' => $available,
            'message'   => $message,
            'conflicts' => $conflicts->toArray(),
        ]);
    }
}
