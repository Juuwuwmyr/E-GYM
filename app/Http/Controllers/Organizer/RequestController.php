<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\DateRangeHelper;
use App\Support\RescheduleHelper;
use App\Support\SystemSettings;
use App\Support\WebPushService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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
            RescheduleHelper::healOrphanedReschedules((int) $organizerId);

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

            $requests = $query->paginate(10)->withQueryString()->through(fn($r) => (array) $r);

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
            $requests    = new LengthAwarePaginator([], 0, 10, 1, ['path' => request()->url()]);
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

        $requestsOpen = (SystemSettings::all()['online_requests'] ?? '1') === '1';

        return view('organizer.requests.index', compact('requests', 'counts', 'search', 'requestsOpen'));
    }

    /**
     * Enforce admin-configured booking rules; returns a user-facing error or null when allowed.
     */
    private function checkBookingPolicy(string $date, string $start, string $end, array $sys): ?string
    {
        if (($sys['online_requests'] ?? '1') !== '1') {
            return 'Online request submission is currently disabled by MGSO. Please contact the office directly.';
        }

        $minAdv = max(0, (int) ($sys['min_advance'] ?? 0));
        $maxAdv = max(0, (int) ($sys['max_advance'] ?? 0));

        if ($minAdv > 0) {
            $earliest = now()->addDays($minAdv)->toDateString();
            if ($date < $earliest) {
                return 'Requests must be submitted at least ' . $minAdv . ' day(s) in advance (earliest: ' . \Carbon\Carbon::parse($earliest)->format('M d, Y') . ').';
            }
        }

        if ($maxAdv > 0) {
            $latest = now()->addDays($maxAdv)->toDateString();
            if ($date > $latest) {
                return 'Requests can only be submitted up to ' . $maxAdv . ' day(s) ahead (latest: ' . \Carbon\Carbon::parse($latest)->format('M d, Y') . ').';
            }
        }

        $open  = substr(trim((string) ($sys['operating_start'] ?? '')), 0, 5);
        $close = substr(trim((string) ($sys['operating_end'] ?? '')), 0, 5);
        $st    = date('H:i', strtotime($start));
        $en    = date('H:i', strtotime($end));

        if ($open !== '' && $st < $open) {
            return 'Events can only start at or after ' . date('g:i A', strtotime($open)) . ' (operating hours).';
        }
        if ($close !== '' && $en > $close) {
            return 'Events must end by ' . date('g:i A', strtotime($close)) . ' (operating hours).';
        }

        $maxDur = (int) ($sys['max_duration'] ?? 0);
        if ($maxDur > 0) {
            $hours = (strtotime($end) - strtotime($start)) / 3600;
            if ($hours > $maxDur) {
                return 'Event duration cannot exceed ' . $maxDur . ' hour(s).';
            }
        }

        return null;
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
            'event_date'         => 'required|date|after_or_equal:' . now()->toDateString(),
            'end_date'           => 'nullable|date|after_or_equal:event_date',
            'start_time'         => 'required|string|max:20',
            'end_time'           => 'required|string|max:20|after:start_time',
            'expected_attendees' => 'nullable|integer|min:1|max:50000',
        ], [
            'event_date.after_or_equal' => 'Event date cannot be in the past.',
            'end_date.after_or_equal'   => 'End date must be on or after start date.',
            'end_time.after'            => 'End time must be after start time.',
        ]);

        $deny = $this->checkBookingPolicy(
            (string) $validated['event_date'],
            (string) $validated['start_time'],
            (string) $validated['end_time'],
            SystemSettings::all()
        );
        if ($deny !== null) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $deny], 422)
                : back()->withInput()->with('error', $deny);
        }

        $endDate = isset($validated['end_date']) && $validated['end_date'] > $validated['event_date']
            ? $validated['end_date']
            : null;

        $occupied = DateRangeHelper::findOccupiedSchedule($validated['event_date'], $endDate);
        if ($occupied) {
            $rangeLbl = DateRangeHelper::formatDateRange($occupied->event_date, $occupied->end_date ?? null);
            $msg = "That date is already booked (\"{$occupied->event_title}\" on {$rangeLbl}). Please choose an available date.";
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withInput()->with('error', $msg);
        }

        $count     = DB::table('event_requests')->count() + 1;
        $refNumber = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        while (DB::table('event_requests')->where('reference_number', $refNumber)->exists()) {
            $count++;
            $refNumber = 'REQ-' . now()->format('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        }

        $insertRow = [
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
        ];
        if (DateRangeHelper::hasEndDateColumn('event_requests')) {
            $insertRow['end_date'] = $endDate;
        }
        DB::table('event_requests')->insert($insertRow);

        $newRequestId = (int) DB::table('event_requests')->where('reference_number', $refNumber)->value('id');

        ActivityLogger::organizer($request, 'Request Submitted', 'Event Requests',
            "Submitted {$refNumber} ({$insertRow['event_name']}) for " . DateRangeHelper::formatDateRange($validated['event_date'], $endDate) . '.',
            'info', 'EventRequest', $newRequestId ?: null);

        try {
            $orgName = session('organizer_name') ?: 'An organizer';
            $dateLbl = DateRangeHelper::formatDateRange($validated['event_date'], $endDate);
            WebPushService::sendToAdmins([
                'title' => 'New Event Request',
                'body'  => "{$orgName} submitted {$refNumber} ({$insertRow['event_name']}) for {$dateLbl}.",
                'url'   => route('admin.requests.index', ['status' => 'pending'], false),
                'tag'   => 'req-' . $refNumber . '-new',
            ]);
        } catch (\Throwable) {}

        $message = "Request {$refNumber} submitted successfully! MGSO will review your request.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('organizer.requests.index')->with('success', $message);
    }

    public function update(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Invalid request ID.'], 422)
                : back()->with('error', 'Invalid request ID.');
        }

        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Session expired.'], 401)
                : redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $validated = $request->validate([
            'event_name'         => 'required|string|max:255',
            'event_purpose'      => 'required|string|max:255',
            'expected_attendees' => 'nullable|integer|min:1|max:50000',
            'event_description'  => 'nullable|string|max:2000',
        ]);

        $req = DB::table('event_requests')
            ->where('id', (int) $id)
            ->where('organizer_id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($req) || !isset($req->id)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Request not found.'], 404)
                : back()->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review', 'approved'], true)) {
            $msg = 'Only pending, under-review, or approved requests can be edited.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $cleanName = trim($validated['event_name']);

        DB::transaction(function () use ($id, $validated, $cleanName) {
            DB::table('event_requests')
                ->where('id', (int) $id)
                ->update([
                    'event_name'         => $cleanName,
                    'event_purpose'      => trim($validated['event_purpose']),
                    'expected_attendees' => $validated['expected_attendees'] ?? null,
                    'event_description'  => isset($validated['event_description']) ? trim($validated['event_description']) : null,
                    'updated_at'         => now(),
                ]);

            DB::table('gymnasium_schedules')
                ->where('event_request_id', (int) $id)
                ->whereNull('deleted_at')
                ->update([
                    'event_title' => $cleanName,
                    'updated_at'  => now(),
                ]);
        });

        $msg = "Event details updated for {$req->reference_number}.";

        ActivityLogger::organizer($request, 'Request Updated', 'Event Requests',
            "Updated event details for {$req->reference_number} ({$cleanName}).",
            'info', 'EventRequest', (int) $req->id);

        try {
            $orgName = session('organizer_name') ?: 'An organizer';
            WebPushService::sendToAdmins([
                'title' => 'Event Details Updated',
                'body'  => "{$orgName} updated {$req->reference_number} ({$cleanName}).",
                'url'   => route('admin.requests.index', ['q' => $req->reference_number], false),
                'tag'   => 'req-' . $req->id . '-updated',
            ]);
        } catch (\Throwable) {}

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : back()->with('success', $msg);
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

        DB::transaction(function () use ($id, $req, $validated) {
            $cancelUpdate = [
                'status'              => 'cancelled',
                'cancellation_reason' => trim($validated['cancellation_reason']),
                'updated_at'          => now(),
            ];

            if (!empty($req->rescheduled_to)) {
                $cancelUpdate['rescheduled_to']         = null;
                $cancelUpdate['rescheduled_date']       = null;
                $cancelUpdate['rescheduled_start_time'] = null;
                $cancelUpdate['rescheduled_end_time']   = null;

                DB::table('event_requests')
                    ->where('id', (int) $req->rescheduled_to)
                    ->whereIn('status', ['pending', 'review'])
                    ->whereNull('deleted_at')
                    ->update([
                        'status'              => 'cancelled',
                        'cancellation_reason' => 'Original event request was cancelled.',
                        'updated_at'          => now(),
                    ]);
            }

            DB::table('event_requests')
                ->where('id', (int) $id)
                ->update($cancelUpdate);

            DB::table('gymnasium_schedules')
                ->where('event_request_id', (int) $id)
                ->whereNull('deleted_at')
                ->update([
                    'status'     => 'cancelled',
                    'updated_at' => now(),
                ]);

            RescheduleHelper::restoreOriginalOnFailure((int) $id);
        });

        $successMsg = "Request {$req->reference_number} has been cancelled.";

        ActivityLogger::organizer($request, 'Request Cancelled', 'Event Requests',
            "Cancelled {$req->reference_number} ({$req->event_name}). Reason: " . \Illuminate\Support\Str::limit(trim((string) $validated['cancellation_reason']), 140),
            'warning', 'EventRequest', (int) $req->id);

        try {
            $orgName = session('organizer_name') ?: 'An organizer';
            WebPushService::sendToAdmins([
                'title' => 'Event Request Cancelled',
                'body'  => "{$orgName} cancelled {$req->reference_number} ({$req->event_name}).",
                'url'   => route('admin.requests.index', ['q' => $req->reference_number], false),
                'tag'   => 'req-' . $req->id . '-cancelled',
            ]);
        } catch (\Throwable) {}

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
            'rescheduled_date'       => 'required|date|after_or_equal:' . now()->toDateString(),
            'rescheduled_start_time' => 'required|string|max:20',
            'rescheduled_end_time'   => 'required|string|max:20|after:rescheduled_start_time',
            'reschedule_reason'      => 'required|string|min:5|max:1000',
        ], [
            'rescheduled_date.after_or_equal' => 'New schedule date cannot be in the past.',
            'rescheduled_end_time.after'      => 'End time must be after start time.',
            'reschedule_reason.required'      => 'Please provide a reason for moving the schedule.',
            'reschedule_reason.min'           => 'Reschedule reason must be at least 5 characters.',
        ]);

        $deny = $this->checkBookingPolicy(
            (string) $validated['rescheduled_date'],
            (string) $validated['rescheduled_start_time'],
            (string) $validated['rescheduled_end_time'],
            SystemSettings::all()
        );
        if ($deny !== null) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $deny], 422)
                : back()->withInput()->with('error', $deny);
        }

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

        if (!empty($req->rescheduled_to)) {
            $activeChild = DB::table('event_requests')
                ->where('id', (int) $req->rescheduled_to)
                ->whereIn('status', ['pending', 'review'])
                ->whereNull('deleted_at')
                ->first(['reference_number']);

            if ($activeChild) {
                $msg = "A move request ({$activeChild->reference_number}) for this schedule is already pending MGSO review.";
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }
        }

        $occupied = DateRangeHelper::findOccupiedSchedule($validated['rescheduled_date'], null, (int) $id);
        if ($occupied) {
            $rangeLbl = DateRangeHelper::formatDateRange($occupied->event_date, $occupied->end_date ?? null);
            $msg = "Cannot move schedule to {$validated['rescheduled_date']}: \"{$occupied->event_title}\" already exists on {$rangeLbl}.";
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withInput()->with('error', $msg);
        }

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

            return $newRef;
        });

        $msg = "Move request {$newRef} submitted for MGSO review. Your original schedule ({$req->reference_number}) remains active until approved.";

        ActivityLogger::organizer($request, 'Reschedule Requested', 'Event Requests',
            "Requested to move {$req->reference_number} ({$req->event_name}) to {$validated['rescheduled_date']} as {$newRef}.",
            'info', 'EventRequest', (int) $req->id);

        try {
            $orgName = session('organizer_name') ?: 'An organizer';
            WebPushService::sendToAdmins([
                'title' => 'Reschedule Requested',
                'body'  => "{$orgName} requested to reschedule {$req->reference_number} ({$req->event_name}) to {$validated['rescheduled_date']}.",
                'url'   => route('admin.requests.index', ['status' => 'pending'], false),
                'tag'   => 'req-' . $newRef . '-reschedule',
            ]);
        } catch (\Throwable) {}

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

        ActivityLogger::organizer($request, 'Request Archived', 'Event Requests',
            "Archived {$req->reference_number} ({$req->event_name}).",
            'info', 'EventRequest', (int) $req->id);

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

        ActivityLogger::organizer($request, 'Request Restored', 'Event Requests',
            "Restored {$req->reference_number} ({$req->event_name}) from the archive.",
            'success', 'EventRequest', (int) $req->id);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }
}
