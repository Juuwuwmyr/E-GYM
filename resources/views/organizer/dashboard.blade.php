@extends('organizer.layouts.app')
@section('title','Home')
@section('content')

<style>
.org-page { padding: 1.35rem 1.5rem 2.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .org-page { padding: 1rem 1rem 8rem; } }

/* App Hero Banner */
.app-hero {
  background: linear-gradient(135deg, #0f2240 0%, #1a3768 65%, #204178 100%);
  border-radius: 1.125rem;
  padding: 1.35rem 1.5rem;
  color: #fff;
  display: flex; align-items: center; justify-content: space-between;
  gap: 1rem; flex-wrap: wrap;
  margin-bottom: 1.15rem;
  box-shadow: 0 10px 28px rgba(15,34,64,.16);
  position: relative; overflow: hidden;
}
.app-hero::after {
  content: ''; position: absolute; right: -40px; top: -40px;
  width: 180px; height: 180px; border-radius: 50%;
  background: radial-gradient(circle, rgba(198,146,42,.24) 0%, transparent 70%);
  pointer-events: none;
}
.app-hero-kicker {
  display: inline-flex; align-items: center; gap: .35rem;
  font-size: .66rem; font-weight: 700; text-transform: uppercase; letter-spacing: .09em;
  color: #FCD34D; margin-bottom: .35rem;
}
.app-hero h1 { font-size: 1.3rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.2; }
.app-hero p  { font-size: .8rem; color: rgba(255,255,255,.72); margin-top: .3rem; }
.app-hero-actions { display: flex; gap: .5rem; flex-wrap: wrap; position: relative; z-index: 1; }
.app-hero-btn {
  display: inline-flex; align-items: center; gap: .4rem;
  padding: .52rem .95rem; border-radius: .75rem; font-size: .78rem; font-weight: 700;
  text-decoration: none; border: none; cursor: pointer; font-family: 'Inter', sans-serif;
  transition: transform .12s, background .15s;
}
.app-hero-btn:active { transform: scale(.96); }
.app-hero-btn.gold { background: linear-gradient(135deg,#D4A038 0%,#b48120 100%); color: #fff; box-shadow: 0 4px 14px rgba(198,146,42,.35); }
.app-hero-btn.glass { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.18); }
.app-hero-btn.glass:hover { background: rgba(255,255,255,.18); }
@media(max-width:600px){
  .app-hero { padding: 1.15rem 1.1rem; border-radius: 1rem; }
  .app-hero h1 { font-size: 1.12rem; }
  .app-hero-actions { width: 100%; }
  .app-hero-btn { flex: 1; justify-content: center; }
  .app-hero-btn.gold { display: none; } /* mobile uses floating New Request FAB */
}

/* Stat tiles */
.org-stats {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: .75rem;
  margin-bottom: 1.25rem;
}
.org-stat {
  min-width: 0;
  background: #fff; border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem; padding: .95rem 1rem;
  display: flex; align-items: center; gap: .75rem;
  text-decoration: none;
  box-shadow: 0 1px 3px rgba(15,34,64,.04), 0 4px 12px rgba(15,34,64,.02);
  transition: box-shadow .15s, border-color .15s, transform .15s;
}
.org-stat:hover { box-shadow: 0 6px 18px rgba(15,34,64,.08); border-color: rgba(15,34,64,.14); transform: translateY(-1px); }
.org-stat:active { transform: scale(.98); }
.org-stat-ico {
  width: 40px; height: 40px; border-radius: .75rem;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.org-stat-num { font-size: 1.45rem; font-weight: 800; color: #0f2240; line-height: 1; }
.org-stat-lbl { font-size: .65rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .07em; margin-top: .2rem; }
@media(max-width: 768px) {
  .org-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media(max-width: 360px) {
  .org-stats { gap: .5rem; }
  .org-stat { padding: .75rem; gap: .55rem; }
  .org-stat-num { font-size: 1.25rem; }
}

/* Main 2-col layout */
.org-dash-grid {
  display: grid;
  grid-template-columns: 1.35fr 1fr;
  gap: 1.15rem;
  align-items: start;
}
.org-dash-grid > div { min-width: 0; }
@media(max-width: 960px) {
  .org-dash-grid { grid-template-columns: minmax(0, 1fr); }
}

.org-card-head {
  display: flex; align-items: center; justify-content: space-between;
  padding: .95rem 1.15rem; border-bottom: 1px solid #F1F5F9;
  flex-wrap: wrap; gap: .5rem;
}
.org-card-title { font-size: .9rem; font-weight: 800; color: #0f2240; letter-spacing: -.01em; }
.org-card-sub   { font-size: .73rem; color: #94A3B8; margin-top: .1rem; }

/* Activity / Updates list */
.upd-item {
  display: flex; align-items: flex-start; gap: .8rem;
  padding: .95rem 1.15rem; border-bottom: 1px solid #F1F5F9;
  transition: background .12s;
}
.upd-item:last-child { border-bottom: none; }
.upd-item:hover { background: #FAFBFF; }
.upd-dot {
  width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; margin-top: .32rem;
  box-shadow: 0 0 0 3px rgba(15,34,64,.05);
}
.upd-top {
  display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem;
}
.upd-title { font-size: .85rem; font-weight: 700; color: #0f2240; line-height: 1.3; overflow-wrap: anywhere; }
.upd-meta  { font-size: .72rem; color: #64748B; margin-top: .3rem; display: flex; flex-wrap: wrap; gap: .3rem .65rem; align-items: center; }
.upd-chip  { background: #F1F5F9; color: #475569; padding: .12rem .45rem; border-radius: .375rem; font-size: .68rem; font-weight: 600; }
.upd-note  {
  margin-top: .5rem; font-size: .74rem; padding: .5rem .7rem;
  border-radius: .6rem; line-height: 1.45; overflow-wrap: anywhere;
}

/* Quick Actions */
.qa-grid {
  display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .625rem; padding: .95rem;
}
@media(max-width: 380px) { .qa-grid { grid-template-columns: 1fr; } }
.qa-btn {
  min-width: 0; overflow: hidden;
  display: flex; align-items: center; gap: .65rem;
  padding: .85rem .9rem; border-radius: .875rem;
  text-decoration: none; border: 1px solid rgba(15,34,64,.06);
  cursor: pointer; font-family: 'Inter', sans-serif; text-align: left;
  transition: box-shadow .15s, transform .15s;
}
.qa-btn:hover { box-shadow: 0 4px 14px rgba(15,34,64,.08); transform: translateY(-1px); }
.qa-btn:active { transform: scale(.97); }
.qa-btn > div:last-child { min-width: 0; }
.qa-ico {
  width: 36px; height: 36px; border-radius: .625rem;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.qa-lbl { font-size: .79rem; font-weight: 700; color: #0f2240; line-height: 1.25; overflow-wrap: anywhere; }
.qa-sub { font-size: .67rem; color: #64748B; margin-top: .1rem; overflow-wrap: anywhere; }

/* Upcoming schedule preview */
.sched-prev-row {
  display: flex; align-items: center; gap: .75rem;
  padding: .8rem 1.15rem; border-bottom: 1px solid #F1F5F9;
}
.sched-prev-row:last-child { border-bottom: none; }
.sched-prev-bar { width: 3.5px; height: 36px; border-radius: 999px; flex-shrink: 0; }
.sched-prev-date {
  min-width: 42px; text-align: center; flex-shrink: 0;
  background: #F4F6FA; border: 1px solid #E2E8F0;
  border-radius: .625rem; padding: .35rem .25rem;
}
.sched-prev-day { font-size: .95rem; font-weight: 800; color: #0f2240; line-height: 1; }
.sched-prev-mon { font-size: .55rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-top: .1rem; }
.sched-prev-top { display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem; }
.sched-prev-title { font-size: .82rem; font-weight: 700; color: #1E293B; line-height: 1.3; overflow-wrap: anywhere; }
.sched-prev-time  { font-size: .72rem; color: #64748B; margin-top: .18rem; }

/* Dark mode */
html[data-theme="dark"] .app-hero { background: linear-gradient(135deg, #1E1E1E 0%, #262626 100%); border: 1px solid #2F2F2F; box-shadow: 0 4px 16px rgba(0,0,0,.35); }
html[data-theme="dark"] .org-stat { background: #212121 !important; border-color: #2F2F2F !important; }
html[data-theme="dark"] .org-stat:hover { border-color: #3E3E3E !important; }
html[data-theme="dark"] .org-stat-num,
html[data-theme="dark"] .org-card-title,
html[data-theme="dark"] .upd-title,
html[data-theme="dark"] .qa-lbl,
html[data-theme="dark"] .sched-prev-title,
html[data-theme="dark"] .sched-prev-day { color: #F2F2F2 !important; }
html[data-theme="dark"] .org-stat-lbl,
html[data-theme="dark"] .org-card-sub,
html[data-theme="dark"] .upd-meta,
html[data-theme="dark"] .qa-sub,
html[data-theme="dark"] .sched-prev-time { color: #9E9E9E !important; }
html[data-theme="dark"] .org-card-head,
html[data-theme="dark"] .upd-item,
html[data-theme="dark"] .sched-prev-row { border-color: #2E2E2E !important; }
html[data-theme="dark"] .upd-item:hover { background: #272727 !important; }
html[data-theme="dark"] .upd-chip,
html[data-theme="dark"] .sched-prev-date { background: #2A2A2A !important; border-color: #353535 !important; color: #D4D4D4 !important; }
html[data-theme="dark"] .qa-btn { background: #272727 !important; border-color: #323232 !important; }
html[data-theme="dark"] .upd-note { background: #282828 !important; border-color: #3A3A3A !important; color: #E4E4E4 !important; }

/* Swipeable stat tiles + quick actions (mobile app feel, ≤767px only) */
@media(max-width:767px){
  .org-stats{
    display:flex;gap:.625rem;
    overflow-x:auto;overflow-y:hidden;
    scroll-snap-type:x mandatory;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;
    padding-bottom:.35rem;margin-bottom:1.1rem;
  }
  .org-stats::-webkit-scrollbar{display:none;}
  .org-stat{flex:0 0 62%;scroll-snap-align:start;scroll-margin-left:.25rem;}

  .qa-grid{
    display:flex;gap:.625rem;
    overflow-x:auto;overflow-y:hidden;
    scroll-snap-type:x mandatory;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;
  }
  .qa-grid::-webkit-scrollbar{display:none;}
  .qa-btn{flex:0 0 76%;scroll-snap-align:start;}
}

/* Docked hero: square top corners, rounded bottom corners (mobile only) */
@media(max-width:767px){
  .org-page .app-hero{
    margin:-1rem -1rem 1.15rem;
    padding-left:1.25rem;padding-right:1.25rem;
    border-radius:0 0 1.125rem 1.125rem;
  }
}
</style>

<div class="org-page">

  {{-- App Hero Summary Card --}}
  <div class="app-hero">
    <div style="position:relative;z-index:1;min-width:0;max-width:100%;">
      <div class="app-hero-kicker">
        <span style="width:6px;height:6px;border-radius:50%;background:#10B981;display:inline-block;"></span>
        MGSO-GymSched &middot; {{ now()->format('M d, Y') }}
      </div>
      <h1>Hi, {{ explode(' ', session('organizer_name'))[0] }}</h1>
      <p>
        {{ $stats['pending'] }} pending request{{ $stats['pending']===1?'':'s' }}
        &middot; {{ $stats['approved'] }} approved
        &middot; {{ count($schedules) }} upcoming gym event{{ count($schedules)===1?'':'s' }}
      </p>
    </div>
    <div class="app-hero-actions">
      <a href="{{ route('organizer.schedule.index') }}" class="app-hero-btn glass">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75"/></svg>
        Check Schedule
      </a>
      <button type="button" onclick="openModal('submitModal')" class="app-hero-btn gold">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        New Request
      </button>
    </div>
  </div>

  {{-- Clickable Stat Tiles --}}
  <div class="org-stats">
    @foreach([
      ['Total',    $stats['total'],    '#6366F1', route('organizer.requests.index'),                  'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
      ['Pending',  $stats['pending'],  '#F59E0B', route('organizer.requests.index').'?status=pending', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
      ['Approved', $stats['approved'], '#10B981', route('organizer.requests.index').'?status=approved','M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
      ['Rejected', $stats['rejected'], '#EF4444', route('organizer.requests.index').'?status=rejected','M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ] as [$label, $val, $color, $url, $path])
    <a href="{{ $url }}" class="org-stat">
      <div class="org-stat-ico" style="background:{{ $color }}18;">
        <svg width="19" height="19" fill="none" viewBox="0 0 24 24" stroke="{{ $color }}" stroke-width="1.85">
          <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
        </svg>
      </div>
      <div>
        <div class="org-stat-num">{{ $val }}</div>
        <div class="org-stat-lbl">{{ $label }}</div>
      </div>
    </a>
    @endforeach
  </div>

  {{-- Main 2-Column Workspace --}}
  <div class="org-dash-grid">

    {{-- Left: Recent Updates & Decisions --}}
    <div class="card" style="overflow:hidden;">
      <div class="org-card-head">
        <div>
          <div class="org-card-title">Recent Request Updates</div>
          <div class="org-card-sub">Latest decisions, remarks, and submissions</div>
        </div>
        <a href="{{ route('organizer.requests.index') }}" class="btn btn-ghost btn-xs">Manage All &rarr;</a>
      </div>

      @forelse($requests as $r)
      @php
        $dotColor = $r['status']==='approved' ? '#10B981' : ($r['status']==='rejected' ? '#EF4444' : ($r['status']==='pending' ? '#F59E0B' : ($r['status']==='review' ? '#3B82F6' : '#94A3B8')));
      @endphp
      <div class="upd-item">
        <div class="upd-dot" style="background:{{ $dotColor }};"></div>
        <div style="flex:1;min-width:0;">
          <div class="upd-top">
            <div class="upd-title">{{ $r['event_name'] }}</div>
            @if($r['status']==='pending')    <span class="bdg bp" style="flex-shrink:0;">Pending</span>
            @elseif($r['status']==='review') <span class="bdg br" style="flex-shrink:0;">For Review</span>
            @elseif($r['status']==='approved')<span class="bdg ba" style="flex-shrink:0;">Approved</span>
            @elseif($r['status']==='rejected')<span class="bdg brej" style="flex-shrink:0;">Rejected</span>
            @else <span class="bdg bc2" style="flex-shrink:0;">{{ ucfirst($r['status']) }}</span>
            @endif
          </div>
          <div class="upd-meta">
            <span class="upd-chip" style="font-family:monospace;color:#4F46E5;background:#EEF2FF;">{{ $r['reference_number'] }}</span>
            <span class="upd-chip">{{ \Carbon\Carbon::parse($r['event_date'])->format('M d, Y') }}</span>
            <span>{{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}</span>
          </div>
          @if(!empty($r['admin_remarks']))
          <div class="upd-note" style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;">
            <strong>MGSO Remark:</strong> {{ $r['admin_remarks'] }}
          </div>
          @endif
          @if(!empty($r['rejection_reason']))
          <div class="upd-note" style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;">
            <strong>Rejection Reason:</strong> {{ $r['rejection_reason'] }}
          </div>
          @endif
          @if(!empty($r['cancellation_reason']))
          <div class="upd-note" style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;">
            <strong>Cancellation Reason:</strong> {{ $r['cancellation_reason'] }}
          </div>
          @endif
          @if(!empty($r['reschedule_reason']))
          <div class="upd-note" style="background:#FFFBEB;border:1px solid #FDE68A;color:#92400E;">
            <strong>Move Schedule Reason:</strong> {{ $r['reschedule_reason'] }}
          </div>
          @endif
          <div style="margin-top:.55rem;display:flex;gap:.5rem;flex-wrap:wrap;">
            <a href="{{ route('organizer.requests.index') }}?q={{ urlencode($r['reference_number']) }}" class="btn btn-ghost btn-xs">
              View Details &rarr;
            </a>
          </div>
        </div>
      </div>
      @empty
      <div style="text-align:center;padding:2.75rem 1.25rem;color:#94A3B8;font-size:.825rem;">
        No event requests yet.
        <div style="margin-top:.65rem;">
          <button onclick="openModal('submitModal')" class="btn btn-gold btn-xs">Submit Your First Request</button>
        </div>
      </div>
      @endforelse
    </div>

    {{-- Right: Quick Actions + Upcoming Schedule Preview --}}
    <div style="display:flex;flex-direction:column;gap:1.15rem;">

      {{-- Quick Actions --}}
      <div class="card" style="overflow:hidden;">
        <div class="org-card-head">
          <div class="org-card-title">Quick Actions</div>
        </div>
        <div class="qa-grid">
          <button type="button" onclick="openModal('submitModal')" class="qa-btn" style="background:#FFFBEB;">
            <div class="qa-ico" style="background:#FEF3C7;">
              <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="#C6922A" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
            <div>
              <div class="qa-lbl">New Request</div>
              <div class="qa-sub">Book the gym</div>
            </div>
          </button>

          <a href="{{ route('organizer.schedule.index') }}" class="qa-btn" style="background:#EFF6FF;">
            <div class="qa-ico" style="background:#DBEAFE;">
              <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="#2563EB" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75"/></svg>
            </div>
            <div>
              <div class="qa-lbl">Check Slots</div>
              <div class="qa-sub">Calendar &amp; conflicts</div>
            </div>
          </a>

          <a href="{{ route('organizer.requests.index') }}?status=pending" class="qa-btn" style="background:#F8FAFC;">
            <div class="qa-ico" style="background:#E2E8F0;">
              <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="#475569" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
              <div class="qa-lbl">Pending Queue</div>
              <div class="qa-sub">Track review status</div>
            </div>
          </a>

          <a href="{{ route('organizer.requests.index') }}?status=approved" class="qa-btn" style="background:#ECFDF5;">
            <div class="qa-ico" style="background:#D1FAE5;">
              <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="#059669" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
              <div class="qa-lbl">Approved Passes</div>
              <div class="qa-sub">Print confirmation</div>
            </div>
          </a>
        </div>
      </div>

      {{-- Upcoming Schedule Preview --}}
      <div class="card" style="overflow:hidden;">
        <div class="org-card-head">
          <div>
            <div class="org-card-title">Upcoming Gym Events</div>
            <div class="org-card-sub">Next scheduled activities</div>
          </div>
          <a href="{{ route('organizer.schedule.index') }}" class="btn btn-ghost btn-xs">Full Calendar &rarr;</a>
        </div>

        @forelse($schedules as $s)
        <div class="sched-prev-row">
          <div class="sched-prev-bar" style="background:{{ $s['status']==='approved' ? '#10B981' : '#3B82F6' }};"></div>
          <div class="sched-prev-date">
            <div class="sched-prev-day">{{ \Carbon\Carbon::parse($s['event_date'])->format('d') }}</div>
            <div class="sched-prev-mon">{{ \Carbon\Carbon::parse($s['event_date'])->format('M') }}</div>
          </div>
          <div style="flex:1;min-width:0;">
            <div class="sched-prev-top">
              <div class="sched-prev-title">{{ $s['event_title'] }}</div>
              @if($s['status']==='approved') <span class="bdg ba" style="flex-shrink:0;">Approved</span>
              @else <span class="bdg br" style="flex-shrink:0;">Reserved</span>
              @endif
            </div>
            <div class="sched-prev-time">{{ \Carbon\Carbon::parse($s['event_date'])->format('D') }} &middot; {{ date('g:i A', strtotime($s['start_time'])) }} – {{ date('g:i A', strtotime($s['end_time'])) }}</div>
          </div>
        </div>
        @empty
        <div style="text-align:center;padding:2rem 1rem;color:#94A3B8;font-size:.8rem;">No upcoming scheduled events.</div>
        @endforelse
      </div>

    </div>
  </div>

</div>

@include('organizer.partials.submit-modal')

@endsection
