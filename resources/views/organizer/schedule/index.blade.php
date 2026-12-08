@extends('organizer.layouts.app')
@section('title','Gym Schedule')
@section('content')

@php
    $minDate = now()->addDays(3)->format('Y-m-d');
    $today   = now()->format('Y-m-d');
    $orgDefaults = session('organizer_settings', []);
@endphp

<style>
.osched-page { padding: 1.35rem 1.5rem 2.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .osched-page { padding: 1rem 1rem 8rem; } }

.osched-toolbar {
  position: static;
  padding: .25rem 0 .875rem;
  margin-bottom: .5rem;
  display: flex; align-items: center;
  justify-content: space-between; gap: .75rem;
  flex-wrap: wrap;
}
@media(max-width:860px){
  .osched-toolbar-btn { display: none !important; }
}

.osched-panels {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1rem;
  margin-bottom: 1.25rem;
  align-items: start;
}
@media(max-width:768px){
  .osched-panels { grid-template-columns: 1fr; }
}

.osched-time-row {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .5rem;
  margin-bottom: .75rem;
}
@media(max-width:360px){
  .osched-time-row { grid-template-columns: 1fr; }
}

.conflict-box {
  margin-top: .875rem; padding: .75rem .9rem;
  border-radius: .5rem; font-size: .8rem;
  display: flex; flex-direction: column; gap: .4rem;
}
.conflict-box.ok  { background: #D1FAE5; border: 1px solid #A7F3D0; color: #065F46; }
.conflict-box.bad { background: #FEE2E2; border: 1px solid #FECACA; color: #991B1B; }

.upev-row {
  display: flex; align-items: flex-start; gap: .75rem;
  padding: .75rem 1rem; border-bottom: 1px solid #F1F5F9;
}
.upev-row:last-child { border-bottom: none; }
.upev-date {
  min-width: 40px; text-align: center; flex-shrink: 0;
  background: #F1F5F9; border-radius: .45rem; padding: .3rem .2rem;
}
.upev-day { font-size: .92rem; font-weight: 800; color: #0f2240; line-height: 1; }
.upev-mon { font-size: .55rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-top: .1rem; }
.upev-top { display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem; }
.upev-title { font-size: .8rem; font-weight: 600; color: #1E293B; overflow-wrap: anywhere; }
.upev-meta { font-size: .7rem; color: #64748B; margin-top: .2rem; }

/* Calendar */
.cal-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: .875rem 1.1rem; border-bottom: 1px solid #F1F5F9;
  flex-wrap: wrap; gap: .5rem;
}
.cal-nav { display: flex; align-items: center; gap: .4rem; }
.cal-month { font-size: .95rem; font-weight: 800; color: #0f2240; min-width: 130px; text-align: center; }
.cal-count { font-size: .72rem; color: #94A3B8; }
.cal-grid-wrap { padding: .875rem 1rem; }
.cal-day-headers { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); margin-bottom: .35rem; }
.cal-day-hdr { text-align: center; font-size: .62rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; padding: .3rem 0; }
.cal-cells { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 3px; }
.cal-cell {
  min-height: 74px; border-radius: .4rem;
  border: 1.5px solid #F1F5F9; padding: .3rem .35rem;
  background: #fff; transition: border-color .12s, box-shadow .12s;
  overflow: hidden; min-width: 0;
  touch-action: manipulation; user-select: none;
}
.cal-cell-num, .cal-event-pill, .cal-more { pointer-events: none; }
.cal-cell.today { border-color: #C6922A; background: #FFFBEB; }
.cal-cell.past  { background: #FAFAFA; }
.cal-cell.clickable { cursor: pointer; }
.cal-cell.clickable:hover { border-color: #C6922A; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
.cal-cell.empty { background: #F8FAFC; border-color: #F8FAFC; }
.cal-cell-num { font-size: .72rem; font-weight: 600; color: #374151; display: block; line-height: 1; }
.cal-cell.today .cal-cell-num { color: #C6922A; font-weight: 800; }
.cal-cell.past  .cal-cell-num { color: #CBD5E1; }
.cal-event-pill {
  margin-top: .2rem; font-size: .56rem; font-weight: 700; color: #fff;
  border-radius: .2rem; padding: .1rem .3rem; line-height: 1.3;
  overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block;
}
.cal-more { font-size: .56rem; color: #94A3B8; margin-top: .1rem; display: block; }
.cal-legend {
  display: flex; flex-wrap: wrap; gap: .75rem;
  padding: .75rem 1.1rem; border-top: 1px solid #F1F5F9; background: #F8FAFC;
}
.cal-legend-item { display: flex; align-items: center; gap: .35rem; font-size: .68rem; color: #64748B; }
.cal-legend-dot { width: 9px; height: 9px; border-radius: 2px; display: inline-block; }

@media(max-width:600px){
  .cal-grid-wrap { padding: .625rem .5rem; }
  .cal-cell { min-height: 52px; padding: .22rem; }
  .cal-event-pill { font-size: .5rem; padding: .08rem .2rem; }
  .cal-month { min-width: 110px; font-size: .85rem; }
}

/* Dark mode */
html[data-theme="dark"] .cal-header { background: #252525 !important; border-bottom-color: #2F2F2F !important; }
html[data-theme="dark"] .cal-month,
html[data-theme="dark"] .upev-title,
html[data-theme="dark"] .upev-day { color: #F2F2F2 !important; }
html[data-theme="dark"] .cal-count,
html[data-theme="dark"] .cal-day-hdr,
html[data-theme="dark"] .upev-meta,
html[data-theme="dark"] .cal-legend-item { color: #9E9E9E !important; }
html[data-theme="dark"] .cal-cell { background: #212121 !important; border-color: #2F2F2F !important; }
html[data-theme="dark"] .cal-cell.empty { background: #1A1A1A !important; border-color: #262626 !important; }
html[data-theme="dark"] .cal-cell.past { background: #1D1D1D !important; opacity: .7; }
html[data-theme="dark"] .cal-cell.today { background: rgba(198,146,42,.16) !important; border-color: #C6922A !important; }
html[data-theme="dark"] .cal-cell-num { color: #E4E4E4 !important; }
html[data-theme="dark"] .cal-cell.today .cal-cell-num { color: #FCD34D !important; }
html[data-theme="dark"] .cal-cell.past .cal-cell-num { color: #6B7280 !important; }
html[data-theme="dark"] .cal-legend { background: #1C1C1C !important; border-top-color: #2F2F2F !important; }
html[data-theme="dark"] .upev-row { border-bottom-color: #2E2E2E !important; }
html[data-theme="dark"] .upev-date { background: #2A2A2A !important; }
html[data-theme="dark"] .conflict-box.ok { background: rgba(16,185,129,.14) !important; border-color: rgba(16,185,129,.35) !important; color: #6EE7B7 !important; }
html[data-theme="dark"] .conflict-box.bad { background: rgba(239,68,68,.14) !important; border-color: rgba(239,68,68,.35) !important; color: #FCA5A5 !important; }
</style>

<div class="osched-page">

  {{-- Sticky Toolbar --}}
  <div class="osched-toolbar">
    <div>
      <h1 class="pgtitle" style="font-size:1.1rem;">Gymnasium Schedule</h1>
      <p class="pgsub" style="font-size:.75rem;">Check availability or tap an open date (at least 3 days ahead) to request.</p>
    </div>
    <button onclick="openModal('submitModal')" class="btn btn-gold btn-sm osched-toolbar-btn">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      New Request
    </button>
  </div>

  {{-- Top Panels: Availability Checker + Upcoming Events --}}
  <div class="osched-panels">

    {{-- Live Availability Checker --}}
    <div class="card">
      <div class="ch" style="cursor:pointer;user-select:none;" onclick="toggleSchedCard('orgCheckBody','orgCheckChev')">
        <div class="ct" style="display:flex;align-items:center;gap:.4rem;">
          <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#C6922A" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          Check Slot Availability
        </div>
        <svg id="orgCheckChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="15" height="15" style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
        </svg>
      </div>
      <div id="orgCheckBody" style="border-top:1px solid #F1F5F9;">
        <div style="padding:1rem;">
          <form method="POST" action="{{ route('organizer.schedule.check') }}">
            @csrf
            <div style="margin-bottom:.65rem;">
              <label class="fl">Date</label>
              <input type="date" name="check_date" class="fi" min="{{ $minDate }}" required
                     value="{{ request('check_date', session('org_conflict_result.date', $minDate)) }}"/>
            </div>
            <div class="osched-time-row">
              <div>
                <label class="fl">Start Time</label>
                <input type="time" name="start_time" class="fi" required
                       value="{{ request('start_time', session('org_conflict_result.start_time', $orgDefaults['default_start_time'] ?? '08:00')) }}"/>
              </div>
              <div>
                <label class="fl">End Time</label>
                <input type="time" name="end_time" class="fi" required
                       value="{{ request('end_time', session('org_conflict_result.end_time', $orgDefaults['default_end_time'] ?? '17:00')) }}"/>
              </div>
            </div>
            <button type="submit" class="btn btn-navy btn-sm" style="width:100%;justify-content:center;">
              Check Availability
            </button>
          </form>

          @if(session('org_conflict_result'))
          @php $res = session('org_conflict_result'); @endphp
          <div class="conflict-box {{ $res['available'] ? 'ok' : 'bad' }}">
            <div style="font-weight:700;">{{ $res['message'] }}</div>
            @if(!$res['available'] && !empty($res['conflicts']))
              <div style="font-size:.73rem;">
                @foreach($res['conflicts'] as $cf)
                <div>• {{ $cf->event_title }} ({{ date('g:i A', strtotime($cf->start_time)) }} – {{ date('g:i A', strtotime($cf->end_time)) }})</div>
                @endforeach
              </div>
            @elseif($res['available'] && ($res['date'] ?? '') >= $minDate)
              <div>
                <button type="button" class="btn btn-gold btn-xs"
                        onclick='openSubmitWithPrefill({ event_date: @json($res["date"]), start_time: @json($res["start_time"]), end_time: @json($res["end_time"]) })'>
                  Book This Slot &rarr;
                </button>
              </div>
            @endif
          </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Upcoming Scheduled Events --}}
    <div class="card" style="overflow:hidden;">
      <div class="ch" style="cursor:pointer;user-select:none;" onclick="toggleSchedCard('orgUpevBody','orgUpevChev')">
        <div class="ct">Upcoming Booked Events</div>
        <div style="display:flex;align-items:center;gap:.5rem;">
          <span style="font-size:.72rem;color:#94A3B8;font-weight:500;">{{ $upcoming->count() }} upcoming</span>
          <svg id="orgUpevChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="15" height="15" style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
          </svg>
        </div>
      </div>
      <div id="orgUpevBody" style="border-top:1px solid #F1F5F9;max-height:300px;overflow-y:auto;">
        @forelse($upcoming as $s)
        <div class="upev-row">
          <div class="upev-date">
            <div class="upev-day">{{ \Carbon\Carbon::parse($s->event_date)->format('d') }}</div>
            <div class="upev-mon">{{ \Carbon\Carbon::parse($s->event_date)->format('M') }}</div>
          </div>
          <div style="flex:1;min-width:0;">
            <div class="upev-top">
              <div class="upev-title">{{ $s->event_title }}</div>
              <span class="bdg {{ $s->status==='approved' ? 'ba' : 'br' }}" style="flex-shrink:0;">{{ ucfirst($s->status) }}</span>
            </div>
            <div class="upev-meta">
              @if(!empty($s->end_date) && $s->end_date !== $s->event_date)
                {{ \App\Support\DateRangeHelper::formatDateRange($s->event_date, $s->end_date, 'M d') }}
              @else
                {{ \Carbon\Carbon::parse($s->event_date)->format('D') }}
              @endif
              &middot; {{ date('g:i A', strtotime($s->start_time)) }} – {{ date('g:i A', strtotime($s->end_time)) }}
              @if(!empty($s->organizer_name))
                &middot; {{ $s->organizer_name }}
              @endif
            </div>
          </div>
        </div>
        @empty
        <div style="text-align:center;padding:2rem 1rem;color:#94A3B8;font-size:.8125rem;">
          No upcoming events scheduled.
        </div>
        @endforelse
      </div>
    </div>

  </div>

  {{-- Monthly Calendar --}}
  <div class="card" style="overflow:hidden;">
    <div class="cal-header">
      <div class="cal-nav">
        <a href="{{ route('organizer.schedule.index', ['year'=>$date->copy()->subMonth()->format('Y'),'month'=>$date->copy()->subMonth()->format('n')]) }}"
           class="btn btn-ghost btn-xs" aria-label="Previous month">&lsaquo;</a>
        <span class="cal-month">{{ $date->format('F Y') }}</span>
        <a href="{{ route('organizer.schedule.index', ['year'=>$date->copy()->addMonth()->format('Y'),'month'=>$date->copy()->addMonth()->format('n')]) }}"
           class="btn btn-ghost btn-xs" aria-label="Next month">&rsaquo;</a>
        <a href="{{ route('organizer.schedule.index') }}" class="btn btn-ghost btn-xs" style="font-size:.68rem;">Today</a>
      </div>
      <span class="cal-count">{{ $monthSchedules->count() }} event{{ $monthSchedules->count()!==1?'s':'' }} this month</span>
    </div>

    <div class="cal-grid-wrap">
      <div class="cal-day-headers">
        @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dh)
        <div class="cal-day-hdr">{{ $dh }}</div>
        @endforeach
      </div>

      @php
        $startDay    = (int) $date->copy()->startOfMonth()->format('w');
        $daysInMonth = (int) $date->daysInMonth;
      @endphp

      <div class="cal-cells">
        @for($i = 0; $i < $startDay; $i++)
          <div class="cal-cell empty"></div>
        @endfor

        @for($d = 1; $d <= $daysInMonth; $d++)
          @php
            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $dayEvts = $calEvents[$d] ?? [];
            $isToday = $dateStr === $today;
            $isPast  = $dateStr < $today;
            $canBook = $dateStr >= $minDate;
            $classes = 'cal-cell clickable';
            if ($isToday) $classes .= ' today';
            elseif ($isPast) $classes .= ' past';

            $minLabel = \Carbon\Carbon::parse($minDate)->format('M d, Y');
            $clickAction = count($dayEvts)
              ? "openModal('day_{$dateStr}')"
              : ($canBook
                  ? "openSubmitWithPrefill({ event_date: '{$dateStr}', end_date: '' })"
                  : ($isPast
                      ? "showOrgLiveToast('Cannot request a past date.', 'err')"
                      : "showOrgLiveToast('Requests require 3 days advance notice (earliest: {$minLabel}).', 'err')"));
          @endphp
          <div class="{{ $classes }}" onclick="{{ $clickAction }}">
            <span class="cal-cell-num">{{ $d }}</span>
            @foreach(array_slice($dayEvts, 0, 2) as $ev)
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

    <div class="cal-legend">
      <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#C6922A;"></span>Today</span>
      <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#10B981;"></span>Approved</span>
      <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#3B82F6;"></span>Reserved</span>
      <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#94A3B8;"></span>Completed</span>
    </div>
  </div>

</div>

{{-- Day Detail Modals --}}
@foreach($calEvents as $day => $dayEvts)
@php $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day); @endphp
<div id="day_{{ $dateStr }}" class="mback hidden">
  <div class="mbox" style="max-width:460px;">
    <div class="mhead">
      <div>
        <div style="font-size:.9rem;font-weight:800;color:#0f2240;">{{ \Carbon\Carbon::parse($dateStr)->format('l, F d, Y') }}</div>
        <div style="font-size:.72rem;color:#94A3B8;margin-top:.1rem;">{{ count($dayEvts) }} scheduled event{{ count($dayEvts)!==1?'s':'' }}</div>
      </div>
      <button type="button" onclick="closeModal('day_{{ $dateStr }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody" style="display:flex;flex-direction:column;gap:.625rem;">
      @foreach($dayEvts as $ev)
      <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.625rem;padding:.875rem 1rem;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:.5rem;margin-bottom:.45rem;">
          <div style="font-size:.875rem;font-weight:700;color:#0f2240;overflow-wrap:anywhere;">{{ $ev->event_title }}</div>
          <span class="bdg {{ $ev->status==='approved'?'ba':($ev->status==='completed'?'bc2':'br') }}" style="flex-shrink:0;">{{ ucfirst($ev->status) }}</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:.2rem;font-size:.78rem;color:#64748B;">
          <div>{{ date('g:i A', strtotime($ev->start_time)) }} – {{ date('g:i A', strtotime($ev->end_time)) }}</div>
          @if(!empty($ev->organizer_name))
          <div>{{ $ev->organizer_name }}</div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    <div class="mfoot" style="justify-content:space-between;">
      @php
        $dayHasActive = collect($dayEvts)->contains(fn($e) => in_array($e->status ?? '', ['approved', 'reserved'], true));
      @endphp
      <div>
        @if($dayHasActive)
          <span style="font-size:.72rem;font-weight:700;color:#991B1B;background:#FEE2E2;padding:.3rem .65rem;border-radius:999px;">Date Already Booked</span>
        @endif
      </div>
      <div style="display:flex;gap:.5rem;">
        <button type="button" onclick="closeModal('day_{{ $dateStr }}')" class="btn btn-ghost btn-sm">Close</button>
        @if($dateStr >= $minDate && !$dayHasActive)
        <button type="button" onclick="closeModal('day_{{ $dateStr }}');openSubmitWithPrefill({ event_date: '{{ $dateStr }}' })" class="btn btn-gold btn-sm">
          Request This Date
        </button>
        @endif
      </div>
    </div>
  </div>
</div>
@endforeach

@include('organizer.partials.submit-modal')

<script>
function toggleSchedCard(bodyId, chevId) {
    var body = document.getElementById(bodyId);
    var chev = document.getElementById(chevId);
    if (!body) return;
    var isOpen = body.style.display !== 'none';
    body.style.display = isOpen ? 'none' : 'block';
    if (chev) chev.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}

function initOrgSchedulePanels() {
    var isMobile = window.innerWidth <= 768;
    [
        { body: 'orgCheckBody', chev: 'orgCheckChev' },
        { body: 'orgUpevBody',  chev: 'orgUpevChev'  },
    ].forEach(function(p) {
        var body = document.getElementById(p.body);
        var chev = document.getElementById(p.chev);
        if (!body) return;
        body.style.display = isMobile ? 'none' : 'block';
        if (chev) chev.style.transform = isMobile ? 'rotate(0deg)' : 'rotate(180deg)';
    });

    @if(session('org_conflict_result'))
    var cb = document.getElementById('orgCheckBody');
    var cc = document.getElementById('orgCheckChev');
    if (cb) cb.style.display = 'block';
    if (cc) cc.style.transform = 'rotate(180deg)';
    @endif
}
initOrgSchedulePanels();
</script>

@endsection
