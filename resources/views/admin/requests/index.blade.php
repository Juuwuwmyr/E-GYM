@extends('admin.layouts.app')
@section('title','Event Requests')
@section('breadcrumb','Event Requests')
@section('content')

<style>
/* ── Page layout ── */
.req-page { padding: 1.35rem 1.5rem 2.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .req-page { padding: 1rem 1rem 6rem; } }

/* ── Sticky toolbar ── */
.req-toolbar {
  position: sticky;
  top: 60px; /* below the topnav */
  z-index: 40;
  background: #F4F6FA;
  padding: .75rem 0 .875rem;
  margin-bottom: .75rem;
  display: flex;
  align-items: center;
  gap: .75rem;
}
.req-toolbar-title { flex-shrink: 0; }
.req-toolbar-form  {
  flex: 1;
  display: flex;
  align-items: center;
  gap: .5rem;
  min-width: 0;
}

/* hide old header/filter classes */
.req-header  { display: none; }
.filter-bar  { display: none; }

@media(max-width:860px){
  .req-toolbar { top: 56px; }
}
@media(max-width:600px){
  .req-toolbar { flex-wrap: wrap; gap: .5rem; padding: .625rem 0 .75rem; }
  .req-toolbar-title { width: 100%; }
  .req-toolbar-title h1 { font-size: 1.05rem !important; }
  .req-toolbar-form  { flex: 1; min-width: 0; }
}

