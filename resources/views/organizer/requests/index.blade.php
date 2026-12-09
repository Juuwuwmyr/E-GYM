@extends('organizer.layouts.app')
@section('title','My Requests')
@section('content')

<style>
.req-page { padding: 1.35rem 1.5rem 2.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .req-page { padding: 1rem 1rem 8rem; } }

/* Header toolbar (natural scroll flow — avoids covering buttons while scrolling) */
.req-toolbar {
  position: static;
  padding: .25rem 0 .75rem;
  margin-bottom: .5rem;
  display: flex; align-items: center;
  justify-content: space-between; gap: .75rem;
  flex-wrap: wrap;
}
@media(max-width:860px){
  .req-toolbar-btn { display: none !important; }
}

/* Search & Status dropdown row */
.req-filter-bar {
  display: flex; align-items: center; gap: .625rem;
  margin-bottom: 1rem;
}
.req-search {
  display: flex; align-items: center; gap: .5rem;
  background: #fff; border: 1px solid rgba(15,34,64,.09); border-radius: .75rem;
  padding: .52rem .85rem; flex: 1; min-width: 0;
  box-shadow: 0 1px 3px rgba(15,34,64,.04);
}
.req-search input {
  border: none; outline: none; background: transparent;
  font-size: .8125rem; color: #1E293B; width: 100%; min-width: 0; font-family: 'Inter', sans-serif;
}
.req-status-select {
  flex-shrink: 0;
  background: #fff; border: 1px solid rgba(15,34,64,.09); border-radius: .75rem;
  padding: .52rem .75rem; font-size: .8rem; font-weight: 600; color: #0f2240;
  outline: none; cursor: pointer; font-family: 'Inter', sans-serif;
  box-shadow: 0 1px 3px rgba(15,34,64,.04);
  max-width: 170px;
}
.req-status-select:focus { border-color: #0f2240; box-shadow: 0 0 0 3px rgba(15,34,64,.08); }
@media(max-width:420px){
  .req-status-select { max-width: 132px; font-size: .75rem; padding: .52rem .5rem; }
}

/* Mobile request cards */
.mob-req-cards { display: none; flex-direction: column; gap: .75rem; }
@media(max-width:768px){
  .desk-req-tbl { display: none; }
  .mob-req-cards { display: flex; }
}
.req-card {
  background: #fff; border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem; overflow: hidden;
  box-shadow: 0 1px 3px rgba(15,34,64,.04), 0 6px 16px rgba(15,34,64,.025);
  padding: .875rem 1rem; cursor: pointer;
  transition: box-shadow .15s, border-color .15s;
}
.req-card:hover { border-color: #C6922A !important; box-shadow: 0 4px 16px rgba(0,0,0,.08) !important; }
.req-card:focus-visible { outline: 2px solid #C6922A; outline-offset: 2px; }
.req-card-name { font-size: .9rem; font-weight: 700; color: #0f2240; line-height: 1.3; margin-bottom: .15rem; overflow-wrap: anywhere; }
.req-card-purp { font-size: .73rem; color: #94A3B8; overflow-wrap: anywhere; }

/* View modal grid & timeline */
.req-detail-grid {
  display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .875rem 1.25rem;
}
.req-detail-grid > div { min-width: 0; overflow-wrap: anywhere; }
@media(max-width:520px){
  .req-detail-grid { grid-template-columns: 1fr; gap: .75rem; }
}
.req-timeline {
  display: flex; align-items: center; gap: .35rem;
  margin-bottom: 1rem; padding: .65rem .875rem;
  background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: .5rem;
  overflow-x: auto;
}
.rtl-step { display: flex; align-items: center; gap: .35rem; font-size: .72rem; font-weight: 600; color: #94A3B8; white-space: nowrap; }
.rtl-step.done { color: #065F46; }
.rtl-step.fail { color: #991B1B; }
.rtl-dot { width: 8px; height: 8px; border-radius: 50%; background: #CBD5E1; flex-shrink: 0; }
.rtl-step.done .rtl-dot { background: #10B981; }
.rtl-step.fail .rtl-dot { background: #EF4444; }
.rtl-line { flex: 1; min-width: 14px; height: 2px; background: #E2E8F0; }
.rtl-line.done { background: #10B981; }

/* Detail modal action bar — tidy 2-column grid on phones */
@media(max-width:540px){
  .req-actions-mfoot{display:grid!important;grid-template-columns:1fr 1fr;gap:.5rem;}
  .req-actions-mfoot > .btn,
  .req-actions-mfoot > form,
  .req-actions-mfoot > form .btn{width:100%;}
}

/* Print slip */
@media print {
  body * { visibility: hidden !important; }
  #printSlipArea, #printSlipArea * { visibility: visible !important; }
  #printSlipArea { position: fixed; inset: 0; padding: 2rem; background: #fff; }
}
</style>

<div class="req-page">

  {{-- Sticky toolbar --}}
  <div class="req-toolbar">
    <div>
      <h1 class="pgtitle" style="font-size:1.1rem;">My Event Requests</h1>
      <p class="pgsub" style="font-size:.75rem;">Search, track approvals, clone past requests, or print approved passes.</p>
    </div>
    @if($requestsOpen ?? true)
    <button onclick="openModal('submitModal')" class="btn btn-gold btn-sm req-toolbar-btn">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      New Request
    </button>
    @endif
  </div>

  @if(!($requestsOpen ?? true))
  <div style="display:flex;align-items:flex-start;gap:.6rem;background:#FEF3C7;border:1px solid #FDE68A;border-radius:.75rem;padding:.85rem 1rem;margin-bottom:1rem;font-size:.8rem;color:#92400E;">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
    <div><strong>Online submissions are temporarily disabled.</strong> MGSO is currently not accepting new event requests through the portal. Please contact the office for assistance.</div>
  </div>
  @endif

  {{-- Search + Status Dropdown (side-by-side) --}}
  <form method="GET" action="{{ route('organizer.requests.index') }}" class="req-filter-bar">
    <div class="req-search">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
      <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search ref #, event, or purpose…"/>
      @if(!empty($search))
        <a href="{{ route('organizer.requests.index', request('status') ? ['status' => request('status')] : []) }}"
           style="font-size:.85rem;color:#94A3B8;text-decoration:none;font-weight:700;padding:0 .15rem;" title="Clear">&times;</a>
      @endif
    </div>

    <select name="status" class="req-status-select" onchange="this.form.submit()" aria-label="Filter by status">
      <option value="" {{ !request('status') ? 'selected' : '' }}>All ({{ $counts['all'] }})</option>
      <option value="pending" {{ request('status')==='pending' ? 'selected' : '' }}>Pending ({{ $counts['pending'] }})</option>
      <option value="review" {{ request('status')==='review' ? 'selected' : '' }}>For Review ({{ $counts['review'] }})</option>
      <option value="approved" {{ request('status')==='approved' ? 'selected' : '' }}>Approved ({{ $counts['approved'] }})</option>
      <option value="rejected" {{ request('status')==='rejected' ? 'selected' : '' }}>Rejected ({{ $counts['rejected'] }})</option>
      <option value="cancelled" {{ request('status')==='cancelled' ? 'selected' : '' }}>Cancelled ({{ $counts['cancelled'] }})</option>
      <option value="rescheduled" {{ request('status')==='rescheduled' ? 'selected' : '' }}>Rescheduled ({{ $counts['rescheduled'] }})</option>
      <option value="archived" {{ request('status')==='archived' ? 'selected' : '' }}>Archived ({{ $counts['archived'] ?? 0 }})</option>
    </select>
  </form>

  {{-- Desktop table --}}
  <div class="card desk-req-tbl" style="overflow:hidden;">
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th>Ref #</th><th>Event / Purpose</th><th>Date</th><th>Time</th>
          <th>Attendees</th><th>Status</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @forelse($requests as $r)
        @php
          $clonePayload = [
            'event_name'         => $r['event_name'],
            'event_purpose'      => $r['event_purpose'],
            'expected_attendees' => $r['expected_attendees'],
            'start_time'         => substr($r['start_time'], 0, 5),
            'end_time'           => substr($r['end_time'], 0, 5),
            'event_description'  => $r['event_description'],
          ];
        @endphp
        <tr>
          <td data-label="Ref #"><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['reference_number'] }}</span></td>
          <td data-label="Event">
            <div style="font-weight:600;font-size:.8rem;color:#1E293B;max-width:220px;">{{ $r['event_name'] }}</div>
            <div style="font-size:.7rem;color:#94A3B8;">{{ $r['event_purpose'] ?? '—' }}</div>
          </td>
          <td data-label="Date" style="font-size:.8rem;white-space:nowrap;">{{ \App\Support\DateRangeHelper::formatDateRange($r['event_date'], $r['end_date'] ?? null) }}</td>
          <td data-label="Time" style="font-size:.78rem;color:#64748B;white-space:nowrap;">{{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}</td>
          <td data-label="Attendees" style="font-size:.8rem;text-align:center;">{{ $r['expected_attendees'] ?? '—' }}</td>
          <td data-label="Status">
            @if($r['status']==='pending')    <span class="bdg bp">Pending</span>
            @elseif($r['status']==='review') <span class="bdg br">For Review</span>
            @elseif($r['status']==='approved')<span class="bdg ba">Approved</span>
            @elseif($r['status']==='rejected')<span class="bdg brej">Rejected</span>
            @else <span class="bdg bc2">{{ ucfirst($r['status']) }}</span>
            @endif
          </td>
          <td data-label="Actions">
            <div style="display:flex;gap:.3rem;flex-wrap:wrap;">
              <button onclick="openModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-xs">View</button>
              @if(in_array($r['status'],['pending','review','approved']))
                <button type="button" onclick='openOrgEditModal(@json($r))' class="btn btn-ghost btn-xs">Edit</button>
              @endif
              @if($r['status']==='approved')
                <button type="button" onclick='openPrintSlip(@json($r))' class="btn btn-navy btn-xs">Pass</button>
              @else
                <button type="button" onclick='openSubmitWithPrefill(@json($clonePayload))' class="btn btn-ghost btn-xs" title="Copy into a new request">Clone</button>
              @endif
              @if(in_array($r['status'],['pending','review','approved']))
                @if(!empty($r['rescheduled_to']))
                  <span class="btn btn-xs" style="background:#FEF3C7;color:#92400E;cursor:default;">Move Pending</span>
                @else
                  <button type="button" onclick='openRescheduleModal(@json($r))' class="btn btn-gold btn-xs">Move</button>
                @endif
                <button type="button" onclick='openCancelModal(@json($r))' class="btn btn-red btn-xs">Cancel</button>
              @endif
              @php
                $canOrgArchive = in_array($r['status'], ['rejected','cancelled','rescheduled','completed'], true)
                  || ($r['status'] === 'approved' && isset($r['event_date']) && $r['event_date'] < now()->toDateString());
              @endphp
              @if(!empty($r['archived_by_organizer_at']))
                <form method="POST" action="{{ route('organizer.requests.restore', $r['id']) }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;">Restore</button>
                </form>
              @elseif($canOrgArchive)
                <form method="POST" action="{{ route('organizer.requests.archive', $r['id']) }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-xs" style="background:#F1F5F9;color:#475569;">Archive</button>
                </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">
          No requests found. @if($requestsOpen ?? true)<button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;">Submit a request &rarr;</button>@endif
        </td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Mobile cards --}}
  <div class="mob-req-cards">
    @forelse($requests as $r)
    @php
      $orgStatusStyles = [
        'pending'     => ['bg'=>'#FEF3C7','color'=>'#92400E','dot'=>'#F59E0B','label'=>'Pending'],
        'review'      => ['bg'=>'#EDE9FE','color'=>'#5B21B6','dot'=>'#8B5CF6','label'=>'For Review'],
        'approved'    => ['bg'=>'#D1FAE5','color'=>'#065F46','dot'=>'#10B981','label'=>'Approved'],
        'rejected'    => ['bg'=>'#FEE2E2','color'=>'#991B1B','dot'=>'#EF4444','label'=>'Rejected'],
        'cancelled'   => ['bg'=>'#F3F4F6','color'=>'#374151','dot'=>'#9CA3AF','label'=>'Cancelled'],
        'rescheduled' => ['bg'=>'#E0E7FF','color'=>'#3730A3','dot'=>'#6366F1','label'=>'Rescheduled'],
        'completed'   => ['bg'=>'#DBEAFE','color'=>'#1E40AF','dot'=>'#3B82F6','label'=>'Completed'],
        'archived'    => ['bg'=>'#F3F4F6','color'=>'#374151','dot'=>'#9CA3AF','label'=>'Archived'],
      ];
      $orgSt = $orgStatusStyles[$r['status']] ?? ['bg'=>'#F3F4F6','color'=>'#374151','dot'=>'#9CA3AF','label'=>ucfirst($r['status'])];
    @endphp
    <div class="req-card" role="button" tabindex="0" onclick="openModal('view_{{ $r['id'] }}')"
         onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openModal('view_{{ $r['id'] }}');}">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.55rem;">
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-family:monospace;font-size:.7rem;font-weight:700;color:#6366F1;background:#EEF2FF;padding:.22rem .5rem;border-radius:.375rem;">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink:0;"><path fill-rule="evenodd" d="M5.25 2.25a3 3 0 00-3 3v4.318a3 3 0 00.879 2.121l9.58 9.581c.92.92 2.39 1.186 3.548.428a18.849 18.849 0 005.441-5.44c.758-1.16.492-2.629-.428-3.548l-9.58-9.581a3 3 0 00-2.122-.879H5.25zM6.375 7.5a1.125 1.125 0 100-2.25 1.125 1.125 0 000 2.25z" clip-rule="evenodd"/></svg>
          {{ $r['reference_number'] }}
        </span>
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.68rem;font-weight:700;padding:.22rem .65rem;border-radius:999px;background:{{ $orgSt['bg'] }};color:{{ $orgSt['color'] }};flex-shrink:0;">
          <span style="width:5px;height:5px;border-radius:50%;background:{{ $orgSt['dot'] }};flex-shrink:0;"></span>
          {{ $orgSt['label'] }}
        </span>
      </div>
      <div class="req-card-name" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $r['event_name'] }}</div>
      <div class="req-card-purp" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $r['event_purpose'] ?? '—' }}</div>

      <div style="display:flex;align-items:center;flex-wrap:wrap;gap:.35rem .9rem;margin-top:.6rem;padding-top:.55rem;border-top:1px dashed #F1F5F9;">
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;color:#64748B;white-space:nowrap;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="#94A3B8" style="flex-shrink:0;"><path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 017.5 3v1.5h9V3A.75.75 0 0118 3v1.5h.75a3 3 0 013 3v11.25a3 3 0 01-3 3H5.25a3 3 0 01-3-3V7.5a3 3 0 013-3H6V3a.75.75 0 01.75-.75zm13.5 9a1.5 1.5 0 00-1.5-1.5H5.25a1.5 1.5 0 00-1.5 1.5v7.5a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-7.5z" clip-rule="evenodd"/></svg>
          {{ \App\Support\DateRangeHelper::formatDateRange($r['event_date'], $r['end_date'] ?? null) }}
        </span>
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;color:#64748B;white-space:nowrap;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="#94A3B8" style="flex-shrink:0;"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd"/></svg>
          {{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}
        </span>
        @if(!empty($r['expected_attendees']))
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;color:#64748B;white-space:nowrap;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="#94A3B8" style="flex-shrink:0;"><path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 117.5 0 3.75 3.75 0 01-7.5 0zM15.75 9.75a3 3 0 116 0 3 3 0 01-6 0zM2.25 9.75a3 3 0 116 0 3 3 0 01-6 0zM6.31 15.117A6.745 6.745 0 0112 12a6.745 6.745 0 016.709 7.498.75.75 0 01-.372.568A12.696 12.696 0 0112 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 01-.372-.568 6.787 6.787 0 011.019-4.38z" clip-rule="evenodd"/></svg>
          {{ $r['expected_attendees'] }} attendees
        </span>
        @endif
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;background:#fff;border:1px solid #E2E8F0;border-radius:.75rem;">
      No requests found.
      @if($requestsOpen ?? true)
      <button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;display:block;margin:.5rem auto 0;">Submit a request &rarr;</button>
      @endif
    </div>
    @endforelse
  </div>

  @include('partials.pagination', ['paginator' => $requests])

</div>

{{-- View modals --}}
@foreach($requests as $r)
@php
  $clonePayload = [
    'event_name'         => $r['event_name'],
    'event_purpose'      => $r['event_purpose'],
    'expected_attendees' => $r['expected_attendees'],
    'start_time'         => substr($r['start_time'], 0, 5),
    'end_time'           => substr($r['end_time'], 0, 5),
    'event_description'  => $r['event_description'],
  ];
  $isApproved    = $r['status'] === 'approved';
  $isRejected    = $r['status'] === 'rejected';
  $isCancelled   = $r['status'] === 'cancelled';
  $isRescheduled = $r['status'] === 'rescheduled';
  $inReview      = in_array($r['status'], ['review', 'approved', 'rejected']);
@endphp
<div id="view_{{ $r['id'] }}" class="mback hidden">
  <div class="mbox">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">{{ $r['event_name'] }}</div>
        <div style="display:flex;align-items:center;gap:.45rem;margin-top:.15rem;">
          <span style="font-size:.73rem;color:#6366F1;font-family:monospace;font-weight:700;">{{ $r['reference_number'] }}</span>
          <button type="button" onclick="copyRef('{{ $r['reference_number'] }}', this)"
                  style="background:#F1F5F9;border:none;border-radius:.25rem;padding:.1rem .4rem;font-size:.65rem;font-weight:600;color:#475569;cursor:pointer;">
            Copy
          </button>
        </div>
      </div>
      <button onclick="closeModal('view_{{ $r['id'] }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody">
      {{-- Status Timeline --}}
      <div class="req-timeline">
        <div class="rtl-step done"><span class="rtl-dot"></span>Submitted</div>
        <div class="rtl-line {{ $inReview ? 'done' : '' }}"></div>
        <div class="rtl-step {{ $inReview ? 'done' : '' }}"><span class="rtl-dot"></span>MGSO Review</div>
        <div class="rtl-line {{ $isApproved ? 'done' : '' }}"></div>
        <div class="rtl-step {{ $isApproved ? 'done' : (($isRejected || $isCancelled) ? 'fail' : ($isRescheduled ? 'done' : '')) }}">
          <span class="rtl-dot"></span>
          {{ $isApproved ? 'Approved' : ($isRejected ? 'Rejected' : ($isCancelled ? 'Cancelled' : ($isRescheduled ? 'Rescheduled' : 'Decision'))) }}
        </div>
      </div>

      <div class="req-detail-grid">
        @foreach([
          ['Reference #',$r['reference_number']],
          ['Event Name',$r['event_name']],
          ['Purpose',$r['event_purpose']??'—'],
          ['Date',\App\Support\DateRangeHelper::formatDateRange($r['event_date'], $r['end_date'] ?? null, 'F d, Y')],
          ['Time',date('g:i A',strtotime($r['start_time'])).' – '.date('g:i A',strtotime($r['end_time']))],
          ['Attendees',$r['expected_attendees']??'—'],
          ['Submitted',\Carbon\Carbon::parse($r['created_at'])->format('M d, Y')],
        ] as [$lbl,$val])
        <div>
          <div style="font-size:.65rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.2rem;">{{ $lbl }}</div>
          <div style="font-size:.875rem;font-weight:600;color:#1E293B;">{{ $val ?: '—' }}</div>
        </div>
        @endforeach
        @if(!empty($r['event_description']))
        <div style="grid-column:1/-1;padding:.75rem;background:#F8FAFC;border-radius:.5rem;">
          <div style="font-size:.65rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">Description</div>
          <div style="font-size:.875rem;color:#374151;line-height:1.65;">{{ $r['event_description'] }}</div>
        </div>
        @endif
        @if(!empty($r['admin_remarks']))
        <div style="grid-column:1/-1;padding:.75rem;background:#F0FDF4;border-radius:.5rem;border:1px solid #A7F3D0;">
          <div style="font-size:.65rem;font-weight:700;color:#065F46;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">MGSO Remarks</div>
          <div style="font-size:.875rem;color:#065F46;">{{ $r['admin_remarks'] }}</div>
        </div>
        @endif
        @if(!empty($r['rejection_reason']))
        <div style="grid-column:1/-1;padding:.75rem;background:#FEF2F2;border-radius:.5rem;border:1px solid #FECACA;">
          <div style="font-size:.65rem;font-weight:700;color:#DC2626;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">Rejection Reason</div>
          <div style="font-size:.875rem;color:#991B1B;">{{ $r['rejection_reason'] }}</div>
        </div>
        @endif
        @if(!empty($r['cancellation_reason']))
        <div style="grid-column:1/-1;padding:.75rem;background:#FEF2F2;border-radius:.5rem;border:1px solid #FECACA;">
          <div style="font-size:.65rem;font-weight:700;color:#DC2626;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">Cancellation Reason</div>
          <div style="font-size:.875rem;color:#991B1B;">{{ $r['cancellation_reason'] }}</div>
        </div>
        @endif
        @if(!empty($r['reschedule_reason']) || !empty($r['rescheduled_date']))
        <div style="grid-column:1/-1;padding:.75rem;background:#FFFBEB;border-radius:.5rem;border:1px solid #FDE68A;">
          <div style="font-size:.65rem;font-weight:700;color:#92400E;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">Reschedule Details</div>
          @if(!empty($r['rescheduled_date']))
            <div style="font-size:.8125rem;font-weight:700;color:#92400E;margin-bottom:.25rem;">
              {{ ($r['status'] !== 'rescheduled' && !empty($r['rescheduled_to'])) ? 'Pending move to' : 'Moved to' }}
              {{ \Carbon\Carbon::parse($r['rescheduled_date'])->format('F d, Y') }}
              ({{ date('g:i A', strtotime($r['rescheduled_start_time'])) }} – {{ date('g:i A', strtotime($r['rescheduled_end_time'])) }})
              @if($r['status'] !== 'rescheduled' && !empty($r['rescheduled_to']))
                <span style="display:block;font-weight:500;font-size:.74rem;margin-top:.15rem;">Your original schedule remains active while MGSO reviews this move request.</span>
              @endif
            </div>
          @endif
          @if(!empty($r['reschedule_reason']))
            <div style="font-size:.875rem;color:#78350F;">{{ $r['reschedule_reason'] }}</div>
          @endif
        </div>
        @endif
      </div>
    </div>
    <div class="mfoot req-actions-mfoot">
      @if($r['status']==='approved')
        <button type="button" onclick='closeModal("view_{{ $r["id"] }}");openPrintSlip(@json($r))' class="btn btn-navy btn-sm">Print Pass</button>
      @else
        <button type="button" onclick='closeModal("view_{{ $r["id"] }}");openSubmitWithPrefill(@json($clonePayload))' class="btn btn-gold btn-sm">Request Again</button>
      @endif
      @if(in_array($r['status'],['pending','review','approved']))
        <button type="button" onclick='closeModal("view_{{ $r["id"] }}");openOrgEditModal(@json($r))' class="btn btn-ghost btn-sm">Edit Event</button>
        @if(!empty($r['rescheduled_to']))
          <span class="btn btn-sm" style="background:#FEF3C7;color:#92400E;cursor:default;">Move Pending</span>
        @else
          <button type="button" onclick='closeModal("view_{{ $r["id"] }}");openRescheduleModal(@json($r))' class="btn btn-gold btn-sm">Move Schedule</button>
        @endif
        <button type="button" onclick='closeModal("view_{{ $r["id"] }}");openCancelModal(@json($r))' class="btn btn-red btn-sm">Cancel Request</button>
      @endif
      @php
        $canOrgArchive = in_array($r['status'], ['rejected','cancelled','rescheduled','completed'], true)
          || ($r['status'] === 'approved' && isset($r['event_date']) && $r['event_date'] < now()->toDateString());
      @endphp
      @if(!empty($r['archived_by_organizer_at']))
        <form method="POST" action="{{ route('organizer.requests.restore', $r['id']) }}" style="display:inline;">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-sm" style="background:#1D4ED8;color:#fff;">Restore</button>
        </form>
      @elseif($canOrgArchive)
        <form method="POST" action="{{ route('organizer.requests.archive', $r['id']) }}" style="display:inline;">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-sm" style="background:#475569;color:#fff;">Archive</button>
        </form>
      @endif
      <button onclick="closeModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Close</button>
    </div>
  </div>
</div>
@endforeach

{{-- Printable Approved Event Pass Modal --}}
<div id="printSlipModal" class="mback hidden">
  <div class="mbox" style="max-width:480px;">
    <div class="mhead">
      <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Approved Gymnasium Pass</div>
      <button type="button" onclick="closeModal('printSlipModal')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody" id="printSlipArea">
      <div style="border:2px solid #0f2240;border-radius:.75rem;padding:1.25rem;">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;border-bottom:1px solid #E2E8F0;padding-bottom:.875rem;margin-bottom:1rem;">
          <div>
            <div style="font-size:.95rem;font-weight:800;color:#0f2240;">MGSO-GymSched</div>
            <div style="font-size:.68rem;color:#64748B;">Mena G. Valencia Gymnasium Confirmation</div>
          </div>
          <span class="bdg ba">APPROVED</span>
        </div>
        <div style="margin-bottom:.75rem;">
          <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">Reference Number</div>
          <div id="slipRef" style="font-family:monospace;font-size:.95rem;font-weight:800;color:#6366F1;"></div>
        </div>
        <div style="margin-bottom:.75rem;">
          <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">Event Name</div>
          <div id="slipEvent" style="font-size:1rem;font-weight:800;color:#0f2240;"></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:.75rem;">
          <div>
            <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">Organizer</div>
            <div style="font-size:.82rem;font-weight:600;color:#1E293B;">{{ session('organizer_name') }}</div>
          </div>
          <div>
            <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">Purpose</div>
            <div id="slipPurpose" style="font-size:.82rem;font-weight:600;color:#1E293B;"></div>
          </div>
          <div>
            <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">Date</div>
            <div id="slipDate" style="font-size:.82rem;font-weight:600;color:#1E293B;"></div>
          </div>
          <div>
            <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">Time Slot</div>
            <div id="slipTime" style="font-size:.82rem;font-weight:600;color:#1E293B;"></div>
          </div>
        </div>
        <div id="slipRemarksWrap" style="display:none;padding:.65rem;background:#F0FDF4;border:1px solid #A7F3D0;border-radius:.45rem;font-size:.78rem;color:#065F46;">
          <strong>MGSO Remarks:</strong> <span id="slipRemarks"></span>
        </div>
      </div>
    </div>
    <div class="mfoot">
      <button type="button" onclick="closeModal('printSlipModal')" class="btn btn-ghost btn-sm">Close</button>
      <button type="button" onclick="window.print()" class="btn btn-navy btn-sm">Print / Save PDF</button>
    </div>
  </div>
</div>

{{-- Cancel Request Modal (with required reason) --}}
<div id="cancelModal" class="mback hidden">
  <div class="mbox" style="max-width:460px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#991B1B;">Cancel Event Schedule</div>
        <div id="cancelSub" style="font-size:.73rem;color:#64748B;margin-top:.1rem;"></div>
      </div>
      <button type="button" onclick="closeModal('cancelModal')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form id="cancelForm" method="POST" action="">
      @csrf @method('PATCH')
      <div class="mbody">
        <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:.625rem;padding:.75rem .9rem;font-size:.78rem;color:#991B1B;margin-bottom:1rem;">
          Cancelling will release the gymnasium time slot if this request was already approved.
        </div>
        <div>
          <label class="fl">Reason for Cancellation <span style="color:#EF4444;">*</span></label>
          <textarea name="cancellation_reason" id="cancelReasonInput" class="fi" rows="4" required minlength="5"
                    placeholder="Please explain why you are cancelling this schedule…"></textarea>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('cancelModal')" class="btn btn-ghost btn-sm">Back</button>
        <button type="submit" class="btn btn-red btn-sm">Confirm Cancellation</button>
      </div>
    </form>
  </div>
</div>

{{-- Move / Reschedule Modal (with new date/time + required reason) --}}
<div id="rescheduleModal" class="mback hidden">
  <div class="mbox" style="max-width:500px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Move Event Schedule</div>
        <div id="reschedSub" style="font-size:.73rem;color:#64748B;margin-top:.1rem;"></div>
      </div>
      <button type="button" onclick="closeModal('rescheduleModal')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form id="rescheduleForm" method="POST" action="">
      @csrf @method('PATCH')
      <div class="mbody">
        <div style="margin-bottom:.875rem;">
          <label class="fl">New Event Date <span style="color:#EF4444;">*</span></label>
          <input type="date" name="rescheduled_date" id="reschedDateInput" class="fi" required min="{{ now()->format('Y-m-d') }}"
                 onchange="checkReschedConflict(this.value)"/>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:.875rem;">
          <div>
            <label class="fl">New Start Time <span style="color:#EF4444;">*</span></label>
            <input type="time" name="rescheduled_start_time" id="reschedStartInput" class="fi" required/>
          </div>
          <div>
            <label class="fl">New End Time <span style="color:#EF4444;">*</span></label>
            <input type="time" name="rescheduled_end_time" id="reschedEndInput" class="fi" required/>
          </div>
        </div>
        <div id="reschedConflictBox" style="display:none;margin-bottom:.875rem;padding:.65rem .85rem;border-radius:.5rem;font-size:.76rem;"></div>
        <div style="margin-bottom:.875rem;">
          <label class="fl">Reason for Moving Schedule <span style="color:#EF4444;">*</span></label>
          <textarea name="reschedule_reason" id="reschedReasonInput" class="fi" rows="3" required minlength="5"
                    placeholder="Please describe why you need to move this event schedule…"></textarea>
        </div>
        <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:.5rem;padding:.6rem .85rem;font-size:.74rem;color:#92400E;">
          Moving an event creates a replacement request for the new schedule and submits it for MGSO review. Your original schedule stays active unless the move is approved.
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('rescheduleModal')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" id="reschedSubmitBtn" class="btn btn-gold btn-sm">Move Schedule</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Event Details Modal (updates request & synced calendar title) --}}
<div id="editOrgReqModal" class="mback hidden">
  <div class="mbox" style="max-width:500px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Edit Event Details</div>
        <div id="orgEditSub" style="font-size:.73rem;color:#64748B;margin-top:.1rem;"></div>
      </div>
      <button type="button" onclick="closeModal('editOrgReqModal')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form id="orgEditForm" method="POST" action="">
      @csrf @method('PATCH')
      <div class="mbody">
        <div style="margin-bottom:.875rem;">
          <label class="fl">Event / Activity Name <span style="color:#EF4444;">*</span></label>
          <input name="event_name" id="orgEditName" class="fi" required maxlength="255"/>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:.875rem;">
          <div>
            <label class="fl">Purpose / Type <span style="color:#EF4444;">*</span></label>
            <select name="event_purpose" id="orgEditPurpose" class="fi" required>
              <option>Sports Event</option>
              <option>Civic/Community Event</option>
              <option>Government Training</option>
              <option>Academic Event</option>
              <option>Cultural Program</option>
              <option>Health Program</option>
              <option>Other</option>
            </select>
          </div>
          <div>
            <label class="fl">Expected Attendees</label>
            <input type="number" name="expected_attendees" id="orgEditAttendees" min="1" max="50000" class="fi"/>
          </div>
        </div>
        <div style="margin-bottom:.875rem;">
          <label class="fl">Description / Notes</label>
          <textarea name="event_description" id="orgEditDesc" class="fi" rows="3" maxlength="2000"></textarea>
        </div>
        <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:.5rem;padding:.6rem .85rem;font-size:.74rem;color:#1E40AF;">
          Editing the event name will automatically update the gymnasium calendar if this event is already approved.
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('editOrgReqModal')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Save Changes</button>
      </div>
    </form>
  </div>
</div>

@include('organizer.partials.submit-modal')

<script>
function openOrgEditModal(r) {
    document.getElementById('orgEditForm').action = "{{ url('/portal/requests') }}/" + r.id;
    document.getElementById('orgEditSub').textContent = (r.reference_number || '') + ' — ' + (r.event_name || '');
    document.getElementById('orgEditName').value = r.event_name || '';
    var purpSel = document.getElementById('orgEditPurpose');
    if (purpSel) {
        var matched = false;
        for (var i = 0; i < purpSel.options.length; i++) {
            if (purpSel.options[i].value === (r.event_purpose || '') || purpSel.options[i].text === (r.event_purpose || '')) {
                purpSel.selectedIndex = i;
                matched = true;
                break;
            }
        }
        if (!matched) { purpSel.value = 'Other'; }
    }
    document.getElementById('orgEditAttendees').value = r.expected_attendees || '';
    document.getElementById('orgEditDesc').value = r.event_description || '';
    openModal('editOrgReqModal');
}
function openCancelModal(r) {
    document.getElementById('cancelForm').action = "{{ url('/portal/requests') }}/" + r.id + "/cancel";
    document.getElementById('cancelSub').textContent = (r.reference_number || '') + ' — ' + (r.event_name || '');
    document.getElementById('cancelReasonInput').value = '';
    openModal('cancelModal');
}

function openRescheduleModal(r) {
    document.getElementById('rescheduleForm').action = "{{ url('/portal/requests') }}/" + r.id + "/reschedule";
    document.getElementById('reschedSub').textContent = (r.reference_number || '') + ' — ' + (r.event_name || '');
    document.getElementById('reschedDateInput').value = '';
    document.getElementById('reschedStartInput').value = (r.start_time || '').substring(0, 5);
    document.getElementById('reschedEndInput').value   = (r.end_time || '').substring(0, 5);
    document.getElementById('reschedReasonInput').value = '';
    document.getElementById('reschedConflictBox').style.display = 'none';
    var btn = document.getElementById('reschedSubmitBtn');
    if (btn) { btn.disabled = false; btn.style.opacity = ''; btn.style.cursor = ''; }
    openModal('rescheduleModal');
}

function checkReschedConflict(ds) {
    var box = document.getElementById('reschedConflictBox');
    var btn = document.getElementById('reschedSubmitBtn');
    if (!box || !ds) return;
    if (typeof BOOKED !== 'undefined' && BOOKED[ds]) {
        var events = BOOKED[ds].map(function(e){ return e.title + ' (' + e.time + ')'; }).join('; ');
        box.style.display = 'block';
        box.style.background = '#FEE2E2';
        box.style.border = '1px solid #FECACA';
        box.style.color = '#991B1B';
        box.innerHTML = '<strong>Date unavailable — existing schedule:</strong> ' + events;
        if (btn) { btn.disabled = true; btn.style.opacity = '.5'; btn.style.cursor = 'not-allowed'; }
    } else {
        box.style.display = 'block';
        box.style.background = '#D1FAE5';
        box.style.border = '1px solid #A7F3D0';
        box.style.color = '#065F46';
        box.textContent = 'This date is currently open on the gymnasium calendar.';
        if (btn) { btn.disabled = false; btn.style.opacity = ''; btn.style.cursor = ''; }
    }
}
function copyRef(ref, btn) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(ref).then(function() {
            var orig = btn.textContent;
            btn.textContent = 'Copied!';
            setTimeout(function() { btn.textContent = orig; }, 1500);
        });
    }
}

function fmtTime12(t) {
    if (!t) return '';
    var parts = t.split(':');
    var h = parseInt(parts[0], 10);
    var m = parts[1] || '00';
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return h + ':' + m + ' ' + ampm;
}

function openPrintSlip(r) {
    document.getElementById('slipRef').textContent = r.reference_number || '';
    document.getElementById('slipEvent').textContent = r.event_name || '';
    document.getElementById('slipPurpose').textContent = r.event_purpose || '—';
    var d = new Date((r.event_date || '') + 'T00:00:00');
    var startStr = isNaN(d) ? (r.event_date || '') : d.toLocaleDateString('en-PH', { year:'numeric', month:'long', day:'numeric' });
    if (r.end_date && r.end_date !== r.event_date) {
        var ed = new Date(r.end_date + 'T00:00:00');
        var endStr = isNaN(ed) ? r.end_date : ed.toLocaleDateString('en-PH', { year:'numeric', month:'long', day:'numeric' });
        startStr = startStr + ' – ' + endStr;
    }
    document.getElementById('slipDate').textContent = startStr;
    document.getElementById('slipTime').textContent = fmtTime12(r.start_time) + ' – ' + fmtTime12(r.end_time);
    var rw = document.getElementById('slipRemarksWrap');
    var rt = document.getElementById('slipRemarks');
    if (r.admin_remarks) {
        rt.textContent = r.admin_remarks;
        rw.style.display = 'block';
    } else {
        rw.style.display = 'none';
    }
    openModal('printSlipModal');
}
</script>

@endsection
