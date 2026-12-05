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
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $allowedStatuses = ['all', 'pending', 'review', 'approved', 'rejected', 'cancelled', 'rescheduled', 'completed', 'archived'];
        $rawStatus       = request()->has('status') ? (string) request('status') : 'all';
        $status          = in_array($rawStatus, $allowedStatuses, true) ? $rawStatus : 'all';
        $search          = request()->has('q') ? trim((string) request('q', '')) : '';
        $hasOrgArchive   = Schema::hasColumn('event_requests', 'archived_by_organizer_at');

        try {
            $query = DB::table('event_requests')
                ->where('organizer_id', (int) $organizerId)
                ->whereNull('deleted_at')
                ->orderByDesc('created_at');

            if ($hasOrgArchive) {
                if ($status === 'archived') {
                    $query->whereNotNull('archived_by_organizer_at');
                } else {
                    $query->whereNull('archived_by_organizer_at');
                }
            }

            if (isset($status) && !in_array($status, ['all', 'archived'], true)) {
                $query->where('status', $status);
            }

            if (isset($search) && $search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('event_name', 'like', "%{$search}%")
                      ->orWhere('reference_number', 'like', "%{$search}%")
                      ->orWhere('event_purpose', 'like', "%{$search}%");
                });
            }

            $requests = $query->get()->map(fn($r) => (array) $r)->toArray();

            $allBase = DB::table('event_requests')
                ->where('organizer_id', (int) $organizerId)
                ->whereNull('deleted_at');

            $activeAll = $hasOrgArchive
                ? (clone $allBase)->whereNull('archived_by_organizer_at')->get()
                : (clone $allBase)->get();

            $archivedCnt = $hasOrgArchive
                ? (clone $allBase)->whereNotNull('archived_by_organizer_at')->count()
                : 0;
        } catch (\Throwable) {
            $requests    = [];
            $activeAll   = collect();
            $archivedCnt = 0;
        }

        $counts = [
            'all'         => $activeAll->count(),
            'total'       => $activeAll->count(),
            'pending'     => $activeAll->where('status', 'pending')->count(),
            'review'      => $activeAll->where('status', 'review')->count(),
            'approved'    => $activeAll->where('status', 'approved')->count(),
            'rejected'    => $activeAll->where('status', 'rejected')->count(),
            'cancelled'   => $activeAll->where('status', 'cancelled')->count(),
            'rescheduled' => $activeAll->where('status', 'rescheduled')->count(),
            'archived'    => $archivedCnt,
        ];

        return view('organizer.requests.index', compact('requests', 'counts', 'search'));
    }

    public function store(Request $request)
    {
        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $validated = $request->validate([
            'event_name'         => 'required|string|max:255',
            'event_purpose'      => 'required|string|max:255',
            'event_description'  => 'nullable|string|max:2000',
            'event_date'         => 'required|date|after_or_equal:' . now()->addDays(3)->toDateString(),
            'start_time'         => 'required|string|max:20',
            'end_time'           => 'required|string|max:20|after:start_time',
            'expected_attendees' => 'nullable|integer|min:1|max:50000',
        ], [
            'event_date.after_or_equal' => 'Request must be submitted at least 3 days before the event date.',
            'end_time.after'            => 'End time must be after start time.',
        ]);

        $count     = DB::table('event_requests')->count() + 1;
        $refNumber = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        while (DB::table('event_requests')->where('reference_number', $refNumber)->exists()) {
            $count++;
            $refNumber = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        }

        $conflict = DB::table('gymnasium_schedules')
            ->where('event_date', $validated['event_date'])
            ->whereIn('status', ['approved', 'reserved'])
            ->whereNull('deleted_at')
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                  ->where('end_time', '>', $validated['start_time']);
            })->exists();

        DB::table('event_requests')->insert([
            'reference_number'   => $refNumber,
            'organizer_id'       => (int) $organizerId,
            'event_name'         => trim($validated['event_name']),
            'event_purpose'      => trim($validated['event_purpose']),
            'event_description'  => isset($validated['event_description']) ? trim($validated['event_description']) : null,
            'expected_attendees' => $validated['expected_attendees'] ?? null,
            'event_date'         => $validated['event_date'],
            'start_time'         => $validated['start_time'],
            'end_time'           => $validated['end_time'],
            'status'             => 'pending',
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        $message = $conflict
            ? "Request {$refNumber} submitted. A possible schedule conflict was detected — MGSO will review."
            : "Request {$refNumber} submitted successfully! MGSO will review your request.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('organizer.requests.index')->with('success', $message);
    }

    public function cancel(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Invalid request ID.'], 422);
            }
            return back()->with('error', 'Invalid request ID.');
        }

        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Session expired.'], 401);
            }
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|min:5|max:1000',
        ], [
            'cancellation_reason.required' => 'Please provide a reason for cancelling.',
            'cancellation_reason.min'      => 'Cancellation reason must be at least 5 characters.',
        ]);

        $req = DB::table('event_requests')
            ->where('id', (int) $id)
            ->where('organizer_id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($req) || !isset($req->id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Request not found.'], 404);
            }
            return back()->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review', 'approved'], true)) {
            $msg = 'This request can no longer be cancelled.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        DB::transaction(function () use ($id, $validated) {
            DB::table('event_requests')
                ->where('id', (int) $id)
                ->update([
                    'status'              => 'cancelled',
                    'cancellation_reason' => trim($validated['cancellation_reason']),
                    'updated_at'          => now(),
                ]);

            DB::table('gymnasium_schedules')
                ->where('event_request_id', (int) $id)
                ->whereNull('deleted_at')
                ->update([
                    'status'     => 'cancelled',
                    'updated_at' => now(),
                ]);
        });

        $successMsg = "Request {$req->reference_number} has been cancelled.";
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $successMsg]);
        }

        return back()->with('success', $successMsg);
    }

    public function reschedule(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Invalid request ID.'], 422);
            }
            return back()->with('error', 'Invalid request ID.');
        }

        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Session expired.'], 401);
            }
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $validated = $request->validate([
            'rescheduled_date'       => 'required|date|after_or_equal:' . now()->addDays(3)->toDateString(),
            'rescheduled_start_time' => 'required|string|max:20',
            'rescheduled_end_time'   => 'required|string|max:20|after:rescheduled_start_time',
            'reschedule_reason'      => 'required|string|min:5|max:1000',
        ], [
            'rescheduled_date.after_or_equal' => 'New schedule date must be at least 3 days from today.',
            'rescheduled_end_time.after'      => 'End time must be after start time.',
            'reschedule_reason.required'      => 'Please provide a reason for moving the schedule.',
            'reschedule_reason.min'           => 'Reschedule reason must be at least 5 characters.',
        ]);

        $req = DB::table('event_requests')
            ->where('id', (int) $id)
            ->where('organizer_id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($req) || !isset($req->id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Request not found.'], 404);
            }
            return back()->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review', 'approved'], true)) {
            $msg = 'Only pending, under-review, or approved schedules can be moved.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $conflict = DB::table('gymnasium_schedules')
            ->where('event_date', $validated['rescheduled_date'])
            ->whereIn('status', ['approved', 'reserved'])
            ->whereNull('deleted_at')
            ->where(function ($q) use ($id) {
                $q->whereNull('event_request_id')->orWhere('event_request_id', '!=', (int) $id);
            })
            ->where('start_time', '<', $validated['rescheduled_end_time'])
            ->where('end_time', '>', $validated['rescheduled_start_time'])
            ->exists();

        $hasReschedReason = Schema::hasColumn('event_requests', 'reschedule_reason');

        $newRef = DB::transaction(function () use ($req, $organizerId, $validated, $hasReschedReason, $id) {
            $count  = DB::table('event_requests')->count() + 1;
            $newRef = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            while (DB::table('event_requests')->where('reference_number', $newRef)->exists()) {
                $count++;
                $newRef = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }

            $cleanReason = trim($validated['reschedule_reason']);

            $newInsert = [
                'reference_number'   => $newRef,
                'organizer_id'       => (int) $organizerId,
                'event_type_id'      => $req->event_type_id,
                'event_name'         => $req->event_name,
                'event_purpose'      => $req->event_purpose,
                'event_description'  => $req->event_description,
                'expected_attendees' => $req->expected_attendees,
                'event_date'         => $validated['rescheduled_date'],
                'start_time'         => $validated['rescheduled_start_time'],
                'end_time'           => $validated['rescheduled_end_time'],
                'status'             => 'pending',
                'created_at'         => now(),
                'updated_at'         => now(),
            ];

            if ($hasReschedReason) {
                $newInsert['reschedule_reason'] = $cleanReason;
            } else {
                $prefix = trim((string) ($req->event_description ?? ''));
                $newInsert['event_description'] = ($prefix !== '' ? $prefix . "\n\n" : '')
                    . "[Rescheduled from {$req->reference_number}] Reason: {$cleanReason}";
            }

            $newId = DB::table('event_requests')->insertGetId($newInsert);

            $oldUpdate = [
                'status'                 => 'rescheduled',
                'rescheduled_to'         => $newId,
                'rescheduled_date'       => $validated['rescheduled_date'],
                'rescheduled_start_time' => $validated['rescheduled_start_time'],
                'rescheduled_end_time'   => $validated['rescheduled_end_time'],
                'updated_at'             => now(),
            ];

            if ($hasReschedReason) {
                $oldUpdate['reschedule_reason'] = $cleanReason;
            }

            DB::table('event_requests')->where('id', (int) $id)->update($oldUpdate);

            DB::table('gymnasium_schedules')
                ->where('event_request_id', (int) $id)
                ->whereNull('deleted_at')
                ->update([
                    'status'     => 'cancelled',
                    'updated_at' => now(),
                ]);

            return $newRef;
        });

        $msg = $conflict
            ? "Schedule moved from {$req->reference_number} to {$newRef}. A possible conflict was detected — MGSO will review."
            : "Schedule moved! New request {$newRef} submitted for MGSO review.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg]);
        }

        return redirect()->route('organizer.requests.index')->with('success', $msg);
    }

    public function archive(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            $msg = 'Invalid request ID.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Session expired.'], 401)
                : redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        if (!Schema::hasColumn('event_requests', 'archived_by_organizer_at')) {
            $msg = 'Archive column is not migrated yet. Please run php artisan migrate.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $req = DB::table('event_requests')
            ->where('id', (int) $id)
            ->where('organizer_id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($req) || !isset($req->id)) {
            $msg = 'Request not found.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 404)
                : back()->with('error', $msg);
        }

        $isClosedStatus = in_array($req->status, ['rejected', 'cancelled', 'rescheduled', 'completed'], true);
        $isPastApproved = $req->status === 'approved' && isset($req->event_date) && $req->event_date < now()->toDateString();

        if (!$isClosedStatus && !$isPastApproved) {
            $msg = 'Only closed or completed past requests can be archived.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        DB::table('event_requests')->where('id', (int) $id)->update([
            'archived_by_organizer_at' => now(),
            'updated_at'               => now(),
        ]);

        $msg = "Request {$req->reference_number} archived.";
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }

    public function restore(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            $msg = 'Invalid request ID.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Session expired.'], 401)
                : redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        if (!Schema::hasColumn('event_requests', 'archived_by_organizer_at')) {
            $msg = 'Archive column is not migrated yet.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $req = DB::table('event_requests')
            ->where('id', (int) $id)
            ->where('organizer_id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($req) || !isset($req->id)) {
            $msg = 'Request not found.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 404)
                : back()->with('error', $msg);
        }

        DB::table('event_requests')->where('id', (int) $id)->update([
            'archived_by_organizer_at' => null,
            'updated_at'               => now(),
        ]);

        $msg = "Request {$req->reference_number} restored.";
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }
}
