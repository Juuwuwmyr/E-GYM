<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RequestController extends Controller
{
    public function index()
    {
        $organizerId = session('organizer_id');
        $status      = request('status');
        $search      = trim((string) request('q', ''));

        try {
            $query = DB::table('event_requests')
                ->where('organizer_id', $organizerId)
                ->whereNull('deleted_at')
                ->orderByDesc('created_at');

            if ($status && $status !== 'all') {
                $query->where('status', $status);
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('event_name', 'like', "%{$search}%")
                      ->orWhere('reference_number', 'like', "%{$search}%")
                      ->orWhere('event_purpose', 'like', "%{$search}%");
                });
            }

            $requests = $query->get()->map(fn($r) => (array) $r)->toArray();

            $all = DB::table('event_requests')
                ->where('organizer_id', $organizerId)
                ->whereNull('deleted_at')
                ->get();
        } catch (\Throwable) {
            $requests = [];
            $all      = collect();
        }

        $counts = [
            'all'         => $all->count(),
            'total'       => $all->count(),
            'pending'     => $all->where('status', 'pending')->count(),
            'review'      => $all->where('status', 'review')->count(),
            'approved'    => $all->where('status', 'approved')->count(),
            'rejected'    => $all->where('status', 'rejected')->count(),
            'cancelled'   => $all->where('status', 'cancelled')->count(),
            'rescheduled' => $all->where('status', 'rescheduled')->count(),
        ];

        return view('organizer.requests.index', compact('requests', 'counts', 'search'));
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

    public function cancel(Request $request, int $id)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|min:5|max:1000',
        ], [
            'cancellation_reason.required' => 'Please provide a reason for cancelling.',
            'cancellation_reason.min'      => 'Cancellation reason must be at least 5 characters.',
        ]);

        $organizerId = session('organizer_id');

        $req = DB::table('event_requests')
            ->where('id', $id)
            ->where('organizer_id', $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!$req) {
            return back()->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review', 'approved'])) {
            return back()->with('error', 'This request can no longer be cancelled.');
        }

        DB::table('event_requests')
            ->where('id', $id)
            ->update([
                'status'              => 'cancelled',
                'cancellation_reason' => $request->cancellation_reason,
                'updated_at'          => now(),
            ]);

        // Free any approved/reserved gymnasium schedule slot linked to this request
        DB::table('gymnasium_schedules')
            ->where('event_request_id', $id)
            ->whereNull('deleted_at')
            ->update([
                'status'     => 'cancelled',
                'updated_at' => now(),
            ]);

        return back()->with('success', "Request {$req->reference_number} has been cancelled.");
    }

    public function reschedule(Request $request, int $id)
    {
        $request->validate([
            'rescheduled_date'       => 'required|date|after_or_equal:' . now()->addDays(3)->toDateString(),
            'rescheduled_start_time' => 'required',
            'rescheduled_end_time'   => 'required|after:rescheduled_start_time',
            'reschedule_reason'      => 'required|string|min:5|max:1000',
        ], [
            'rescheduled_date.after_or_equal' => 'New schedule date must be at least 3 days from today.',
            'rescheduled_end_time.after'      => 'End time must be after start time.',
            'reschedule_reason.required'      => 'Please provide a reason for moving the schedule.',
            'reschedule_reason.min'           => 'Reschedule reason must be at least 5 characters.',
        ]);

        $organizerId = session('organizer_id');

        $req = DB::table('event_requests')
            ->where('id', $id)
            ->where('organizer_id', $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!$req) {
            return back()->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review', 'approved'])) {
            return back()->with('error', 'Only pending, under-review, or approved schedules can be moved.');
        }

        $conflict = DB::table('gymnasium_schedules')
            ->where('event_date', $request->rescheduled_date)
            ->whereIn('status', ['approved', 'reserved'])
            ->whereNull('deleted_at')
            ->where(function ($q) use ($id) {
                $q->whereNull('event_request_id')->orWhere('event_request_id', '!=', $id);
            })
            ->where('start_time', '<', $request->rescheduled_end_time)
            ->where('end_time', '>', $request->rescheduled_start_time)
            ->exists();

        $hasReschedReason = Schema::hasColumn('event_requests', 'reschedule_reason');

        $count     = DB::table('event_requests')->count() + 1;
        $newRef    = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        while (DB::table('event_requests')->where('reference_number', $newRef)->exists()) {
            $count++;
            $newRef = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        }

        $newInsert = [
            'reference_number'   => $newRef,
            'organizer_id'       => $organizerId,
            'event_type_id'      => $req->event_type_id,
            'event_name'         => $req->event_name,
            'event_purpose'      => $req->event_purpose,
            'event_description'  => $req->event_description,
            'expected_attendees' => $req->expected_attendees,
            'event_date'         => $request->rescheduled_date,
            'start_time'         => $request->rescheduled_start_time,
            'end_time'           => $request->rescheduled_end_time,
            'status'             => 'pending',
            'created_at'         => now(),
            'updated_at'         => now(),
        ];

        if ($hasReschedReason) {
            $newInsert['reschedule_reason'] = $request->reschedule_reason;
        } else {
            $prefix = trim((string) ($req->event_description ?? ''));
            $newInsert['event_description'] = ($prefix !== '' ? $prefix . "\n\n" : '')
                . "[Rescheduled from {$req->reference_number}] Reason: {$request->reschedule_reason}";
        }

        $newId = DB::table('event_requests')->insertGetId($newInsert);

        $oldUpdate = [
            'status'                 => 'rescheduled',
            'rescheduled_to'         => $newId,
            'rescheduled_date'       => $request->rescheduled_date,
            'rescheduled_start_time' => $request->rescheduled_start_time,
            'rescheduled_end_time'   => $request->rescheduled_end_time,
            'updated_at'             => now(),
        ];

        if ($hasReschedReason) {
            $oldUpdate['reschedule_reason'] = $request->reschedule_reason;
        }

        DB::table('event_requests')->where('id', $id)->update($oldUpdate);

        // Release any existing approved schedule slot for the moved request
        DB::table('gymnasium_schedules')
            ->where('event_request_id', $id)
            ->whereNull('deleted_at')
            ->update([
                'status'     => 'cancelled',
                'updated_at' => now(),
            ]);

        $msg = $conflict
            ? "Schedule moved from {$req->reference_number} to {$newRef}. A possible conflict was detected — MGSO will review."
            : "Schedule moved! New request {$newRef} submitted for MGSO review.";

        return redirect()->route('organizer.requests.index')->with('success', $msg);
    }
}