/* ── Search box ── */
.sbox2 {
  display: flex; align-items: center; gap: .5rem;
  background: #fff; border: 1px solid rgba(15,34,64,.09);
  border-radius: .75rem; padding: .5rem .875rem;
  flex: 1; min-width: 0;
  box-shadow: 0 1px 3px rgba(15,34,64,.04);
}
.sbox2 input {
  background: transparent; border: none; outline: none;
  font-size: .8125rem; color: #374151; width: 100%; min-width: 0;
  font-family: 'Inter', sans-serif;
}
.sbox2 svg { width: 14px; height: 14px; color: #94A3B8; flex-shrink: 0; }

/* ── Table card ── */
.tbl-card { background: #fff; border: 1px solid rgba(15,34,64,.07); border-radius: 1rem; overflow: hidden; box-shadow: 0 1px 3px rgba(15,34,64,.04), 0 6px 18px rgba(15,34,64,.025); }

/* ── Desktop table polish ── */
.tbl thead th:first-child { width: 40px; }
.tbl thead th:last-child  { width: 160px; }

/* ── Mobile request cards ── */
.mob-req-list { display: none; flex-direction: column; gap: .75rem; padding: .875rem; }
@media(max-width:768px){
  .desk-req-table { display: none; }
  .mob-req-list   { display: flex; }
}

.mob-req-card {
  background: #fff; border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem; overflow: hidden;
  box-shadow: 0 1px 4px rgba(15,34,64,.04);
  transition: box-shadow .15s;
}
.mob-req-card:hover { box-shadow: 0 4px 16px rgba(15,34,64,.08); }
.mob-req-card-head {
  display: flex; align-items: flex-start;
  justify-content: space-between; gap: .75rem;
  padding: .875rem 1rem .625rem;
}
.mob-req-ref {
  font-family: monospace; font-size: .72rem;
  font-weight: 700; color: #6366F1;
  margin-bottom: .25rem;
}
.mob-req-title {
  font-size: .875rem; font-weight: 700; color: #1E293B; line-height: 1.3; overflow-wrap: anywhere;
}
.mob-req-purpose { font-size: .73rem; color: #94A3B8; margin-top: .15rem; overflow-wrap: anywhere; }
.mob-req-meta {
  display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .5rem .75rem;
  padding: .625rem 1rem;
  background: #F8FAFC;
  border-top: 1px solid #F1F5F9;
}
.mob-req-meta-item { display: flex; flex-direction: column; gap: .1rem; min-width: 0; }
.mob-req-meta-lbl  { font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; }
.mob-req-meta-val  { font-size: .78rem; font-weight: 500; color: #374151; overflow-wrap: anywhere; }
.mob-req-actions {
  display: flex; align-items: center; gap: .5rem; flex-wrap: wrap;
  padding: .625rem 1rem;
  border-top: 1px solid #F1F5F9;
  background: #fff;
}
.mob-req-actions .btn { flex: 1; min-width: 90px; justify-content: center; font-size: .75rem; }

.req-detail-grid {
  display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .875rem 1.25rem;
}
.req-detail-grid > div { min-width: 0; overflow-wrap: anywhere; }
@media(max-width:520px){
  .req-detail-grid { grid-template-columns: 1fr; gap: .75rem; }
}
@media(max-width:360px){
  .mob-req-meta { grid-template-columns: 1fr; }
}

/* ── Pagination ── */
.pagi-row {
  display: flex; align-items: center;
  justify-content: space-between;
  padding: .875rem 1.25rem;
  border-top: 1px solid #F1F5F9;
  background: #F8FAFC;
  flex-wrap: wrap; gap: .5rem;
}
@media(max-width:480px){
  .pagi-row { flex-direction: column; align-items: stretch; }
  .pagi-row > div { justify-content: center; }
}
</style>

<div class="req-page">

  {{-- ══ STICKY TOOLBAR (header + search + filter all in one) ══ --}}
  <div class="req-toolbar">

    {{-- Left: title --}}
    <div class="req-toolbar-title">
      <h1 class="pgtitle" style="font-size:1.1rem;">Event Requests</h1>
    </div>

    {{-- Center: search + dropdown --}}
    <form method="GET" action="{{ route('admin.requests.index') }}" class="req-toolbar-form">
      <div class="sbox2" style="flex:1;min-width:0;">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        <input name="q" value="{{ request('q') }}" placeholder="Search event, organizer, ref #…" autocomplete="off"/>
        @if(request('q') || request('status'))
          <a href="{{ route('admin.requests.index') }}" title="Clear"
             style="color:#94A3B8;text-decoration:none;flex-shrink:0;display:flex;align-items:center;">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          </a>
        @endif
      </div>

      <div style="position:relative;flex-shrink:0;">
        <select name="status" onchange="this.form.submit()"
                style="appearance:none;-webkit-appearance:none;
                       padding:.5rem 2.1rem .5rem .85rem;
                       border:1px solid rgba(15,34,64,.09);border-radius:.75rem;
                       font-size:.8rem;font-weight:600;color:#0f2240;
                       background:#fff;cursor:pointer;outline:none;
                       box-shadow:0 1px 3px rgba(15,34,64,.04);
                       font-family:'Inter',sans-serif;white-space:nowrap;">
          <option value="">All Active ({{ $counts['total'] ?? 0 }})</option>
          @foreach(['pending','review','approved','rejected','cancelled','rescheduled'] as $s)
            <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ $s==='review' ? 'For Review' : ucfirst($s) }} ({{ $counts[$s] ?? 0 }})</option>
          @endforeach
          <option value="archived" {{ request('status')==='archived' ? 'selected' : '' }}>Archived ({{ $counts['archived'] ?? 0 }})</option>
        </select>
        <svg style="position:absolute;right:.5rem;top:50%;transform:translateY(-50%);pointer-events:none;width:12px;height:12px;color:#64748B;"
             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
        </svg>
      </div>

      <button type="submit" style="display:none;"></button>
    </form>


  </div>

  {{-- ══ TABLE CARD ══ --}}
  <div class="tbl-card">

    {{-- Desktop table --}}
    <div class="desk-req-table" style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th><input type="checkbox" id="chkAll" onchange="document.querySelectorAll('.rowchk').forEach(c=>c.checked=this.checked)"/></th>
          <th>Ref #</th>
          <th>Event / Purpose</th>
          <th>Organizer</th>
          <th>Date</th>
          <th>Time</th>
          <th>Submitted</th>
          <th>Status</th>
          <th>Actions</th>
        </tr></thead>
        <tbody>
          @forelse($requests as $r)
          <tr>
            <td><input type="checkbox" class="rowchk"/></td>
            <td data-label="Ref #"><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['ref'] }}</span></td>
            <td data-label="Event">
              <div style="font-weight:600;font-size:.8125rem;color:#1E293B;max-width:220px;">{{ $r['event'] }}</div>
              <div style="font-size:.7rem;color:#94A3B8;">{{ $r['purpose'] }}</div>
              @if(!empty($r['cancellation_reason']))
                <div style="font-size:.69rem;color:#991B1B;margin-top:.2rem;max-width:220px;"><strong>Cancelled:</strong> {{ Str::limit($r['cancellation_reason'], 55) }}</div>
              @elseif(!empty($r['reschedule_reason']))
                <div style="font-size:.69rem;color:#92400E;margin-top:.2rem;max-width:220px;"><strong>Moved:</strong> {{ Str::limit($r['reschedule_reason'], 55) }}</div>
              @endif
            </td>
            <td data-label="Organizer">
              <div style="font-size:.8rem;font-weight:500;color:#374151;">{{ $r['org'] }}</div>
              <div style="font-size:.7rem;color:#94A3B8;">{{ $r['contact'] }}</div>
            </td>
            <td data-label="Date" style="font-size:.8rem;white-space:nowrap;color:#374151;">{{ $r['date'] }}</td>
            <td data-label="Time" style="font-size:.78rem;color:#64748B;white-space:nowrap;">{{ $r['time'] }}</td>
            <td data-label="Submitted" style="font-size:.78rem;color:#94A3B8;white-space:nowrap;">{{ $r['submitted'] }}</td>
            <td data-label="Status">
              @if($r['status']==='pending')    <span class="bdg bp">Pending</span>
              @elseif($r['status']==='review') <span class="bdg br">For Review</span>
              @elseif($r['status']==='approved') <span class="bdg ba">Approved</span>
              @elseif($r['status']==='rejected') <span class="bdg brej">Rejected</span>
              @elseif($r['status']==='cancelled') <span class="bdg bc2">Cancelled</span>
              @elseif($r['status']==='rescheduled') <span class="bdg bp">Rescheduled</span>
              @else <span class="bdg bc2">{{ ucfirst($r['status']) }}</span>
              @endif
            </td>
            <td data-label="Actions">
              <div style="display:flex;gap:.3rem;flex-wrap:wrap;">
                <button onclick="openModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-xs">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                  View
                </button>
                @if(in_array($r['status'],['pending','review']))
                <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-xs" style="background:#D1FAE5;color:#065F46;">
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Approve
                  </button>
                </form>
                <button onclick="openModal('reject_{{ $r['id'] }}')" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                  Reject
                </button>
                @else
                  @if(!empty($r['is_archived']))
                    <form method="POST" action="{{ route('admin.requests.restore', $r['id']) }}" style="display:inline;">
                      @csrf @method('PATCH')
                      <button type="submit" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;" title="Restore from archive">Restore</button>
                    </form>
                  @else
                    <form method="POST" action="{{ route('admin.requests.archive', $r['id']) }}" style="display:inline;">
                      @csrf @method('PATCH')
                      <button type="submit" class="btn btn-xs" style="background:#F1F5F9;color:#475569;" title="Move to archive">Archive</button>
                    </form>
                  @endif
                  @if(in_array($r['status'], ['rejected','cancelled','rescheduled','completed']) || !empty($r['is_archived']))
                    <form method="POST" action="{{ route('admin.requests.destroy', $r['id']) }}" style="display:inline;" onsubmit="return confirm('Delete this request permanently from active records?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;" title="Delete">Delete</button>
                    </form>
                  @endif
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="9" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">No requests found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Mobile cards --}}
    <div class="mob-req-list">
      @forelse($requests as $r)
      <div class="mob-req-card">
        <div class="mob-req-card-head">
          <div style="flex:1;min-width:0;">
            <div class="mob-req-ref">{{ $r['ref'] }}</div>
            <div class="mob-req-title">{{ $r['event'] }}</div>
            <div class="mob-req-purpose">{{ $r['purpose'] }}</div>
            @if(!empty($r['cancellation_reason']))
              <div style="font-size:.7rem;color:#991B1B;margin-top:.25rem;overflow-wrap:anywhere;"><strong>Cancelled:</strong> {{ Str::limit($r['cancellation_reason'], 75) }}</div>
            @elseif(!empty($r['reschedule_reason']))
              <div style="font-size:.7rem;color:#92400E;margin-top:.25rem;overflow-wrap:anywhere;"><strong>Moved:</strong> {{ Str::limit($r['reschedule_reason'], 75) }}</div>
            @endif
          </div>
          @if($r['status']==='pending')    <span class="bdg bp" style="flex-shrink:0;">Pending</span>
          @elseif($r['status']==='review') <span class="bdg br" style="flex-shrink:0;">Review</span>
          @elseif($r['status']==='approved') <span class="bdg ba" style="flex-shrink:0;">Approved</span>
          @elseif($r['status']==='rejected') <span class="bdg brej" style="flex-shrink:0;">Rejected</span>
          @elseif($r['status']==='cancelled') <span class="bdg bc2" style="flex-shrink:0;">Cancelled</span>
          @elseif($r['status']==='rescheduled') <span class="bdg bp" style="flex-shrink:0;">Rescheduled</span>
          @else <span class="bdg bc2" style="flex-shrink:0;">{{ ucfirst($r['status']) }}</span>
          @endif
        </div>
        <div class="mob-req-meta">
          <div class="mob-req-meta-item">
            <span class="mob-req-meta-lbl">Organizer</span>
            <span class="mob-req-meta-val">{{ $r['org'] }}</span>
          </div>
          <div class="mob-req-meta-item">
            <span class="mob-req-meta-lbl">Date</span>
            <span class="mob-req-meta-val">{{ $r['date'] }}</span>
          </div>
          <div class="mob-req-meta-item">
            <span class="mob-req-meta-lbl">Time</span>
            <span class="mob-req-meta-val">{{ $r['time'] }}</span>
          </div>
          <div class="mob-req-meta-item">
            <span class="mob-req-meta-lbl">Submitted</span>
            <span class="mob-req-meta-val">{{ $r['submitted'] }}</span>
          </div>
        </div>
        <div class="mob-req-actions">
          <button onclick="openModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-xs">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            View Details
          </button>
          @if(in_array($r['status'],['pending','review']))
          <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}" style="flex:1;">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-xs" style="background:#D1FAE5;color:#065F46;width:100%;justify-content:center;">
              <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
              Approve
            </button>
          </form>
          <button onclick="openModal('reject_{{ $r['id'] }}')" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;flex:1;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            Reject
          </button>
          @else
            @if(!empty($r['is_archived']))
            <form method="POST" action="{{ route('admin.requests.restore', $r['id']) }}" style="flex:1;">
              @csrf @method('PATCH')
              <button type="submit" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;width:100%;justify-content:center;">Restore</button>
            </form>
            @else
            <form method="POST" action="{{ route('admin.requests.archive', $r['id']) }}" style="flex:1;">
              @csrf @method('PATCH')
              <button type="submit" class="btn btn-xs" style="background:#F1F5F9;color:#475569;width:100%;justify-content:center;">Archive</button>
            </form>
            @endif
            @if(in_array($r['status'], ['rejected','cancelled','rescheduled','completed']) || !empty($r['is_archived']))
            <form method="POST" action="{{ route('admin.requests.destroy', $r['id']) }}" style="flex:1;" onsubmit="return confirm('Delete this request permanently from active records?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;width:100%;justify-content:center;">Delete</button>
            </form>
            @endif
          @endif
        </div>
      </div>
      @empty
      <div style="text-align:center;padding:2.5rem;color:#94A3B8;font-size:.875rem;">No requests found.</div>
      @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pagi-row">
      <span style="font-size:.78rem;color:#94A3B8;">Showing {{ count($requests) }} of {{ $counts['total'] }} requests</span>
      <div style="display:flex;gap:.25rem;">
        <button class="btn btn-ghost btn-xs">‹ Prev</button>
        <button class="btn btn-navy btn-xs">1</button>
        <button class="btn btn-ghost btn-xs">2</button>
        <button class="btn btn-ghost btn-xs">Next ›</button>
      </div>
    </div>
  </div>

