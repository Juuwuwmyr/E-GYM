<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\DateRangeHelper;
use App\Support\RescheduleHelper;
use App\Support\WebPushService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EventRequestController extends Controller
{
    public function index(Request $request)
    {
        try {
            RescheduleHelper::healOrphanedReschedules();

            $hasReschedReason = Schema::hasColumn('event_requests', 'reschedule_reason');
            $hasArchivedAt    = Schema::hasColumn('event_requests', 'archived_at');
            $hasEndDate       = DateRangeHelper::hasEndDateColumn('event_requests');
            $hasUserPhone     = Schema::hasColumn('users', 'phone');

            $select = [
                'r.id', 'r.reference_number as ref', 'r.event_name as event',
                'r.event_purpose as purpose', 'r.event_date as date',
                'r.start_time', 'r.end_time', 'r.status',
                'r.expected_attendees as attendance', 'r.event_description as notes',
                'r.created_at as submitted', 'r.rejection_reason', 'r.cancellation_reason',
                'r.admin_remarks', 'r.rescheduled_date', 'r.rescheduled_start_time',
                'r.rescheduled_end_time',
                'u.name as contact', 'u.email as organizer_email',
                DB::raw("COALESCE(u.name, '—') as org"),
                'et.name as event_type',
            ];
            if ($hasUserPhone) {
                $select[] = 'u.phone as organizer_phone';
            }
            if ($hasEndDate) {
                $select[] = 'r.end_date';
            }
            if ($hasReschedReason) {
                $select[] = 'r.reschedule_reason';
            }
            if ($hasArchivedAt) {
                $select[] = 'r.archived_at';
            }

            $query = DB::table('event_requests as r')
                ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
                ->leftJoin('event_types as et', 'r.event_type_id', '=', 'et.id')
                ->whereNull('r.deleted_at')
                ->select($select)
                ->orderByDesc('r.created_at');

            $allowedStatuses = ['pending', 'review', 'approved', 'rejected', 'cancelled', 'rescheduled', 'completed', 'archived'];
            $statusFilter    = $request->filled('status') ? (string) $request->input('status') : '';
            if ($hasArchivedAt) {
                if ($statusFilter === 'archived') {
                    $query->whereNotNull('r.archived_at');
                } else {
                    $query->whereNull('r.archived_at');
                }
            }
            if ($statusFilter !== '' && $statusFilter !== 'archived' && in_array($statusFilter, $allowedStatuses, true)) {
                $query->where('r.status', $statusFilter);
            }

            if ($request->filled('q')) {
                $q = trim((string) $request->input('q'));
                if ($q !== '') {
                    $query->where(function ($w) use ($q) {
                        $w->where('r.event_name', 'like', "%{$q}%")
                          ->orWhere('r.reference_number', 'like', "%{$q}%")
                          ->orWhere('u.name', 'like', "%{$q}%");
                    });
                }
            }

            $requests = $query->paginate(10)->withQueryString()->through(function ($r) {
                $dateLabel = isset($r->date) ? DateRangeHelper::formatDateRange($r->date, $r->end_date ?? null) : '—';
                $timeLabel = (isset($r->start_time) && isset($r->end_time))
                    ? date('g:i A', strtotime($r->start_time)) . ' – ' . date('g:i A', strtotime($r->end_time))
                    : '—';
                $submittedLabel = isset($r->submitted) ? \Carbon\Carbon::parse($r->submitted)->format('M d, Y') : '—';

                return [
                    'id'                     => $r->id,
                    'ref'                    => $r->ref ?? '—',
                    'event'                  => $r->event ?? '—',
                    'purpose'                => $r->purpose ?? $r->event_type ?? '—',
                    'org'                    => $r->org ?? '—',
                    'contact'                => $r->contact ?? '—',
                    'phone'                  => $r->organizer_phone ?? null,
                    'date'                   => $dateLabel,
                    'raw_date'               => $r->date ?? '',
                    'raw_end_date'           => isset($r->end_date) ? $r->end_date : '',
                    'raw_start_time'         => isset($r->start_time) ? substr($r->start_time, 0, 5) : '',
                    'raw_end_time'           => isset($r->end_time) ? substr($r->end_time, 0, 5) : '',
                    'raw_attendance'         => is_numeric($r->attendance ?? null) ? (int) $r->attendance : '',
                    'time'                   => $timeLabel,
                    'submitted'              => $submittedLabel,
                    'status'                 => $r->status ?? 'pending',
                    'attendance'             => $r->attendance ?? '—',
                    'notes'                  => $r->notes ?? '—',
                    'rejection_reason'       => $r->rejection_reason ?? null,
                    'cancellation_reason'    => $r->cancellation_reason ?? null,
                    'reschedule_reason'      => isset($r->reschedule_reason) ? $r->reschedule_reason : null,
                    'rescheduled_date'       => $r->rescheduled_date ?? null,
                    'rescheduled_start_time' => $r->rescheduled_start_time ?? null,
                    'rescheduled_end_time'   => $r->rescheduled_end_time ?? null,
                    'admin_remarks'          => $r->admin_remarks ?? null,
                    'is_archived'            => isset($r->archived_at) && $r->archived_at !== null,
                    'archived_at'            => $r->archived_at ?? null,
                ];
            });

            $base = DB::table('event_requests')->whereNull('deleted_at');
            $activeBase = $hasArchivedAt ? (clone $base)->whereNull('archived_at') : (clone $base);
            $counts = [
                'total'       => (clone $activeBase)->count(),
                'pending'     => (clone $activeBase)->where('status', 'pending')->count(),
                'review'      => (clone $activeBase)->where('status', 'review')->count(),
                'approved'    => (clone $activeBase)->where('status', 'approved')->count(),
                'rejected'    => (clone $activeBase)->where('status', 'rejected')->count(),
                'cancelled'   => (clone $activeBase)->where('status', 'cancelled')->count(),
                'rescheduled' => (clone $activeBase)->where('status', 'rescheduled')->count(),
                'archived'    => $hasArchivedAt ? (clone $base)->whereNotNull('archived_at')->count() : 0,
            ];
        } catch (\Throwable) {
            $requests = new LengthAwarePaginator([], 0, 10, 1, ['path' => $request->url()]);
            $counts   = ['total' => 0, 'pending' => 0, 'review' => 0, 'approved' => 0, 'rejected' => 0, 'cancelled' => 0, 'rescheduled' => 0, 'archived' => 0];
        }

        return view('admin.requests.index', compact('requests', 'counts'));
    }

    public function approve(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Invalid request ID.'], 422);
            }
            return redirect()->route('admin.requests.index')->with('error', 'Invalid request ID.');
        }

        $validated = $request->validate([
            'remarks' => 'nullable|string|max:1000',
        ]);

        $req = DB::table('event_requests')->where('id', (int) $id)->whereNull('deleted_at')->first();
        if (!isset($req) || !isset($req->id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Request not found.'], 404);
            }
            return redirect()->route('admin.requests.index')->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review'], true)) {
            $msg = 'Only pending or under-review requests can be approved.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }
            return redirect()->route('admin.requests.index')->with('error', $msg);
        }

        $occupied = DateRangeHelper::findOccupiedSchedule(
            $req->event_date,
            isset($req->end_date) ? $req->end_date : null,
            (int) $req->id
        );
        if ($occupied) {
            $rangeLbl = DateRangeHelper::formatDateRange($occupied->event_date, $occupied->end_date ?? null);
            $msg = "Cannot approve {$req->reference_number}: \"{$occupied->event_title}\" already occupies {$rangeLbl}.";
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->route('admin.requests.index')->with('error', $msg);
        }

        DB::transaction(function () use ($req, $validated) {
            DB::table('event_requests')->where('id', (int) $req->id)->update([
                'status'        => 'approved',
                'reviewed_by'   => session('admin_id'),
                'reviewed_at'   => now(),
                'admin_remarks' => $validated['remarks'] ?? null,
                'updated_at'    => now(),
            ]);

            $alreadyScheduled = DB::table('gymnasium_schedules')
                ->where('event_request_id', (int) $req->id)
                ->whereNull('deleted_at')
                ->exists();

            if (!$alreadyScheduled) {
                $schedRow = [
                    'event_request_id' => $req->id,
                    'event_title'      => $req->event_name,
                    'organizer_name'   => DB::table('users')->where('id', $req->organizer_id)->value('name'),
                    'event_type_id'    => $req->event_type_id,
                    'event_date'       => $req->event_date,
                    'start_time'       => $req->start_time,
                    'end_time'         => $req->end_time,
                    'status'           => 'approved',
                    'created_by'       => session('admin_id'),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
                if (DateRangeHelper::hasEndDateColumn('gymnasium_schedules') && isset($req->end_date)) {
                    $schedRow['end_date'] = $req->end_date;
                }
                DB::table('gymnasium_schedules')->insert($schedRow);
            }

            RescheduleHelper::finalizeOriginalOnApproval((int) $req->id);
        });

        $successMsg = "{$req->reference_number} approved and added to the gymnasium schedule.";
        ActivityLogger::admin($request, 'Request Approved', 'Event Requests',
            "Approved {$req->reference_number} ({$req->event_name}) and added it to the gymnasium schedule.",
            'success', 'EventRequest', (int) $req->id);
        if (!empty($req->organizer_id)) {
            try {
                WebPushService::sendToUser((int) $req->organizer_id, 'organizer', [
                    'title' => 'Event Request Approved',
                    'body'  => "{$req->reference_number} ({$req->event_name}) has been approved and added to the schedule.",
                    'url'   => route('organizer.requests.index', ['q' => $req->reference_number], false),
                    'tag'   => 'req-' . $req->id . '-approved',
                ]);
            } catch (\Throwable) {}
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $successMsg]);
        }

        return redirect()->route('admin.requests.index')
            ->with('success', $successMsg);
    }

    public function reject(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Invalid request ID.'], 422);
            }
            return redirect()->route('admin.requests.index')->with('error', 'Invalid request ID.');
        }

        $validated = $request->validate([
            'reason'  => 'required|string|min:3|max:1000',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $req = DB::table('event_requests')->where('id', (int) $id)->whereNull('deleted_at')->first();
        if (!isset($req) || !isset($req->id)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Request not found.'], 404);
            }
            return redirect()->route('admin.requests.index')->with('error', 'Request not found.');
        }

        if (!in_array($req->status, ['pending', 'review'], true)) {
            $msg = 'Only pending or under-review requests can be rejected.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }
            return redirect()->route('admin.requests.index')->with('error', $msg);
        }

        DB::transaction(function () use ($id, $validated, $req) {
            DB::table('event_requests')->where('id', (int) $id)->update([
                'status'           => 'rejected',
                'reviewed_by'      => session('admin_id'),
                'reviewed_at'      => now(),
                'rejection_reason' => trim($validated['reason']),
                'admin_remarks'    => $validated['remarks'] ?? null,
                'updated_at'       => now(),
            ]);

            RescheduleHelper::restoreOriginalOnFailure((int) $req->id);
        });

        $successMsg = "{$req->reference_number} has been rejected.";
        ActivityLogger::admin($request, 'Request Rejected', 'Event Requests',
            "Rejected {$req->reference_number} ({$req->event_name}). Reason: " . Str::limit(trim((string) $validated['reason']), 140),
            'warning', 'EventRequest', (int) $req->id);
        if (!empty($req->organizer_id)) {
            try {
                $reasonSnippet = Str::limit(trim((string) $validated['reason']), 90);
                WebPushService::sendToUser((int) $req->organizer_id, 'organizer', [
                    'title' => 'Event Request Rejected',
                    'body'  => "{$req->reference_number} ({$req->event_name}) was rejected: {$reasonSnippet}",
                    'url'   => route('organizer.requests.index', ['q' => $req->reference_number], false),
                    'tag'   => 'req-' . $req->id . '-rejected',
                ]);
            } catch (\Throwable) {}
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $successMsg]);
        }

        return redirect()->route('admin.requests.index')
            ->with('success', $successMsg);
    }

    public function archive(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            $msg = 'Invalid request ID.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        if (!Schema::hasColumn('event_requests', 'archived_at')) {
            $msg = 'Archive column is not migrated yet. Please run php artisan migrate.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $req = DB::table('event_requests')->where('id', (int) $id)->whereNull('deleted_at')->first();
        if (!isset($req) || !isset($req->id)) {
            $msg = 'Request not found.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 404)
                : back()->with('error', $msg);
        }

        if ($req->status === 'pending') {
            $msg = 'Pending requests must be approved or rejected before archiving.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        DB::table('event_requests')->where('id', (int) $id)->update([
            'archived_at' => now(),
            'updated_at'  => now(),
        ]);

        $msg = "{$req->reference_number} moved to archive.";
        ActivityLogger::admin($request, 'Request Archived', 'Event Requests',
            "Moved {$req->reference_number} ({$req->event_name}) to the archive.",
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

        if (!Schema::hasColumn('event_requests', 'archived_at')) {
            $msg = 'Archive column is not migrated yet.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $req = DB::table('event_requests')->where('id', (int) $id)->whereNull('deleted_at')->first();
        if (!isset($req) || !isset($req->id)) {
            $msg = 'Request not found.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 404)
                : back()->with('error', $msg);
        }

        DB::table('event_requests')->where('id', (int) $id)->update([
            'archived_at' => null,
            'updated_at'  => now(),
        ]);

        $msg = "{$req->reference_number} restored from archive.";
        ActivityLogger::admin($request, 'Request Restored', 'Event Requests',
            "Restored {$req->reference_number} ({$req->event_name}) from the archive.",
            'success', 'EventRequest', (int) $req->id);
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }

    public function destroy(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            $msg = 'Invalid request ID.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $req = DB::table('event_requests')->where('id', (int) $id)->whereNull('deleted_at')->first();
        if (!isset($req) || !isset($req->id)) {
            $msg = 'Request not found.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 404)
                : back()->with('error', $msg);
        }

        $isArchived = Schema::hasColumn('event_requests', 'archived_at') && isset($req->archived_at) && $req->archived_at !== null;
        if (!in_array($req->status, ['approved', 'rejected', 'cancelled', 'rescheduled', 'completed'], true) && !$isArchived) {
            $msg = 'Only approved, rejected, cancelled, rescheduled, completed, or archived requests can be deleted.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        DB::transaction(function () use ($id) {
            DB::table('event_requests')->where('id', (int) $id)->update([
                'deleted_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('gymnasium_schedules')
                ->where('event_request_id', (int) $id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        $msg = "{$req->reference_number} deleted.";
        ActivityLogger::admin($request, 'Request Deleted', 'Event Requests',
            "Permanently deleted {$req->reference_number} ({$req->event_name}) and its schedule entry.",
            'danger', 'EventRequest', (int) $req->id);
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.requests.index');
    }
}
