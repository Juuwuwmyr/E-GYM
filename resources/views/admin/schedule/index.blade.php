@extends('admin.layouts.app')
@section('title','Schedule Management')
@section('breadcrumb','Schedule')
@section('content')
<div class="pgbody">

  {{-- Header --}}
  <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
    <div>
      <h1 class="pgtitle">Schedule Management</h1>
      <p class="pgsub">Live gymnasium schedule from the database. Approved requests appear here automatically.</p>
    </div>
    <button onclick="openModal('addEvent')" class="btn btn-navy" style="flex-shrink:0;">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Add Event
    </button>
  </div>

  {{-- Stats strip --}}
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.25rem;">
    @foreach([
      ['Total Scheduled', $stats['total'],     '#6366F1'],
      ['Approved',        $stats['approved'],  '#10B981'],
      ['Reserved',        $stats['reserved'],  '#3B82F6'],
      ['Completed',       $stats['completed'], '#94A3B8'],
    ] as [$label, $val, $color])
    <div class="sc" style="display:flex;align-items:center;gap:.875rem;">
      <div style="width:38px;height:38px;border-radius:.5rem;background:{{ $color }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <div style="width:10px;height:10px;border-radius:50%;background:{{ $color }};"></div>
      </div>
      <div>
        <div style="font-size:1.5rem;font-weight:800;color:#0f2240;line-height:1;">{{ $val }}</div>
        <div style="font-size:.68rem;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-top:.1rem;">{{ $label }}</div>
      </div>
    </div>
    @endforeach
  </div>

  <div style="display:grid;grid-template-columns:1fr 320px;gap:1.25rem;align-items:start;">

    {{-- ── CALENDAR ── --}}
    <div class="card">
      {{-- Month nav --}}
      <div class="ch" style="justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:.75rem;">
          <a href="{{ route('admin.schedule.index', ['year' => $date->copy()->subMonth()->format('Y'), 'month' => $date->copy()->subMonth()->format('n')]) }}"
             class="btn btn-ghost btn-xs">‹</a>
          <span style="font-size:.9rem;font-weight:800;color:#0f2240;">{{ $date->format('F Y') }}</span>
          <a href="{{ route('admin.schedule.index', ['year' => $date->copy()->addMonth()->format('Y'), 'month' => $date->copy()->addMonth()->format('n')]) }}"
             class="btn btn-ghost btn-xs">›</a>
          <a href="{{ route('admin.schedule.index') }}" class="btn btn-ghost btn-xs" style="font-size:.68rem;">Today</a>
        </div>
        <span style="font-size:.73rem;color:#94A3B8;">{{ $schedules->count() }} event{{ $schedules->count() !== 1 ? 's' : '' }} this month</span>
      </div>

      <div style="padding:1rem;">
        {{-- Day headers --}}
        <div style="display:grid;grid-template-columns:repeat(7,1fr);margin-bottom:.5rem;">
          @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
          <div style="text-align:center;font-size:.67rem;font-weight:700;color:#94A3B8;text-transform:uppercase;padding:.4rem 0;">{{ $d }}</div>
          @endforeach
        </div>

        @php
          $startDay    = (int) $date->copy()->startOfMonth()->format('w');
          $daysInMonth = (int) $date->daysInMonth;
          $today       = now()->format('Y-m-d');
          $colors      = ['#F59E0B','#3B82F6','#10B981','#8B5CF6','#06B6D4','#EF4444','#F97316','#EC4899','#6366F1'];
        @endphp

        <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:3px;">
          {{-- Empty leading cells --}}
          @for($i = 0; $i < $startDay; $i++)
          <div style="min-height:70px;background:#F8FAFC;border-radius:.375rem;"></div>
          @endfor

          {{-- Day cells --}}
          @for($d = 1; $d <= $daysInMonth; $d++)
          @php
            $dateStr  = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $dayEvts  = $calEvents[$d] ?? [];
            $isToday  = $dateStr === $today;
            $isPast   = $dateStr < $today;
          @endphp
          <div style="min-height:70px;border-radius:.375rem;border:1.5px solid {{ $isToday ? '#C6922A' : '#F1F5F9' }};padding:.35rem;background:{{ $isToday ? '#FFFBEB' : '#fff' }};cursor:{{ count($dayEvts) ? 'pointer' : 'default' }};transition:border-color .15s,box-shadow .15s;position:relative;"
               {{ count($dayEvts) ? 'onclick="openModal(\'day_'.$dateStr.'\')"' : '' }}
               onmouseover="if({{ count($dayEvts) ? 'true' : 'false' }})this.style.borderColor='#C6922A',this.style.boxShadow='0 2px 8px rgba(0,0,0,.07)'"
               onmouseout="this.style.borderColor='{{ $isToday ? '#C6922A' : '#F1F5F9' }}';this.style.boxShadow='none'">
            <span style="font-size:.72rem;font-weight:{{ $isToday ? '800' : '600' }};color:{{ $isToday ? '#C6922A' : ($isPast ? '#CBD5E1' : '#374151') }};">{{ $d }}</span>
            @foreach(array_slice($dayEvts, 0, 2) as $idx => $ev)
            @php $col = $colors[$idx % count($colors)]; @endphp
            <div style="margin-top:.2rem;font-size:.58rem;font-weight:700;color:#fff;background:{{ $col }};border-radius:.2rem;padding:.12rem .3rem;line-height:1.3;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
              {{ $ev->event_title }}
            </div>
            @endforeach
            @if(count($dayEvts) > 2)
            <div style="font-size:.58rem;color:#94A3B8;margin-top:.15rem;">+{{ count($dayEvts) - 2 }} more</div>
            @endif
          </div>
          @endfor
        </div>
      </div>

      {{-- Legend --}}
      <div style="display:flex;flex-wrap:wrap;gap:.75rem;padding:.75rem 1.25rem;border-top:1px solid #F1F5F9;background:#F8FAFC;">
        <span style="display:flex;align-items:center;gap:.35rem;font-size:.68rem;color:#64748B;">
          <span style="width:9px;height:9px;border-radius:2px;background:#C6922A;display:inline-block;"></span>Today
        </span>
        <span style="display:flex;align-items:center;gap:.35rem;font-size:.68rem;color:#64748B;">
          <span style="width:9px;height:9px;border-radius:2px;background:#10B981;display:inline-block;"></span>Approved
        </span>
        <span style="display:flex;align-items:center;gap:.35rem;font-size:.68rem;color:#64748B;">
          <span style="width:9px;height:9px;border-radius:2px;background:#3B82F6;display:inline-block;"></span>Reserved
        </span>
      </div>
    </div>

    {{-- ── RIGHT PANEL ── --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">

      {{-- Conflict Checker --}}
      <div class="card">
        <div class="ch">
          <div class="ct" style="display:flex;align-items:center;gap:.4rem;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#EF4444" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            Conflict Checker
          </div>
        </div>
        <div style="padding:1rem;">
          <form method="POST" action="{{ route('admin.schedule.check') }}">
            @csrf
            <div style="margin-bottom:.65rem;">
              <label class="fl">Date</label>
              <input type="date" name="check_date" class="fi" value="{{ request('check_date', now()->format('Y-m-d')) }}"/>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;margin-bottom:.75rem;">
              <div>
                <label class="fl">Start</label>
                <input type="time" name="start_time" class="fi" value="{{ request('start_time','09:00') }}"/>
              </div>
              <div>
                <label class="fl">End</label>
                <input type="time" name="end_time" class="fi" value="{{ request('end_time','17:00') }}"/>
              </div>
            </div>
            <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">Check Availability</button>
          </form>

          @if(session('conflict_result'))
          <div style="margin-top:.875rem;padding:.7rem .9rem;border-radius:.5rem;{{ session('conflict_result.available') ? 'background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;' : 'background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;' }}font-size:.8rem;">
            <div style="display:flex;align-items:center;gap:.5rem;font-weight:600;">
              @if(session('conflict_result.available'))
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              @else
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c.866 1.5-.217 3.374-1.948 3.374H4.645c-1.73 0-2.813-1.874-1.948-3.374L10.051 3.378c.866-1.5 3.032-1.5 3.898 0l7.354 12.748zM12 15.75h.007v.008H12v-.008z"/></svg>
              @endif
              {{ session('conflict_result.message') }}
            </div>
            @if(!session('conflict_result.available') && !empty(session('conflict_result.conflicts')))
            <div style="margin-top:.4rem;font-size:.73rem;opacity:.85;">
              @foreach(session('conflict_result.conflicts') as $cf)
              <div>• {{ $cf->event_title }} ({{ date('g:i A', strtotime($cf->start_time)) }} – {{ date('g:i A', strtotime($cf->end_time)) }})</div>
              @endforeach
            </div>
            @endif
          </div>
          @endif
        </div>
      </div>

      {{-- Upcoming events list --}}
      <div class="card">
        <div class="ch">
          <div class="ct">Upcoming Events</div>
          <span style="font-size:.73rem;color:#94A3B8;">Next 30 days</span>
        </div>
        <div>
          @forelse($upcoming as $s)
          <div style="display:flex;align-items:center;justify-content:space-between;padding:.65rem 1.25rem;border-bottom:1px solid #F8FAFC;">
            <div style="display:flex;align-items:center;gap:.7rem;">
              <div style="text-align:center;min-width:30px;background:#F1F5F9;border-radius:.375rem;padding:.25rem .2rem;">
                <div style="font-size:.85rem;font-weight:800;color:#0f2240;line-height:1;">{{ \Carbon\Carbon::parse($s->event_date)->format('d') }}</div>
                <div style="font-size:.55rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">{{ \Carbon\Carbon::parse($s->event_date)->format('M') }}</div>
              </div>
              <div>
                <div style="font-size:.8rem;font-weight:600;color:#1E293B;">{{ $s->event_title }}</div>
                <div style="font-size:.68rem;color:#94A3B8;">{{ date('g:i A', strtotime($s->start_time)) }} – {{ date('g:i A', strtotime($s->end_time)) }}</div>
              </div>
            </div>
            <div style="display:flex;align-items:center;gap:.4rem;">
              <span class="bdg {{ $s->status === 'approved' ? 'ba' : 'br' }}">{{ ucfirst($s->status) }}</span>
              <form method="POST" action="{{ route('admin.schedule.destroy', $s->id) }}"
                    onsubmit="return confirm('Remove this event from schedule?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;padding:.2rem .4rem;" title="Remove">
                  <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </form>
            </div>
          </div>
          @empty
          <div style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8125rem;">No upcoming events in the next 30 days.</div>
          @endforelse
        </div>
      </div>

    </div>
  </div>

  {{-- Day detail modals --}}
  @foreach($calEvents as $day => $dayEvts)
  @php $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day); @endphp
  <div id="day_{{ $dateStr }}" class="mback hidden">
    <div class="mbox" style="max-width:480px;">
      <div class="mhead">
        <div>
          <div style="font-size:.9rem;font-weight:800;color:#0f2240;">
            {{ \Carbon\Carbon::parse($dateStr)->format('l, F d, Y') }}
          </div>
          <div style="font-size:.73rem;color:#94A3B8;">{{ count($dayEvts) }} event{{ count($dayEvts) !== 1 ? 's' : '' }} scheduled</div>
        </div>
        <button onclick="closeModal('day_{{ $dateStr }}')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.25rem;">&times;</button>
      </div>
      <div class="mbody">
        @foreach($dayEvts as $ev)
        <div style="padding:.875rem;background:#F8FAFC;border-radius:.5rem;margin-bottom:.75rem;border:1px solid #E2E8F0;">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.4rem;">
            <div style="font-size:.875rem;font-weight:700;color:#0f2240;">{{ $ev->event_title }}</div>
            <span class="bdg {{ $ev->status === 'approved' ? 'ba' : 'br' }}">{{ ucfirst($ev->status) }}</span>
          </div>
          <div style="font-size:.78rem;color:#64748B;">
            <div>🕐 {{ date('g:i A', strtotime($ev->start_time)) }} – {{ date('g:i A', strtotime($ev->end_time)) }}</div>
            @if($ev->organizer_name)
            <div style="margin-top:.2rem;">🏢 {{ $ev->organizer_name }}</div>
            @endif
            @if($ev->notes)
            <div style="margin-top:.2rem;">📝 {{ $ev->notes }}</div>
            @endif
          </div>
        </div>
        @endforeach
      </div>
      <div class="mfoot">
        <a href="{{ route('admin.requests.index') }}" class="btn btn-ghost btn-sm">View Requests</a>
        <button onclick="closeModal('day_{{ $dateStr }}')" class="btn btn-navy btn-sm">Close</button>
      </div>
    </div>
  </div>
  @endforeach

  {{-- Add Event Modal --}}
  <div id="addEvent" class="mback hidden">
    <div class="mbox" style="max-width:500px;">
      <div class="mhead">
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Add Event to Schedule</div>
        <button onclick="closeModal('addEvent')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.25rem;">&times;</button>
      </div>
      <form method="POST" action="{{ route('admin.schedule.store') }}">
        @csrf
        <div class="mbody">
          <div style="display:grid;gap:.875rem;">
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
              <label class="fl">Notes</label>
              <textarea name="notes" class="fi" rows="2" placeholder="Optional notes…"></textarea>
            </div>
          </div>
        </div>
        <div class="mfoot">
          <button type="button" onclick="closeModal('addEvent')" class="btn btn-ghost btn-sm">Cancel</button>
          <button type="submit" class="btn btn-navy btn-sm">Add to Schedule</button>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection
