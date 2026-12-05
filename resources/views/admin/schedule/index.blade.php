@extends('admin.layouts.app')
@section('title','Schedule Management')
@section('breadcrumb','Schedule')
@section('content')

<style>
/* ── Page ── */
.sched-page { padding: 1.35rem 1.5rem 2.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .sched-page { padding: 1rem 1rem 6rem; } }

/* ── Sticky toolbar ── */
.sched-toolbar {
  position: sticky; top: 60px; z-index: 40;
  background: #F4F6FA;
  padding: .75rem 0 .875rem;
  margin-bottom: .75rem;
  display: flex; align-items: center;
  justify-content: space-between; gap: .75rem;
}
@media(max-width:860px){ .sched-toolbar { top: 56px; } }
@media(max-width:600px){
  .sched-toolbar { flex-wrap: wrap; }
  .sched-toolbar .btn { width: 100%; justify-content: center; }
}

/* ── Stat strip ── */
.sched-stats {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: .75rem;
  margin-bottom: 1.25rem;
}
.sched-stat {
  min-width: 0;
  background: #fff; border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem; padding: .9rem 1rem;
  display: flex; align-items: center; gap: .75rem;
  box-shadow: 0 1px 3px rgba(15,34,64,.04), 0 4px 12px rgba(15,34,64,.02);
}
@media(max-width:768px){
  .sched-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media(max-width:360px){
  .sched-stats { gap: .5rem; }
  .sched-stat { padding: .75rem; gap: .55rem; }
}
.sched-stat-dot {
  width: 36px; height: 36px; border-radius: .5rem;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.sched-stat-num  { font-size: 1.5rem; font-weight: 800; color: #0f2240; line-height: 1; }
.sched-stat-lbl  { font-size: .65rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .07em; margin-top: .15rem; }

/* ── Main 2-col grid ── */
.sched-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.25rem;
  align-items: start;
}

/* ── Horizontal toggle row (Conflict Checker + Upcoming Events) ── */
.sched-panel-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1.25rem;
}
@media(max-width:640px){
  .sched-panel-row { grid-template-columns: 1fr; }
}

/* make event pills smaller on tiny screens but always visible */
@media(max-width:420px){
  .cal-cell-num { font-size: .62rem; }
  .cal-event-pill { font-size: .5rem; padding: .08rem .25rem; }
}

/* ── Calendar card ── */
.cal-header {
  display: flex; align-items: center;
  justify-content: space-between;
  padding: .875rem 1.1rem;
  border-bottom: 1px solid #F1F5F9;
  flex-wrap: wrap; gap: .5rem;
}
.cal-nav { display: flex; align-items: center; gap: .5rem; }
.cal-month { font-size: .95rem; font-weight: 800; color: #0f2240; min-width: 130px; text-align: center; }
.cal-count { font-size: .72rem; color: #94A3B8; }

.cal-grid-wrap { padding: .875rem 1rem; }
.cal-day-headers {
  display: grid; grid-template-columns: repeat(7,1fr);
  margin-bottom: .4rem;
}
.cal-day-hdr {
  text-align: center; font-size: .62rem; font-weight: 700;
  color: #CBD5E1; text-transform: uppercase; padding: .3rem 0;
}
.cal-cells { display: grid; grid-template-columns: repeat(7,1fr); gap: 2px; }
.cal-cell {
  min-height: 72px; border-radius: .4rem;
  border: 1.5px solid #F1F5F9; padding: .3rem .35rem;
  background: #fff; transition: border-color .12s, box-shadow .12s;
  position: relative; overflow: hidden;
}
.cal-cell.today { border-color: #C6922A; background: #FFFBEB; }
.cal-cell.has-events { cursor: pointer; }
.cal-cell.has-events:hover { border-color: #C6922A; box-shadow: 0 2px 10px rgba(0,0,0,.07); }
.cal-cell.empty { background: #F8FAFC; border-color: #F8FAFC; }
.cal-cell-num {
  font-size: .72rem; font-weight: 600; color: #374151; display: block; line-height: 1;
}
.cal-cell.today .cal-cell-num { color: #C6922A; font-weight: 800; }
.cal-cell.past  .cal-cell-num { color: #CBD5E1; }
.cal-event-pill {
  margin-top: .2rem; font-size: .56rem; font-weight: 700; color: #fff;
  border-radius: .2rem; padding: .1rem .3rem; line-height: 1.3;
  overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block;
}
.cal-more { font-size: .56rem; color: #94A3B8; margin-top: .1rem; }

@media(max-width:500px){
  .cal-cell { min-height: 46px; padding: .2rem .2rem; }
}

.cal-legend {
  display: flex; flex-wrap: wrap; gap: .75rem;
  padding: .75rem 1.1rem; border-top: 1px solid #F1F5F9;
  background: #F8FAFC;
}
.cal-legend-item {
  display: flex; align-items: center; gap: .35rem;
  font-size: .68rem; color: #64748B;
}
.cal-legend-dot { width: 9px; height: 9px; border-radius: 2px; display: inline-block; }

/* ── Conflict checker result ── */
.conflict-result {
  margin-top: .875rem; padding: .7rem .9rem;
  border-radius: .5rem; font-size: .8rem; font-weight: 500;
  display: flex; flex-direction: column; gap: .3rem;
}
.conflict-result.ok  { background: #D1FAE5; border: 1px solid #A7F3D0; color: #065F46; }
.conflict-result.bad { background: #FEE2E2; border: 1px solid #FECACA; color: #991B1B; }

/* ── Upcoming events list ── */
.upev-row {
  display: flex; align-items: center; justify-content: space-between;
  padding: .7rem 1.1rem; border-bottom: 1px solid #F8FAFC;
  gap: .75rem; transition: background .1s;
}
.upev-row:last-child { border-bottom: none; }
.upev-row:hover { background: #FAFAFA; }
.upev-date {
  text-align: center; min-width: 34px; flex-shrink: 0;
  background: #F1F5F9; border-radius: .375rem; padding: .3rem .2rem;
}
.upev-day { font-size: .9rem; font-weight: 800; color: #0f2240; line-height: 1; }
.upev-mon { font-size: .55rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; }
.upev-title { font-size: .8rem; font-weight: 600; color: #1E293B; overflow-wrap: anywhere; }
.upev-time  { font-size: .68rem; color: #94A3B8; margin-top: .1rem; }
</style>

<div class="sched-page">

  {{-- ══ STICKY TOOLBAR ══ --}}
  <div class="sched-toolbar">
    <div>
      <h1 class="pgtitle" style="font-size:1.1rem;">Schedule Management</h1>
      <p class="pgsub" style="font-size:.75rem;">Approved requests appear automatically.</p>
    </div>
    <button onclick="openModal('addEvent')" class="btn btn-navy btn-sm">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Add Event
    </button>
  </div>

  {{-- ══ STAT STRIP ══ --}}
  <div class="sched-stats">
    @foreach([
      ['Total',     $stats['total'],     '#6366F1'],
      ['Approved',  $stats['approved'],  '#10B981'],
      ['Reserved',  $stats['reserved'],  '#3B82F6'],
      ['Completed', $stats['completed'], '#94A3B8'],
    ] as [$label, $val, $color])
    <div class="sched-stat">
      <div class="sched-stat-dot" style="background:{{ $color }}18;">
        <div style="width:10px;height:10px;border-radius:50%;background:{{ $color }};"></div>
      </div>
      <div>
        <div class="sched-stat-num">{{ $val }}</div>
        <div class="sched-stat-lbl">{{ $label }}</div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- ══ MAIN GRID ══ --}}
  <div class="sched-grid">

    {{-- ── CONFLICT CHECKER + UPCOMING EVENTS (horizontal row above calendar) ── --}}
    <div class="sched-panel-row">

      {{-- Conflict Checker --}}
      <div class="card">
        <div class="ch" style="cursor:pointer;user-select:none;" onclick="toggleCard('conflictBody','conflictChev')">
          <div class="ct" style="display:flex;align-items:center;gap:.4rem;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#EF4444" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
            Conflict Checker
          </div>
          <svg id="conflictChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
               width="15" height="15"
               style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
          </svg>
        </div>
        <div id="conflictBody" style="border-top:1px solid #F1F5F9;">
          <div style="padding:1rem;">
            <form method="POST" action="{{ route('admin.schedule.check') }}">
              @csrf
              <div style="margin-bottom:.65rem;">
                <label class="fl">Date</label>
                <input type="date" name="check_date" class="fi" value="{{ request('check_date', now()->format('Y-m-d')) }}"/>
              </div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;margin-bottom:.75rem;">
                <div><label class="fl">Start</label><input type="time" name="start_time" class="fi" value="{{ request('start_time','09:00') }}"/></div>
                <div><label class="fl">End</label><input type="time" name="end_time" class="fi" value="{{ request('end_time','17:00') }}"/></div>
              </div>
              <button type="submit" class="btn btn-navy btn-sm" style="width:100%;justify-content:center;">Check Availability</button>
            </form>
            @if(session('conflict_result'))
            <div class="conflict-result {{ session('conflict_result.available') ? 'ok' : 'bad' }}">
              <div style="display:flex;align-items:center;gap:.5rem;font-weight:700;">
                @if(session('conflict_result.available'))
                  <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @else
                  <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c.866 1.5-.217 3.374-1.948 3.374H4.645c-1.73 0-2.813-1.874-1.948-3.374L10.051 3.378c.866-1.5 3.032-1.5 3.898 0l7.354 12.748zM12 15.75h.007v.008H12v-.008z"/></svg>
                @endif
                {{ session('conflict_result.message') }}
              </div>
              @if(!session('conflict_result.available') && !empty(session('conflict_result.conflicts')))
              <div style="font-size:.73rem;opacity:.85;padding-left:1.25rem;">
                @foreach(session('conflict_result.conflicts') as $cf)
                <div>• {{ $cf->event_title }} ({{ date('g:i A', strtotime($cf->start_time)) }}–{{ date('g:i A', strtotime($cf->end_time)) }})</div>
                @endforeach
              </div>
              @endif
            </div>
            @endif
          </div>
        </div>
      </div>

      {{-- Upcoming Events --}}
      <div class="card" style="overflow:hidden;">
        <div class="ch" style="cursor:pointer;user-select:none;" onclick="toggleCard('upevBody','upevChev')">
          <div class="ct">Upcoming Events</div>
          <div style="display:flex;align-items:center;gap:.5rem;">
            <span style="font-size:.72rem;color:#94A3B8;font-weight:500;">Next 30 days</span>
            <svg id="upevChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
                 width="15" height="15"
                 style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
            </svg>
          </div>
        </div>
        <div id="upevBody" style="border-top:1px solid #F1F5F9;max-height:320px;overflow-y:auto;">
          @forelse($upcoming as $s)
          <div class="upev-row">
            <div class="upev-date">
              <div class="upev-day">{{ \Carbon\Carbon::parse($s->event_date)->format('d') }}</div>
              <div class="upev-mon">{{ \Carbon\Carbon::parse($s->event_date)->format('M') }}</div>
            </div>
            <div style="flex:1;min-width:0;">
              <div class="upev-title">{{ Str::limit($s->event_title, 28) }}</div>
              <div class="upev-time">{{ date('g:i A', strtotime($s->start_time)) }} – {{ date('g:i A', strtotime($s->end_time)) }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:.35rem;flex-shrink:0;">
              <span class="bdg {{ $s->status==='approved' ? 'ba' : 'br' }}">{{ ucfirst($s->status) }}</span>
              <form method="POST" action="{{ route('admin.schedule.archive', $s->id) }}" title="Archive event">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-xs" style="background:#F1F5F9;color:#475569;padding:.25rem .45rem;font-size:.66rem;">Archive</button>
              </form>
              <form method="POST" action="{{ route('admin.schedule.destroy', $s->id) }}"
                    onsubmit="return confirm('Remove this event?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;padding:.25rem .4rem;" title="Delete">
                  <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </form>
            </div>
          </div>
          @empty
          <div style="text-align:center;padding:2rem 1rem;color:#94A3B8;font-size:.8125rem;">
            <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25" style="margin:0 auto .5rem;display:block;color:#E2E8F0;">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
            </svg>
            No upcoming events in the next 30 days.
          </div>
          @endforelse
        </div>
      </div>

    </div>{{-- /sched-panel-row --}}

    @if(isset($archivedSchedules) && $archivedSchedules->isNotEmpty())
    {{-- Archived Schedules Collapsible Card --}}
    <div class="card" style="overflow:hidden;margin-bottom:1.15rem;">
      <div class="ch" style="cursor:pointer;user-select:none;" onclick="toggleCard('archBody','archChev')">
        <div class="ct">Archived Schedules ({{ $archivedSchedules->count() }})</div>
        <svg id="archChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="15" height="15" style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
        </svg>
      </div>
      <div id="archBody" style="display:none;border-top:1px solid #F1F5F9;max-height:280px;overflow-y:auto;">
        @foreach($archivedSchedules as $as)
        <div class="upev-row">
          <div class="upev-date" style="background:#94A3B8;">
            <div class="upev-day">{{ \Carbon\Carbon::parse($as->event_date)->format('d') }}</div>
            <div class="upev-mon">{{ \Carbon\Carbon::parse($as->event_date)->format('M') }}</div>
          </div>
          <div style="flex:1;min-width:0;">
            <div class="upev-title">{{ $as->event_title }}</div>
            <div class="upev-time">{{ \Carbon\Carbon::parse($as->event_date)->format('M d, Y') }} · {{ date('g:i A', strtotime($as->start_time)) }} – {{ date('g:i A', strtotime($as->end_time)) }}</div>
          </div>
          <div style="display:flex;align-items:center;gap:.35rem;flex-shrink:0;">
            <form method="POST" action="{{ route('admin.schedule.restore', $as->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;">Restore</button>
            </form>
            <form method="POST" action="{{ route('admin.schedule.destroy', $as->id) }}" onsubmit="return confirm('Delete this archived event permanently?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;">Delete</button>
            </form>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ── CALENDAR ── --}}
    <div class="card" style="overflow:hidden;">
      <div class="cal-header">
        <div class="cal-nav">
          <a href="{{ route('admin.schedule.index', ['year'=>$date->copy()->subMonth()->format('Y'),'month'=>$date->copy()->subMonth()->format('n')]) }}"
             class="btn btn-ghost btn-xs">‹</a>
          <span class="cal-month">{{ $date->format('F Y') }}</span>
          <a href="{{ route('admin.schedule.index', ['year'=>$date->copy()->addMonth()->format('Y'),'month'=>$date->copy()->addMonth()->format('n')]) }}"
             class="btn btn-ghost btn-xs">›</a>
          <a href="{{ route('admin.schedule.index') }}" class="btn btn-ghost btn-xs" style="font-size:.68rem;">Today</a>
        </div>
        <span class="cal-count">{{ $schedules->count() }} event{{ $schedules->count()!==1?'s':'' }} this month</span>
      </div>

      {{-- Calendar grid --}}
      <div class="cal-grid-wrap">
        <div class="cal-day-headers">
          @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dh)
          <div class="cal-day-hdr">{{ $dh }}</div>
          @endforeach
        </div>

        @php
          $startDay    = (int) $date->copy()->startOfMonth()->format('w');
          $daysInMonth = (int) $date->daysInMonth;
          $today       = now()->format('Y-m-d');
          $colors      = ['#F59E0B','#3B82F6','#10B981','#8B5CF6','#06B6D4','#EF4444','#F97316','#EC4899','#6366F1'];
        @endphp

        <div class="cal-cells">
          @for($i = 0; $i < $startDay; $i++)
            <div class="cal-cell empty" onclick="openModal('addEvent')" style="cursor:pointer;"></div>
          @endfor

          @for($d = 1; $d <= $daysInMonth; $d++)
            @php
              $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
              $dayEvts = $calEvents[$d] ?? [];
              $isToday = $dateStr === $today;
              $isPast  = $dateStr < $today;
              $classes = 'cal-cell';
              if($isToday)         $classes .= ' today';
              elseif($isPast)      $classes .= ' past';
              if(count($dayEvts))  $classes .= ' has-events';
              // If day has events → open day modal; otherwise → open add event modal
              $clickAction = count($dayEvts)
                ? "openModal('day_{$dateStr}')"
                : "openAddEventModal('{$dateStr}')";
            @endphp
            <div class="{{ $classes }}"
                 onclick="{{ $clickAction }}"
                 style="cursor:pointer;"
                 onmouseover="this.style.borderColor='#C6922A'"
                 onmouseout="this.style.borderColor='{{ $isToday ? '#C6922A' : '#F1F5F9' }}'">
              <span class="cal-cell-num">{{ $d }}</span>
              @foreach(array_slice($dayEvts, 0, 2) as $idx => $ev)
                @php
                  $pillColor = $ev->status === 'approved' ? '#10B981' : ($ev->status === 'completed' ? '#94A3B8' : '#3B82F6');
                @endphp
                <span class="cal-event-pill" style="background:{{ $pillColor }};">{{ $ev->event_title }}</span>
              @endforeach
              @if(count($dayEvts) > 2)
                <span class="cal-more">+{{ count($dayEvts)-2 }} more</span>
              @endif
            </div>
          @endfor
        </div>
      </div>

      {{-- Legend --}}
      <div class="cal-legend">
        <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#C6922A;"></span>Today</span>
        <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#10B981;"></span>Approved</span>
        <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#3B82F6;"></span>Reserved</span>
      </div>
    </div>

  </div>{{-- /sched-grid --}}

</div>{{-- /sched-page --}}

{{-- ══ DAY DETAIL MODALS ══ --}}
@foreach($calEvents as $day => $dayEvts)
@php $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day); @endphp
<div id="day_{{ $dateStr }}" class="mback hidden">
  <div class="mbox" style="max-width:460px;">
    <div class="mhead">
      <div>
        <div style="font-size:.9rem;font-weight:800;color:#0f2240;">{{ \Carbon\Carbon::parse($dateStr)->format('l, F d, Y') }}</div>
        <div style="font-size:.72rem;color:#94A3B8;margin-top:.1rem;">{{ count($dayEvts) }} event{{ count($dayEvts)!==1?'s':'' }} scheduled</div>
      </div>
      <button onclick="closeModal('day_{{ $dateStr }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody" style="display:flex;flex-direction:column;gap:.625rem;">
      @foreach($dayEvts as $ev)
      <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.625rem;padding:.875rem 1rem;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.5rem;">
          <div style="font-size:.875rem;font-weight:700;color:#0f2240;">{{ $ev->event_title }}</div>
          <span class="bdg {{ $ev->status==='approved'?'ba':'br' }}">{{ ucfirst($ev->status) }}</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:.2rem;font-size:.78rem;color:#64748B;">
          <div style="display:flex;align-items:center;gap:.4rem;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ date('g:i A', strtotime($ev->start_time)) }} – {{ date('g:i A', strtotime($ev->end_time)) }}
          </div>
          @if($ev->organizer_name)
          <div style="display:flex;align-items:center;gap:.4rem;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
            {{ $ev->organizer_name }}
          </div>
          @endif
          @if($ev->notes)
          <div style="display:flex;align-items:flex-start;gap:.4rem;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
            {{ $ev->notes }}
          </div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    <div class="mfoot">
      <button onclick="closeModal('day_{{ $dateStr }}')" class="btn btn-ghost btn-sm">Close</button>
      <button onclick="closeModal('day_{{ $dateStr }}');openAddEventModal('{{ $dateStr }}')" class="btn btn-navy btn-sm">Add Event</button>
    </div>
  </div>
</div>
@endforeach

{{-- ══ ADD EVENT MODAL ══ --}}
<div id="addEvent" class="mback hidden">
  <div class="mbox" style="max-width:480px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Add Event to Schedule</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">Manually add an event to the gymnasium calendar</div>
      </div>
      <button onclick="closeModal('addEvent')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.schedule.store') }}">
      @csrf
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div>
          <label class="fl">Event Title <span style="color:#EF4444;">*</span></label>
          <input name="title" class="fi" required placeholder="e.g. Municipal Sports Clinic"/>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div>
            <label class="fl">Date <span style="color:#EF4444;">*</span></label>
            <input type="date" name="date" class="fi" required value="{{ now()->format('Y-m-d') }}"/>
          </div>
          <div>
            <label class="fl">Status</label>
            <select name="status" class="fi">
              <option value="approved">Approved</option>
              <option value="reserved">Reserved</option>
            </select>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div>
            <label class="fl">Start Time <span style="color:#EF4444;">*</span></label>
            <input type="time" name="start" class="fi" value="08:00"/>
          </div>
          <div>
            <label class="fl">End Time <span style="color:#EF4444;">*</span></label>
            <input type="time" name="end" class="fi" value="17:00"/>
          </div>
        </div>
        <div>
          <label class="fl">Organizer / Office</label>
          <input name="org" class="fi" placeholder="e.g. Mayor's Office"/>
        </div>
        <div>
          <label class="fl">Notes <span style="color:#94A3B8;font-weight:400;">(optional)</span></label>
          <textarea name="notes" class="fi" rows="2" placeholder="Any additional details…"></textarea>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('addEvent')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Add to Schedule</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleCard(bodyId, chevId) {
  var body = document.getElementById(bodyId);
  var chev = document.getElementById(chevId);
  if (!body) return;
  var isOpen = body.style.display !== 'none';
  body.style.display = isOpen ? 'none' : 'block';
  if (chev) chev.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}

function openAddEventModal(dateStr) {
  var dateInput = document.querySelector('#addEvent input[name="date"]');
  if (dateInput && dateStr) dateInput.value = dateStr;
  openModal('addEvent');
}

function initAdminSchedulePanels() {
  var isMobile = window.innerWidth <= 640;
  var panels = [
    { body: 'conflictBody', chev: 'conflictChev' },
    { body: 'upevBody',     chev: 'upevChev'     },
  ];
  panels.forEach(function(p) {
    var body = document.getElementById(p.body);
    var chev = document.getElementById(p.chev);
    if (!body) return;
    body.style.display = isMobile ? 'none' : 'block';
    if (chev) chev.style.transform = isMobile ? 'rotate(0deg)' : 'rotate(180deg)';
  });

  // Auto-open conflict panel if a check result exists
  @if(session('conflict_result'))
  var cb = document.getElementById('conflictBody');
  var cc = document.getElementById('conflictChev');
  if (cb) { cb.style.display = 'block'; }
  if (cc) { cc.style.transform = 'rotate(180deg)'; }
  @endif
}
initAdminSchedulePanels();
</script>

@endsection
