@extends('organizer.layouts.app')
@section('title','Dashboard')
@section('content')

<style>
.org-page { padding: 1.25rem 1.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .org-page { padding: 1rem 1rem 6rem; } }

/* Welcome header */
.org-welcome {
  margin-bottom: 1.25rem;
}
.org-welcome h1 { font-size: 1.2rem; font-weight: 800; color: #0f2240; }
.org-welcome p  { font-size: .8rem; color: #94A3B8; margin-top: .2rem; }

/* Stat strip — horizontal scroll on mobile */
.org-stats {
  display: flex; gap: .75rem;
  overflow-x: auto; scrollbar-width: none;
  margin-bottom: 1.25rem;
  padding-bottom: .25rem;
}
.org-stats::-webkit-scrollbar { display: none; }
.org-stat {
  flex-shrink: 0; min-width: 130px;
  background: #fff; border: 1px solid #E2E8F0;
  border-radius: .75rem; padding: .875rem 1rem;
  display: flex; align-items: center; gap: .75rem;
  transition: box-shadow .15s;
}
.org-stat:hover { box-shadow: 0 3px 12px rgba(0,0,0,.07); }
.org-stat-ico {
  width: 36px; height: 36px; border-radius: .5rem;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.org-stat-num { font-size: 1.5rem; font-weight: 800; color: #0f2240; line-height: 1; }
.org-stat-lbl { font-size: .65rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .07em; margin-top: .15rem; }

/* Section card header */
.org-card-head {
  display: flex; align-items: center;
  justify-content: space-between;
  padding: .875rem 1.1rem;
  border-bottom: 1px solid #F1F5F9;
  flex-wrap: wrap; gap: .5rem;
}
.org-card-title { font-size: .875rem; font-weight: 700; color: #1E293B; }
.org-card-sub   { font-size: .73rem; color: #94A3B8; margin-top: .1rem; }

/* Mobile request cards */
.mob-req-list { display: none; flex-direction: column; gap: .625rem; padding: .75rem; }
.mob-sched-list { display: none; flex-direction: column; gap: .625rem; padding: .75rem; }
@media(max-width:768px){
  .desk-tbl { display: none !important; }
  .mob-req-list { display: flex; }
  .mob-sched-list { display: flex; }
}

.mob-req-card {
  background: #F8FAFC; border: 1px solid #E2E8F0;
  border-radius: .625rem; padding: .875rem 1rem;
  display: flex; flex-direction: column; gap: .5rem;
}
.mob-req-top { display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem; }
.mob-req-ref { font-family: monospace; font-size: .72rem; font-weight: 700; color: #6366F1; margin-bottom: .15rem; }
.mob-req-name { font-size: .8125rem; font-weight: 700; color: #1E293B; line-height: 1.3; }
.mob-req-purpose { font-size: .72rem; color: #94A3B8; margin-top: .1rem; }
.mob-req-meta {
  display: flex; flex-wrap: wrap; gap: .4rem .875rem;
  font-size: .72rem; color: #64748B;
  padding-top: .5rem; border-top: 1px solid #E2E8F0;
}
.mob-req-meta-item { display: flex; align-items: center; gap: .3rem; }

.mob-sched-card {
  background: #F8FAFC; border: 1px solid #E2E8F0;
  border-radius: .625rem; padding: .875rem 1rem;
  display: flex; align-items: center; gap: .875rem;
}
.mob-sched-date {
  min-width: 36px; text-align: center;
  background: #fff; border: 1px solid #E2E8F0;
  border-radius: .5rem; padding: .3rem .2rem; flex-shrink: 0;
}
.mob-sched-day { font-size: .95rem; font-weight: 800; color: #0f2240; line-height: 1; }
.mob-sched-mon { font-size: .55rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; }
.mob-sched-title { font-size: .8rem; font-weight: 600; color: #1E293B; }
.mob-sched-time  { font-size: .7rem; color: #94A3B8; margin-top: .1rem; }
</style>

<div class="org-page">

  {{-- Welcome --}}
  <div class="org-welcome">
    <h1>Welcome back, {{ explode(' ', session('organizer_name'))[0] }}! 👋</h1>
    <p>Here's an overview of your requests and the gymnasium schedule.</p>
  </div>

  {{-- Stat strip --}}
  <div class="org-stats">
    @foreach([
      ['Total',    $stats['total'],    '#6366F1', 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
      ['Pending',  $stats['pending'], '#F59E0B', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
      ['Approved', $stats['approved'],'#10B981', 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
      ['Rejected', $stats['rejected'],'#EF4444', 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ] as [$label, $val, $color, $path])
    <div class="org-stat">
      <div class="org-stat-ico" style="background:{{ $color }}18;">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="{{ $color }}" stroke-width="1.75">
          <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
        </svg>
      </div>
      <div>
        <div class="org-stat-num">{{ $val }}</div>
        <div class="org-stat-lbl">{{ $label }}</div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- Recent Requests --}}
  <div class="card" style="margin-bottom:1.25rem;overflow:hidden;">
    <div class="org-card-head">
      <div>
        <div class="org-card-title">My Recent Requests</div>
        <div class="org-card-sub">Your latest submissions</div>
      </div>
      <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
        <a href="{{ route('organizer.requests.index') }}" class="btn btn-ghost btn-xs">View All</a>
        <button onclick="openModal('submitModal')" class="btn btn-gold btn-xs">
          <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
          New Request
        </button>
      </div>
    </div>

    {{-- Desktop table --}}
    <div class="desk-tbl" style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th>Ref #</th><th>Event</th><th>Date</th><th>Time</th><th>Status</th><th>Submitted</th>
        </tr></thead>
        <tbody>
        @forelse($requests as $r)
        <tr>
          <td data-label="Ref #"><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['reference_number'] }}</span></td>
          <td data-label="Event">
            <div style="font-weight:600;font-size:.8rem;color:#1E293B;">{{ $r['event_name'] }}</div>
            <div style="font-size:.7rem;color:#94A3B8;">{{ $r['event_purpose'] ?? '—' }}</div>
          </td>
          <td data-label="Date" style="font-size:.8rem;white-space:nowrap;">{{ \Carbon\Carbon::parse($r['event_date'])->format('M d, Y') }}</td>
          <td data-label="Time" style="font-size:.78rem;color:#64748B;white-space:nowrap;">{{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}</td>
          <td data-label="Status">
            @if($r['status']==='pending')    <span class="bdg bp">Pending</span>
            @elseif($r['status']==='review') <span class="bdg br">For Review</span>
            @elseif($r['status']==='approved')<span class="bdg ba">Approved</span>
            @elseif($r['status']==='rejected')<span class="bdg brej">Rejected</span>
            @else <span class="bdg bc2">{{ ucfirst($r['status']) }}</span>
            @endif
          </td>
          <td data-label="Submitted" style="font-size:.75rem;color:#94A3B8;">{{ \Carbon\Carbon::parse($r['created_at'])->format('M d, Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:#94A3B8;font-size:.8125rem;">
          No requests yet. <button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;">Submit your first →</button>
        </td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    {{-- Mobile cards --}}
    <div class="mob-req-list">
      @forelse($requests as $r)
      <div class="mob-req-card">
        <div class="mob-req-top">
          <div style="flex:1;min-width:0;">
            <div class="mob-req-ref">{{ $r['reference_number'] }}</div>
            <div class="mob-req-name">{{ $r['event_name'] }}</div>
            <div class="mob-req-purpose">{{ $r['event_purpose'] ?? '—' }}</div>
          </div>
          @if($r['status']==='pending')    <span class="bdg bp">Pending</span>
          @elseif($r['status']==='review') <span class="bdg br">Review</span>
          @elseif($r['status']==='approved')<span class="bdg ba">Approved</span>
          @elseif($r['status']==='rejected')<span class="bdg brej">Rejected</span>
          @else <span class="bdg bc2">{{ ucfirst($r['status']) }}</span>
          @endif
        </div>
        <div class="mob-req-meta">
          <span class="mob-req-meta-item">
            <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25"/></svg>
            {{ \Carbon\Carbon::parse($r['event_date'])->format('M d, Y') }}
          </span>
          <span class="mob-req-meta-item">
            <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}
          </span>
        </div>
      </div>
      @empty
      <div style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8rem;">
        No requests yet.
        <button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;display:block;margin:.5rem auto 0;">Submit your first →</button>
      </div>
      @endforelse
    </div>
  </div>

  {{-- Gym Schedule --}}
  <div class="card" id="schedule" style="overflow:hidden;">
    <div class="org-card-head">
      <div>
        <div class="org-card-title">Upcoming Gymnasium Schedule</div>
        <div class="org-card-sub">Check availability before submitting a request</div>
      </div>
    </div>

    {{-- Desktop table --}}
    <div class="desk-tbl" style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th>Date</th><th>Event</th><th>Time</th><th>Organizer</th><th>Status</th>
        </tr></thead>
        <tbody>
        @forelse($schedules as $s)
        <tr>
          <td data-label="Date" style="font-size:.8rem;font-weight:600;white-space:nowrap;">
            {{ \Carbon\Carbon::parse($s['event_date'])->format('M d, Y') }}<br>
            <span style="font-size:.7rem;color:#94A3B8;font-weight:400;">{{ \Carbon\Carbon::parse($s['event_date'])->format('l') }}</span>
          </td>
          <td data-label="Event" style="font-size:.8rem;font-weight:600;color:#1E293B;">{{ $s['event_title'] }}</td>
          <td data-label="Time" style="font-size:.78rem;color:#64748B;white-space:nowrap;">{{ date('g:i A', strtotime($s['start_time'])) }} – {{ date('g:i A', strtotime($s['end_time'])) }}</td>
          <td data-label="Organizer" style="font-size:.78rem;color:#64748B;">{{ $s['organizer_name'] ?? '—' }}</td>
          <td data-label="Status">
            @if($s['status']==='approved') <span class="bdg ba">Approved</span>
            @else <span class="bdg br">Reserved</span>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8125rem;">No upcoming scheduled events.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    {{-- Mobile cards --}}
    <div class="mob-sched-list">
      @forelse($schedules as $s)
      <div class="mob-sched-card">
        <div class="mob-sched-date">
          <div class="mob-sched-day">{{ \Carbon\Carbon::parse($s['event_date'])->format('d') }}</div>
          <div class="mob-sched-mon">{{ \Carbon\Carbon::parse($s['event_date'])->format('M') }}</div>
        </div>
        <div style="flex:1;min-width:0;">
          <div class="mob-sched-title">{{ $s['event_title'] }}</div>
          <div class="mob-sched-time">{{ date('g:i A', strtotime($s['start_time'])) }} – {{ date('g:i A', strtotime($s['end_time'])) }}</div>
          @if(!empty($s['organizer_name']))
          <div style="font-size:.7rem;color:#94A3B8;margin-top:.15rem;">{{ $s['organizer_name'] }}</div>
          @endif
        </div>
        @if($s['status']==='approved') <span class="bdg ba" style="flex-shrink:0;">Approved</span>
        @else <span class="bdg br" style="flex-shrink:0;">Reserved</span>
        @endif
      </div>
      @empty
      <div style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8rem;">No upcoming scheduled events.</div>
      @endforelse
    </div>
  </div>

</div>

{{-- Submit Request Modal --}}
@include('organizer.partials.submit-modal')

@endsection
