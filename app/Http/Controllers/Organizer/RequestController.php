<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    public function index()
    {
        $organizerId = session('organizer_id');
        $status      = request('status');

        try {
            $query = DB::table('event_requests')
                ->where('organizer_id', $organizerId)
                ->whereNull('deleted_at')
                ->orderByDesc('created_at');

            if ($status && $status !== 'all') {
                $query->where('status', $status);
            }

            $requests = $query->get()->map(fn($r) => (array) $r)->toArray();

        } catch (\Throwable) {
            $requests = [];
        }

        $all = DB::table('event_requests')
            ->where('organizer_id', $organizerId)
            ->whereNull('deleted_at')
            ->get();

        $counts = [
            'total'    => $all->count(),
            'pending'  => $all->whereIn('status', ['pending', 'review'])->count(),
            'approved' => $all->where('status', 'approved')->count(),
            'rejected' => $all->where('status', 'rejected')->count(),
        ];

        return view('organizer.requests.index', compact('requests', 'counts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_name'         => 'required|string|max:255',
            'event_purpose'      => 'required|string|max:255',
            'event_description'  => 'nullable|string',
            'event_date'         => 'required|date|after_or_equal:' . now()->addDays(3)->toDateString(),
            'start_time'         => 'required',
            'end_time'           => 'required|after:start_time',
            'expected_attendees' => 'nullable|integer|min:1',
        ], [
            'event_date.after_or_equal' => 'Request must be submitted at least 3 days before the event date.',
            'end_time.after'            => 'End time must be after start time.',
        ]);

        $organizerId = session('organizer_id');
        $count       = DB::table('event_requests')->count() + 1;
        $refNumber   = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        // Check for schedule conflict
        $conflict = DB::table('gymnasium_schedules')
            ->where('event_date', $request->event_date)
            ->whereIn('status', ['approved', 'reserved'])
            ->whereNull('deleted_at')
            ->where(function ($q) use ($request) {
                $q->where(function ($q2) use ($request) {
                    $q2->where('start_time', '<', $request->end_time)
                       ->where('end_time',   '>', $request->start_time);
                });
            })->exists();

        DB::table('event_requests')->insert([
            'reference_number'  => $refNumber,
            'organizer_id'      => $organizerId,
            'event_name'        => $request->event_name,
            'event_purpose'     => $request->event_purpose,
            'event_description' => $request->event_description,
            'expected_attendees'=> $request->expected_attendees,
            'event_date'        => $request->event_date,
            'start_time'        => $request->start_time,
            'end_time'          => $request->end_time,
            'status'            => 'pending',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $message = $conflict
            ? "Request {$refNumber} submitted. A possible schedule conflict was detected — MGSO will review."
            : "Request {$refNumber} submitted successfully! MGSO will review your request.";

        return redirect()->route('organizer.requests.index')->with('success', $message);
    }

    public function cancel(int $id)
    {
        $organizerId = session('organizer_id');

        $req = DB::table('event_requests')
            ->where('id', $id)
            ->where('organizer_id', $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!$req) {
            return back()->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review'])) {
            return back()->with('error', 'Only pending or under-review requests can be cancelled.');
        }

        DB::table('event_requests')
            ->where('id', $id)
            ->update(['status' => 'cancelled', 'updated_at' => now()]);

        return back()->with('success', "Request {$req->reference_number} has been cancelled.");
    }
}
