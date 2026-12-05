@extends('organizer.layouts.app')
@section('title','My Requests')
@section('content')
<div class="pgbody">

<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
    <div>
        <h1 style="font-size:1.3rem;font-weight:800;color:#0f2240;">My Event Requests</h1>
        <p style="font-size:.8125rem;color:#94A3B8;margin-top:.25rem;">Track and manage all your gymnasium event requests.</p>
    </div>
    <button onclick="openModal('submitModal')" class="btn btn-gold" style="flex-shrink:0;">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        New Request
    </button>
</div>

{{-- Stats strip --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem;margin-bottom:1.25rem;">
    @foreach([
        ['Total',    $counts['total'],    '#6366F1'],
        ['Pending',  $counts['pending'],  '#F59E0B'],
        ['Approved', $counts['approved'], '#10B981'],
        ['Rejected', $counts['rejected'], '#EF4444'],
    ] as [$l,$v,$c])
    <div class="stat-card text-center" style="padding:1rem;">
        <div style="font-size:1.6rem;font-weight:800;color:{{ $c }};">{{ $v }}</div>
        <div style="font-size:.68rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.07em;">{{ $l }}</div>
    </div>
    @endforeach
</div>

{{-- Status filter tabs --}}
<div style="display:flex;gap:.25rem;margin-bottom:1rem;flex-wrap:wrap;">
    @foreach(['all'=>'All','pending'=>'Pending','review'=>'For Review','approved'=>'Approved','rejected'=>'Rejected','cancelled'=>'Cancelled'] as $k=>$lbl)
    <a href="{{ route('organizer.requests.index') }}{{ $k!=='all'?'?status='.$k:'' }}"
       style="padding:.35rem .85rem;border-radius:.375rem;font-size:.78rem;font-weight:600;text-decoration:none;border:1px solid #E2E8F0;transition:all .15s;
       {{ (request('status')===$k || ($k==='all'&&!request('status'))) ? 'background:#0f2240;color:#fff;border-color:#0f2240;' : 'background:#fff;color:#64748B;' }}">
        {{ $lbl }}
    </a>
    @endforeach
</div>

{{-- Table --}}
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th>Ref #</th><th>Event / Purpose</th><th>Date</th><th>Time</th>
                <th>Attendees</th><th>Submitted</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
            @forelse($requests as $r)
            <tr>
                <td><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['reference_number'] }}</span></td>
                <td>
                    <div style="font-weight:600;font-size:.8rem;color:#1E293B;max-width:200px;">{{ $r['event_name'] }}</div>
                    <div style="font-size:.7rem;color:#94A3B8;">{{ $r['event_purpose'] ?? '—' }}</div>
                </td>
                <td style="font-size:.8rem;white-space:nowrap;">{{ \Carbon\Carbon::parse($r['event_date'])->format('M d, Y') }}</td>
                <td style="font-size:.78rem;color:#64748B;white-space:nowrap;">
                    {{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}
                </td>
                <td style="font-size:.8rem;text-align:center;">{{ $r['expected_attendees'] ?? '—' }}</td>
                <td style="font-size:.75rem;color:#94A3B8;white-space:nowrap;">{{ \Carbon\Carbon::parse($r['created_at'])->format('M d, Y') }}</td>
                <td>
                    @if($r['status']==='pending')    <span class="bdg bp">Pending</span>
                    @elseif($r['status']==='review')  <span class="bdg br">For Review</span>
                    @elseif($r['status']==='approved')<span class="bdg ba">Approved</span>
                    @elseif($r['status']==='rejected')<span class="bdg brej">Rejected</span>
                    @else <span class="bdg bc">{{ ucfirst($r['status']) }}</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:.3rem;">
                        <button onclick="openModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-xs">View</button>
                        @if(in_array($r['status'], ['pending','review']))
                        <form method="POST" action="{{ route('organizer.requests.cancel', $r['id']) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-xs btn-red"
                                    onclick="return confirm('Cancel this request?')">Cancel</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>

            {{-- View Modal --}}
            <div id="view_{{ $r['id'] }}" class="mback hidden">
                <div class="mbox">
                    <div class="mhead">
                        <div>
                            <div style="font-size:.95rem;font-weight:800;color:#0f2240;">{{ $r['event_name'] }}</div>
                            <div style="font-size:.75rem;color:#94A3B8;margin-top:.1rem;">{{ $r['reference_number'] }}</div>
                        </div>
                        <button onclick="closeModal('view_{{ $r['id'] }}')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.5rem;line-height:1;">&times;</button>
                    </div>
                    <div class="mbody">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem 1.5rem;">
                            @foreach([
                                ['Reference #', $r['reference_number']],
                                ['Status', ucfirst($r['status'])],
                                ['Event Name', $r['event_name']],
                                ['Purpose', $r['event_purpose'] ?? '—'],
                                ['Date', \Carbon\Carbon::parse($r['event_date'])->format('F d, Y')],
                                ['Time', date('g:i A', strtotime($r['start_time'])) . ' – ' . date('g:i A', strtotime($r['end_time']))],
                                ['Expected Attendees', $r['expected_attendees'] ?? '—'],
                                ['Submitted', \Carbon\Carbon::parse($r['created_at'])->format('M d, Y')],
                            ] as [$label, $value])
                            <div>
                                <div style="font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">{{ $label }}</div>
                                <div style="font-size:.875rem;font-weight:500;color:#1E293B;">{{ $value }}</div>
                            </div>
                            @endforeach
                            @if(!empty($r['event_description']))
                            <div style="grid-column:1/-1;">
                                <div style="font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Description / Notes</div>
                                <div style="font-size:.875rem;color:#374151;line-height:1.6;">{{ $r['event_description'] }}</div>
                            </div>
                            @endif
                            @if(!empty($r['admin_remarks']))
                            <div style="grid-column:1/-1;background:#F8FAFC;border-radius:.5rem;padding:.75rem 1rem;">
                                <div style="font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;">MGSO Remarks</div>
                                <div style="font-size:.875rem;color:#374151;">{{ $r['admin_remarks'] }}</div>
                            </div>
                            @endif
                            @if(!empty($r['rejection_reason']))
                            <div style="grid-column:1/-1;background:#FEF2F2;border-radius:.5rem;padding:.75rem 1rem;">
                                <div style="font-size:.7rem;font-weight:700;color:#DC2626;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;">Rejection Reason</div>
                                <div style="font-size:.875rem;color:#991B1B;">{{ $r['rejection_reason'] }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="mfoot">
                        <button onclick="closeModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Close</button>
                    </div>
                </div>
            </div>

            @empty
            <tr><td colspan="8" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">
                No requests found.
                <button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;">Submit your first request →</button>
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Submit Modal --}}
@include('organizer.partials.submit-modal')

</div>{{-- end pgbody --}}
@endsection