</div>

{{-- ══ MODALS ══ --}}
@foreach($requests as $r)

{{-- View Modal --}}
<div id="view_{{ $r['id'] }}" class="mback hidden">
  <div class="mbox">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">{{ $r['event'] }}</div>
        <div style="font-size:.75rem;color:#94A3B8;margin-top:.1rem;">{{ $r['ref'] }}</div>
      </div>
      <button onclick="closeModal('view_{{ $r['id'] }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody">
      {{-- Status banner --}}
      <div style="margin-bottom:1.25rem;padding:.6rem 1rem;border-radius:.5rem;
        {{ $r['status']==='approved' ? 'background:#D1FAE5;color:#065F46;' :
           ($r['status']==='rejected' ? 'background:#FEE2E2;color:#991B1B;' :
           ($r['status']==='pending'  ? 'background:#FEF3C7;color:#92400E;' : 'background:#DBEAFE;color:#1E40AF;')) }}
        font-size:.8rem;font-weight:700;display:flex;align-items:center;gap:.5rem;">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          @if($r['status']==='approved')
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          @elseif($r['status']==='rejected')
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          @else
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
          @endif
        </svg>
        Status: {{ ucfirst($r['status']) }}
      </div>
      {{-- Details grid --}}
      <div class="req-detail-grid">
        @foreach([
          ['Reference #',   $r['ref']],
          ['Event Name',    $r['event']],
          ['Purpose / Type',$r['purpose']],
          ['Organization',  $r['org']],
          ['Contact Person',$r['contact']],
          ['Requested Date',$r['date']],
          ['Time',          $r['time']],
          ['Attendance',    $r['attendance']],
          ['Date Submitted',$r['submitted']],
        ] as $fd)
        <div>
          <div style="font-size:.65rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.2rem;">{{ $fd[0] }}</div>
          <div style="font-size:.875rem;font-weight:600;color:#1E293B;">{{ $fd[1] ?: '—' }}</div>
        </div>
        @endforeach
        @if($r['notes'] && $r['notes'] !== '—')
        <div style="grid-column:1/-1;padding:.75rem;background:#F8FAFC;border-radius:.5rem;border:1px solid #F1F5F9;">
          <div style="font-size:.65rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">Event Description</div>
          <div style="font-size:.875rem;color:#374151;line-height:1.65;">{{ $r['notes'] }}</div>
        </div>
        @endif
        @if(!empty($r['admin_remarks']))
        <div style="grid-column:1/-1;padding:.75rem;background:#ECFDF5;border-radius:.5rem;border:1px solid #A7F3D0;">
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
          <div style="font-size:.65rem;font-weight:700;color:#DC2626;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">Organizer Cancellation Reason</div>
          <div style="font-size:.875rem;color:#991B1B;">{{ $r['cancellation_reason'] }}</div>
        </div>
        @endif
        @if(!empty($r['reschedule_reason']) || !empty($r['rescheduled_date']))
        <div style="grid-column:1/-1;padding:.75rem;background:#FFFBEB;border-radius:.5rem;border:1px solid #FDE68A;">
          <div style="font-size:.65rem;font-weight:700;color:#92400E;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.35rem;">Organizer Move Schedule Details</div>
          @if(!empty($r['rescheduled_date']))
            <div style="font-size:.8125rem;font-weight:700;color:#92400E;margin-bottom:.25rem;">
              Requested New Slot: {{ \Carbon\Carbon::parse($r['rescheduled_date'])->format('F d, Y') }}
              ({{ date('g:i A', strtotime($r['rescheduled_start_time'])) }} – {{ date('g:i A', strtotime($r['rescheduled_end_time'])) }})
            </div>
          @endif
          @if(!empty($r['reschedule_reason']))
            <div style="font-size:.875rem;color:#78350F;">{{ $r['reschedule_reason'] }}</div>
          @endif
        </div>
        @endif
      </div>
    </div>
    <div class="mfoot">
      @if(in_array($r['status'],['pending','review']))
      <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}" class="mfoot-form">
        @csrf @method('PATCH')
        <button type="submit" class="btn btn-sm" style="background:#059669;color:#fff;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
          Approve
        </button>
      </form>
      <button onclick="closeModal('view_{{ $r['id'] }}');openModal('reject_{{ $r['id'] }}')"
              class="btn btn-sm" style="background:#DC2626;color:#fff;">
        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        Reject
      </button>
      @else
        @if(!empty($r['is_archived']))
        <form method="POST" action="{{ route('admin.requests.restore', $r['id']) }}" class="mfoot-form">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-sm" style="background:#1D4ED8;color:#fff;">Restore</button>
        </form>
        @else
        <form method="POST" action="{{ route('admin.requests.archive', $r['id']) }}" class="mfoot-form">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-sm" style="background:#475569;color:#fff;">Archive</button>
        </form>
        @endif
        @if(in_array($r['status'], ['rejected','cancelled','rescheduled','completed']) || !empty($r['is_archived']))
        <form method="POST" action="{{ route('admin.requests.destroy', $r['id']) }}" class="mfoot-form" onsubmit="return confirm('Delete this request permanently from active records?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-sm" style="background:#DC2626;color:#fff;">Delete</button>
        </form>
        @endif
      @endif
      <button onclick="closeModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Close</button>
    </div>
  </div>
