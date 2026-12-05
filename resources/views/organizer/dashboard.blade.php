@extends('organizer.layouts.app')
@section('title','Dashboard')
@section('content')
<div class="pgbody">

{{-- Welcome --}}
<div style="margin-bottom:1.5rem;">
    <h1 style="font-size:1.3rem;font-weight:800;color:#0f2240;">Welcome back, {{ explode(' ', session('organizer_name'))[0] }}!</h1>
    <p style="font-size:.8125rem;color:#94A3B8;margin-top:.25rem;">Here's an overview of your event requests and the gymnasium schedule.</p>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:1.75rem;">
    @foreach([
        ['Total Requests', $stats['total'],    '#6366F1', 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
        ['Pending / Review', $stats['pending'],'#F59E0B', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Approved',    $stats['approved'],    '#10B981', 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Rejected',    $stats['rejected'],    '#EF4444', 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ] as [$label, $val, $color, $path])
    <div class="stat-card flex items-center gap-4">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background:{{ $color }}18;">
            <svg class="w-5 h-5" style="color:{{ $color }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
            </svg>
        </div>
        <div>
            <div style="font-size:1.5rem;font-weight:800;color:#0f2240;line-height:1;">{{ $val }}</div>
            <div style="font-size:.7rem;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-top:.15rem;">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

    {{-- Recent Requests --}}
    <div class="card" style="grid-column:1/-1;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #F1F5F9;">
            <div style="font-size:.875rem;font-weight:700;color:#0f2240;">My Recent Requests</div>
            <div style="display:flex;gap:.5rem;">
                <a href="{{ route('organizer.requests.index') }}" class="btn btn-ghost btn-xs">View All</a>
                <button onclick="openModal('submitModal')" class="btn btn-gold btn-xs">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    New Request
                </button>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr>
                    <th>Ref #</th><th>Event</th><th>Date</th><th>Time</th><th>Status</th><th>Submitted</th>
                </tr></thead>
                <tbody>
                @forelse($requests as $r)
                <tr>
                    <td><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['reference_number'] }}</span></td>
                    <td>
                        <div style="font-weight:600;font-size:.8rem;color:#1E293B;">{{ $r['event_name'] }}</div>
                        <div style="font-size:.7rem;color:#94A3B8;">{{ $r['event_purpose'] ?? '—' }}</div>
                    </td>
                    <td style="font-size:.8rem;white-space:nowrap;">{{ \Carbon\Carbon::parse($r['event_date'])->format('M d, Y') }}</td>
                    <td style="font-size:.78rem;color:#64748B;white-space:nowrap;">
                        {{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}
                    </td>
                    <td>
                        @if($r['status']==='pending')   <span class="bdg bp">Pending</span>
                        @elseif($r['status']==='review') <span class="bdg br">For Review</span>
                        @elseif($r['status']==='approved') <span class="bdg ba">Approved</span>
                        @elseif($r['status']==='rejected') <span class="bdg brej">Rejected</span>
                        @else <span class="bdg bc">{{ ucfirst($r['status']) }}</span>
                        @endif
                    </td>
                    <td style="font-size:.75rem;color:#94A3B8;">{{ \Carbon\Carbon::parse($r['created_at'])->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:#94A3B8;font-size:.8125rem;">
                    No requests yet.
                    <button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;">Submit your first request →</button>
                </td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Gym Schedule --}}
    <div class="card" style="grid-column:1/-1;" id="schedule">
        <div style="padding:1rem 1.25rem;border-bottom:1px solid #F1F5F9;">
            <div style="font-size:.875rem;font-weight:700;color:#0f2240;">Upcoming Gymnasium Schedule</div>
            <div style="font-size:.75rem;color:#94A3B8;margin-top:.15rem;">Check availability before submitting a request</div>
        </div>
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr>
                    <th>Date</th><th>Event</th><th>Time</th><th>Organizer</th><th>Status</th>
                </tr></thead>
                <tbody>
                @forelse($schedules as $s)
                <tr>
                    <td style="font-size:.8rem;font-weight:600;white-space:nowrap;">
                        {{ \Carbon\Carbon::parse($s['event_date'])->format('M d, Y') }}<br>
                        <span style="font-size:.7rem;color:#94A3B8;font-weight:400;">{{ \Carbon\Carbon::parse($s['event_date'])->format('l') }}</span>
                    </td>
                    <td style="font-size:.8rem;font-weight:600;color:#1E293B;">{{ $s['event_title'] }}</td>
                    <td style="font-size:.78rem;color:#64748B;white-space:nowrap;">
                        {{ date('g:i A', strtotime($s['start_time'])) }} – {{ date('g:i A', strtotime($s['end_time'])) }}
                    </td>
                    <td style="font-size:.78rem;color:#64748B;">{{ $s['organizer_name'] ?? '—' }}</td>
                    <td>
                        @if($s['status']==='approved') <span class="bdg ba">Approved</span>
                        @else <span class="bdg" style="background:#DBEAFE;color:#1E40AF;">Reserved</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8125rem;">No upcoming scheduled events.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Submit Request Modal --}}
@include('organizer.partials.submit-modal')

</div>{{-- end pgbody --}}
@endsection
