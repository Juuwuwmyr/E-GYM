<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EventRequestController extends Controller
{
    public function index(Request $request)
    {
        try {
            $hasReschedReason = Schema::hasColumn('event_requests', 'reschedule_reason');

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
            if ($hasReschedReason) {
                $select[] = 'r.reschedule_reason';
            }

            $query = DB::table('event_requests as r')
                ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
                ->leftJoin('event_types as et', 'r.event_type_id', '=', 'et.id')
                ->whereNull('r.deleted_at')
                ->select($select)
                ->orderByDesc('r.created_at');

            if ($request->filled('status')) {
                $query->where('r.status', $request->status);
            }

            if ($request->filled('q')) {
                $q = $request->q;
                $query->where(function ($w) use ($q) {
                    $w->where('r.event_name', 'like', "%$q%")
                      ->orWhere('r.reference_number', 'like', "%$q%")
                      ->orWhere('u.name', 'like', "%$q%");
                });
            }

            $requests = $query->get()->map(function ($r) {
                return [
                    'id'                     => $r->id,
                    'ref'                    => $r->ref,
                    'event'                  => $r->event,
                    'purpose'                => $r->purpose ?? $r->event_type ?? '—',
                    'org'                    => $r->org,
                    'contact'                => $r->contact ?? '—',
                    'date'                   => \Carbon\Carbon::parse($r->date)->format('M d, Y'),
                    'time'                   => date('g:i A', strtotime($r->start_time)) . ' – ' . date('g:i A', strtotime($r->end_time)),
                    'submitted'              => \Carbon\Carbon::parse($r->submitted)->format('M d, Y'),
                    'status'                 => $r->status,
                    'attendance'             => $r->attendance ?? '—',
                    'notes'                  => $r->notes ?? '—',
                    'rejection_reason'       => $r->rejection_reason,
                    'cancellation_reason'    => $r->cancellation_reason,
                    'reschedule_reason'      => $r->reschedule_reason ?? null,
                    'rescheduled_date'       => $r->rescheduled_date,
                    'rescheduled_start_time' => $r->rescheduled_start_time,
                    'rescheduled_end_time'   => $r->rescheduled_end_time,
                    'admin_remarks'          => $r->admin_remarks,
                ];
            })->toArray();

            // Counts (always from full table, no filters)
            $base = DB::table('event_requests')->whereNull('deleted_at');
            $counts = [
                'total'       => $base->count(),
                'pending'     => (clone $base)->where('status', 'pending')->count(),
                'review'      => (clone $base)->where('status', 'review')->count(),
                'approved'    => (clone $base)->where('status', 'approved')->count(),
                'rejected'    => (clone $base)->where('status', 'rejected')->count(),
                'cancelled'   => (clone $base)->where('status', 'cancelled')->count(),
                'rescheduled' => (clone $base)->where('status', 'rescheduled')->count(),
            ];

        } catch (\Throwable $e) {
            $requests = [];
            $counts   = ['total' => 0, 'pending' => 0, 'review' => 0, 'approved' => 0, 'rejected' => 0, 'cancelled' => 0, 'rescheduled' => 0];
        }

        return view('admin.requests.index', compact('requests', 'counts'));
    }

    public function approve(Request $request, string $id)
    {
        $req = DB::table('event_requests')->where('id', $id)->whereNull('deleted_at')->first();
        if (!$req) {
            return redirect()->route('admin.requests.index')->with('error', 'Request not found.');
        }

        DB::table('event_requests')->where('id', $id)->update([
            'status'       => 'approved',
            'reviewed_by'  => session('admin_id'),
            'reviewed_at'  => now(),
            'admin_remarks'=> $request->input('remarks'),
            'updated_at'   => now(),
        ]);

        // Add to gymnasium schedule
        DB::table('gymnasium_schedules')->insert([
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
        ]);

        return redirect()->route('admin.requests.index')
            ->with('success', "{$req->reference_number} approved and added to the gymnasium schedule.");
    }

    public function reject(Request $request, string $id)
    {
        $request->validate(['reason' => 'required|string']);

        $req = DB::table('event_requests')->where('id', $id)->whereNull('deleted_at')->first();
        if (!$req) {
            return redirect()->route('admin.requests.index')->with('error', 'Request not found.');
        }

        DB::table('event_requests')->where('id', $id)->update([
            'status'           => 'rejected',
            'reviewed_by'      => session('admin_id'),
            'reviewed_at'      => now(),
            'rejection_reason' => $request->reason,
            'admin_remarks'    => $request->input('remarks'),
            'updated_at'       => now(),
        ]);

        return redirect()->route('admin.requests.index')
            ->with('success', "{$req->reference_number} has been rejected.");
    }

    public function store(Request $request)
    {
        // Admin does not submit requests — organizers do.
        return redirect()->route('admin.requests.index');
    }
}