</div>

{{-- Reject Modal --}}
<div id="reject_{{ $r['id'] }}" class="mback hidden">
  <div class="mbox" style="max-width:440px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#DC2626;">Reject Request</div>
        <div style="font-size:.75rem;color:#94A3B8;margin-top:.1rem;">{{ $r['ref'] }} — {{ Str::limit($r['event'], 40) }}</div>
      </div>
      <button onclick="closeModal('reject_{{ $r['id'] }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.requests.reject', $r['id']) }}">
      @csrf @method('PATCH')
      <div class="mbody">
        <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:.5rem;padding:.7rem 1rem;font-size:.8rem;color:#991B1B;display:flex;gap:.5rem;margin-bottom:1.25rem;">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
          This action will notify the organizer and cannot be undone.
        </div>
        <div style="margin-bottom:.875rem;">
          <label class="fl">Reason for Rejection <span style="color:#EF4444;">*</span></label>
          <select name="reason" class="fi" required>
            <option value="">Select a reason…</option>
            <option>Schedule conflict with existing event</option>
            <option>Incomplete application requirements</option>
            <option>Gymnasium unavailable on requested date</option>
            <option>Request does not meet MGSO guidelines</option>
            <option>Other — see remarks below</option>
          </select>
        </div>
        <div>
          <label class="fl">Additional Remarks <span style="color:#94A3B8;font-weight:400;">(optional)</span></label>
          <textarea name="remarks" class="fi" rows="3" placeholder="Add any additional details…"></textarea>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('reject_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-sm" style="background:#DC2626;color:#fff;">Confirm Rejection</button>
      </div>
    </form>
  </div>
</div>

@endforeach

<script>
// Auto-submit status dropdown on mobile tap already handled by onchange
</script>

@endsection
