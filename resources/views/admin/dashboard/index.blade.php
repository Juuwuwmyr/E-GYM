@extends('admin.layouts.app')
@section('title','Dashboard')
@section('breadcrumb','Dashboard')
@section('content')

<style>
/* ── Stat strip ── */
.stat-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: .875rem;
  margin-bottom: 1.25rem;
}
.stat-pill {
  min-width: 0;
  background: #fff;
  border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem;
  padding: 1rem 1.15rem;
  display: flex;
  align-items: center;
  gap: .8rem;
  box-shadow: 0 1px 3px rgba(15,34,64,.04), 0 4px 12px rgba(15,34,64,.02);
  transition: box-shadow .15s, transform .15s;
}
.stat-pill:hover { box-shadow: 0 6px 18px rgba(15,34,64,.08); transform: translateY(-1px); }
.stat-pill-ico {
  width: 40px; height: 40px;
  border-radius: .75rem;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.stat-pill-num {
  font-size: 1.5rem; font-weight: 800; color: #0f2240; line-height: 1;
}
.stat-pill-lbl {
  font-size: .66rem; font-weight: 700; color: #94A3B8;
  text-transform: uppercase; letter-spacing: .07em; margin-top: .2rem;
}
.stat-pill-badge {
  margin-left: auto;
  font-size: .6rem; font-weight: 700;
  padding: .15rem .5rem; border-radius: 999px;
  white-space: nowrap; flex-shrink: 0;
}

/* ── Mobile stat strip: clean 2x2 grid ── */
@media (max-width: 768px) {
  .stat-strip {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .65rem;
  }
  .stat-pill {
    flex-direction: column;
    align-items: flex-start;
    gap: .45rem;
    padding: .9rem;
  }
  .stat-pill-badge { margin-left: 0; }
  .stat-pill-num { font-size: 1.55rem; }
}
@media (max-width: 360px) {
  .stat-strip { gap: .5rem; }
  .stat-pill { padding: .75rem; }
}

/* ── Recent requests card list (mobile) ── */
.req-card-list { display: none; }
@media (max-width: 768px) {
  .req-table-wrap { display: none; }
  .req-card-list  { display: flex; flex-direction: column; gap: .625rem; padding: .75rem; }
}
.req-card {
  background: #F8FAFC;
  border: 1px solid rgba(15,34,64,.07);
  border-radius: .875rem;
  padding: .875rem 1rem;
}
.req-card-top {
  display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem;
  margin-bottom: .5rem;
}
.req-card-ref {
  font-family: monospace; font-size: .72rem;
  font-weight: 700; color: #6366F1;
}
.req-card-title {
  font-size: .8125rem; font-weight: 700; color: #1E293B; line-height: 1.3; overflow-wrap: anywhere;
}
.req-card-purpose {
  font-size: .7rem; color: #94A3B8; margin-top: .1rem; overflow-wrap: anywhere;
}
.req-card-meta {
  display: flex; align-items: center; gap: .5rem; flex-wrap: wrap;
  margin-top: .5rem; padding-top: .5rem; border-top: 1px solid #E2E8F0;
}
.req-card-meta-item {
  display: flex; align-items: center; gap: .3rem;
  font-size: .7rem; color: #64748B;
}

/* ── Dashboard main grid ── */
.dash-grid {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 1.25rem;
}
@media (max-width: 900px) {
  .dash-grid { grid-template-columns: 1fr; }
}

/* ── Quick actions: 2-col on all, 4-col on wide mobile ── */
.qa-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: .625rem;
  padding: .875rem;
}
@media (max-width: 500px) {
  .qa-grid { grid-template-columns: repeat(2,1fr); }
}
.qa-btn {
  display: flex; align-items: center; gap: .75rem;
  padding: .875rem 1rem;
  border-radius: .625rem;
  text-decoration: none;
  border: 1px solid transparent;
  transition: box-shadow .15s, transform .15s;
}
.qa-btn:hover { box-shadow: 0 3px 12px rgba(0,0,0,.08); transform: translateY(-1px); }
.qa-btn-ico {
  width: 34px; height: 34px; border-radius: .5rem;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.qa-btn-lbl { font-size: .78rem; font-weight: 600; color: #1E293B; line-height: 1.3; }
.qa-btn-sub { font-size: .66rem; color: #94A3B8; margin-top: .1rem; }

/* ── Upcoming events ── */
.ev-row {
  display: flex; align-items: center; gap: .875rem;
  padding: .75rem 1.25rem;
  border-bottom: 1px solid #F8FAFC;
  transition: background .12s;
}
.ev-row:last-child { border-bottom: none; }
.ev-row:hover { background: #FAFAFA; }
.ev-date-box {
  text-align: center; min-width: 34px;
  background: #F1F5F9; border-radius: .5rem;
  padding: .3rem .2rem;
}
.ev-date-day  { font-size: 1rem; font-weight: 800; color: #0f2240; line-height: 1; }
.ev-date-mon  { font-size: .55rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; }
.ev-bar       { width: 3px; height: 36px; border-radius: 2px; flex-shrink: 0; }
.ev-title     { font-size: .8125rem; font-weight: 600; color: #1E293B; }
.ev-time      { font-size: .7rem; color: #94A3B8; margin-top: .1rem; }
</style>

<div class="pgbody">

  {{-- ══ HEADER ══ --}}
  <div class="pgheader" style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.25rem;">
    <div>
      <h1 class="pgtitle">Dashboard</h1>
      <p class="pgsub">Welcome back, Admin. Here's what's happening today.</p>
    </div>
  </div>

  {{-- ══ STAT STRIP ══ --}}
  <div class="stat-strip">

    <div class="stat-pill">
      <div class="stat-pill-ico" style="background:#EFF6FF;">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#3B82F6" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
      </div>
      <div>
        <div class="stat-pill-num">{{ $stats['total'] }}</div>
        <div class="stat-pill-lbl">Total Requests</div>
      </div>
      <span class="stat-pill-badge" style="background:#EFF6FF;color:#1D4ED8;">All time</span>
    </div>

    <div class="stat-pill">
      <div class="stat-pill-ico" style="background:#FFFBEB;">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#F59E0B" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <div class="stat-pill-num">{{ $stats['pending'] }}</div>
        <div class="stat-pill-lbl">Pending Review</div>
      </div>
      <span class="stat-pill-badge" style="background:#FEF3C7;color:#92400E;">Action needed</span>
    </div>

    <div class="stat-pill">
      <div class="stat-pill-ico" style="background:#F0FDF4;">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#10B981" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <div class="stat-pill-num">{{ $stats['approved'] }}</div>
        <div class="stat-pill-lbl">Approved</div>
      </div>
      <span class="stat-pill-badge" style="background:#D1FAE5;color:#065F46;">This month</span>
    </div>

    <div class="stat-pill">
      <div class="stat-pill-ico" style="background:#F8FAFC;">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#64748B" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
      </div>
      <div>
        <div class="stat-pill-num">{{ $stats['scheduled'] }}</div>
        <div class="stat-pill-lbl">Scheduled</div>
      </div>
      <span class="stat-pill-badge" style="background:#F1F5F9;color:#475569;">{{ now()->format('M Y') }}</span>
    </div>

  </div>

  {{-- ══ MAIN GRID ══ --}}
  <div class="dash-grid">

    {{-- Recent Requests --}}
    <div class="card">
      <div class="ch">
        <div>
          <div class="ct">Recent Event Requests</div>
          <div class="cs">Latest submissions requiring attention</div>
        </div>
        <a href="{{ route('admin.requests.index') }}" class="btn btn-ghost btn-sm">View All →</a>
      </div>

      {{-- Desktop table --}}
      <div class="req-table-wrap" style="overflow-x:auto;">
        <table class="tbl">
          <thead><tr>
            <th>Ref #</th><th>Event</th><th>Organizer</th><th>Date</th><th>Status</th><th></th>
          </tr></thead>
          <tbody>
            @foreach($recent as $r)
            <tr>
              <td data-label="Ref #"><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['ref'] }}</span></td>
              <td data-label="Event">
                <div style="font-weight:600;font-size:.8125rem;color:#1E293B;">{{ $r['event'] }}</div>
                <div style="font-size:.7rem;color:#94A3B8;">{{ $r['purpose'] }}</div>
              </td>
              <td data-label="Organizer" style="font-size:.8rem;color:#374151;">{{ $r['org'] }}</td>
              <td data-label="Date" style="font-size:.8rem;color:#374151;white-space:nowrap;">{{ $r['date'] }}</td>
              <td data-label="Status">
                @if($r['status']==='pending')       <span class="bdg bp">Pending</span>
                @elseif($r['status']==='approved')  <span class="bdg ba">Approved</span>
                @elseif($r['status']==='review')    <span class="bdg br">For Review</span>
                @elseif($r['status']==='rejected')  <span class="bdg brej">Rejected</span>
                @elseif($r['status']==='cancelled') <span class="bdg bc2">Cancelled</span>
                @elseif($r['status']==='rescheduled')<span class="bdg bp">Rescheduled</span>
                @else <span class="bdg bc2">{{ ucfirst($r['status']) }}</span>
                @endif
              </td>
              <td data-label="Action">
                <a href="{{ route('admin.requests.index') }}?q={{ urlencode($r['ref']) }}" class="btn btn-ghost btn-xs">View</a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Mobile card list --}}
      <div class="req-card-list">
        @forelse($recent as $r)
        <div class="req-card">
          <div class="req-card-top">
            <div>
              <div class="req-card-ref">{{ $r['ref'] }}</div>
              <div class="req-card-title">{{ $r['event'] }}</div>
              <div class="req-card-purpose">{{ $r['purpose'] }}</div>
            </div>
            @if($r['status']==='pending')       <span class="bdg bp" style="flex-shrink:0;">Pending</span>
            @elseif($r['status']==='approved')  <span class="bdg ba" style="flex-shrink:0;">Approved</span>
            @elseif($r['status']==='review')    <span class="bdg br" style="flex-shrink:0;">Review</span>
            @elseif($r['status']==='rejected')  <span class="bdg brej" style="flex-shrink:0;">Rejected</span>
            @elseif($r['status']==='cancelled') <span class="bdg bc2" style="flex-shrink:0;">Cancelled</span>
            @elseif($r['status']==='rescheduled')<span class="bdg bp" style="flex-shrink:0;">Rescheduled</span>
            @else <span class="bdg bc2" style="flex-shrink:0;">{{ ucfirst($r['status']) }}</span>
            @endif
          </div>
          <div class="req-card-meta">
            <span class="req-card-meta-item">
              <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
              {{ $r['org'] }}
            </span>
            <span class="req-card-meta-item">
              <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75"/></svg>
              {{ $r['date'] }}
            </span>
            <a href="{{ route('admin.requests.index') }}?q={{ urlencode($r['ref']) }}" class="btn btn-ghost btn-xs" style="margin-left:auto;">View →</a>
          </div>
        </div>
        @empty
        <div style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8rem;">No recent requests.</div>
        @endforelse
      </div>
    </div>

    {{-- Right column --}}
    <div style="display:flex;flex-direction:column;gap:1.25rem;">

      {{-- Upcoming Events --}}
      <div class="card">
        <div class="ch">
          <div class="ct">Upcoming Events</div>
          <a href="{{ route('admin.schedule.index') }}" class="btn btn-ghost btn-xs">Calendar</a>
        </div>
        @forelse($upcoming as $u)
        <div class="ev-row">
          <div class="ev-date-box">
            <div class="ev-date-day">{{ $u['day'] }}</div>
            <div class="ev-date-mon">{{ $u['mon'] }}</div>
          </div>
          <div class="ev-bar" style="background:{{ $u['color'] }};"></div>
          <div style="flex:1;min-width:0;">
            <div class="ev-title">{{ $u['title'] }}</div>
            <div class="ev-time">{{ $u['time'] }}</div>
          </div>
        </div>
        @empty
        <div style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8rem;">No upcoming events.</div>
        @endforelse
      </div>

      {{-- Quick Actions --}}
      <div class="card">
        <div class="ch"><div class="ct">Quick Actions</div></div>
        <div class="qa-grid">
          @foreach([
            [route('admin.requests.index'), '#EFF6FF','#3B82F6',
             'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
             'Review Requests','All pending items'],
            [route('admin.schedule.index'),'#FFFBEB','#F59E0B',
             'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
             'Manage Schedule','View calendar'],
            [route('admin.logs.index'),    '#F0FDF4','#10B981',
             'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
             'Activity Logs','Audit trail'],
            [route('admin.settings.index'),'#F8FAFC','#64748B',
             'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
             'Settings','System config'],
          ] as $qa)
          <a href="{{ $qa[0] }}" class="qa-btn" style="background:{{ $qa[1] }};">
            <div class="qa-btn-ico" style="background:{{ $qa[1] }}; filter:brightness(.93);">
              <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="{{ $qa[2] }}" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $qa[3] }}"/></svg>
            </div>
            <div>
              <div class="qa-btn-lbl">{{ $qa[4] }}</div>
              <div class="qa-btn-sub">{{ $qa[5] }}</div>
            </div>
          </a>
          @endforeach
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
