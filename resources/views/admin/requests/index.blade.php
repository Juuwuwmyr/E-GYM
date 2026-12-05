@extends('admin.layouts.app')
@section('title','Event Requests')
@section('breadcrumb','Event Requests')
@section('content')
<div class="pgbody">

  <!-- Header -->
  <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
    <div>
      <h1 class="pgtitle">Event Requests</h1>
      <p class="pgsub">Review, approve, or reject gymnasium event requests submitted by organizers.</p>
    </div>
  </div>

  <!-- Filter Bar -->
  <div class="card" style="padding:1rem;margin-bottom:1rem;display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;">
    <div class="sbox" style="flex:1;min-width:200px;">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
      <form method="GET" action="{{ route('admin.requests.index') }}" style="flex:1;display:flex;gap:.5rem;">
        <input name="q" value="{{ request('q') }}" placeholder="Search by event, organizer, ref #…" style="flex:1;background:transparent;border:none;outline:none;font-size:.8125rem;font-family:Inter,sans-serif;color:#374151;"/>
        <button type="submit" class="btn btn-navy btn-xs">Search</button>
      </form>
    </div>
    <form method="GET" action="{{ route('admin.requests.index') }}" style="display:flex;gap:.5rem;flex-wrap:wrap;">
      <input type="hidden" name="q" value="{{ request('q') }}"/>
      <select name="status" onchange="this.form.submit()" class="fi" style="width:auto;font-size:.8rem;padding:.38rem .65rem;">
        <option value="">All Statuses</option>
        @foreach(['pending','review','approved','rejected','cancelled'] as $s)
          <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
    </form>
    @if(request('status') || request('q'))
      <a href="{{ route('admin.requests.index') }}" class="btn btn-ghost btn-sm">Clear filters</a>
    @endif
  </div>

  <!-- Status Tabs -->
  <div style="display:flex;gap:.25rem;margin-bottom:1rem;flex-wrap:wrap;">
    @php $statuses = ['all'=>count($requests),'pending'=>$counts['pending'],'review'=>$counts['review'],'approved'=>$counts['approved'],'rejected'=>$counts['rejected']]; @endphp
    @foreach($statuses as $key=>$cnt)
    <a href="{{ route('admin.requests.index') }}{{ $key!=='all'?'?status='.$key:'' }}"
       style="padding:.35rem .85rem;border-radius:.375rem;font-size:.78rem;font-weight:600;text-decoration:none;border:1px solid #E2E8F0;transition:all .15s;
       {{ (request('status')===$key || ($key==='all'&&!request('status'))) ? 'background:#0f2240;color:#fff;border-color:#0f2240;' : 'background:#fff;color:#64748B;' }}">
      {{ ucfirst($key) }} <span style="margin-left:.2rem;opacity:.65;">{{ $cnt }}</span>
    </a>
    @endforeach
  </div>

  <!-- Table -->
  <div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th><input type="checkbox" id="chkAll" onchange="document.querySelectorAll('.rowchk').forEach(c=>c.checked=this.checked)"/></th>
          <th>Ref #</th><th>Event / Purpose</th><th>Organizer</th>
          <th>Requested Date</th><th>Time</th><th>Submitted</th><th>Status</th><th>Actions</th>
        </tr></thead>
        <tbody>
          @forelse($requests as $r)
          <tr>
            <td><input type="checkbox" class="rowchk"/></td>
            <td><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['ref'] }}</span></td>
            <td>
              <div style="font-weight:600;font-size:.8125rem;color:#1E293B;max-width:200px;">{{ $r['event'] }}</div>
              <div style="font-size:.7rem;color:#94A3B8;">{{ $r['purpose'] }}</div>
            </td>
            <td>
              <div style="font-size:.8rem;font-weight:500;color:#374151;">{{ $r['org'] }}</div>
              <div style="font-size:.7rem;color:#94A3B8;">{{ $r['contact'] }}</div>
            </td>
            <td style="font-size:.8rem;white-space:nowrap;color:#374151;">{{ $r['date'] }}</td>
            <td style="font-size:.78rem;color:#64748B;white-space:nowrap;">{{ $r['time'] }}</td>
            <td style="font-size:.78rem;color:#94A3B8;white-space:nowrap;">{{ $r['submitted'] }}</td>
            <td>
              @if($r['status']==='pending')   <span class="bdg bp">Pending</span>
              @elseif($r['status']==='review') <span class="bdg br">For Review</span>
              @elseif($r['status']==='approved') <span class="bdg ba">Approved</span>
              @elseif($r['status']==='rejected') <span class="bdg brej">Rejected</span>
              @elseif($r['status']==='cancelled') <span class="bdg bc2">Cancelled</span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:.3rem;">
                <!-- View -->
                <button onclick="openModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-xs" title="View details">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                  View
                </button>
                @if(in_array($r['status'],['pending','review']))
                <!-- Approve -->
                <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-xs" style="background:#D1FAE5;color:#065F46;" title="Approve">
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Approve
                  </button>
                </form>
                <!-- Reject -->
                <button onclick="openModal('reject_{{ $r['id'] }}')" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;" title="Reject">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                  Reject
                </button>
                @endif
              </div>
            </td>
          </tr>

          <!-- View Modal -->
          <div id="view_{{ $r['id'] }}" class="mback hidden">
            <div class="mbox">
              <div class="mhead">
                <div>
                  <div style="font-size:.95rem;font-weight:800;color:#0f2240;">{{ $r['event'] }}</div>
                  <div style="font-size:.75rem;color:#94A3B8;margin-top:.15rem;">{{ $r['ref'] }}</div>
                </div>
                <button onclick="closeModal('view_{{ $r['id'] }}')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.25rem;line-height:1;">&times;</button>
              </div>
              <div class="mbody">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem 1.5rem;">
                  @foreach([
                    ['Reference #',$r['ref']],
                    ['Status',ucfirst($r['status'])],
                    ['Event / Activity',$r['event']],
                    ['Purpose / Type',$r['purpose']],
                    ['Requesting Organization',$r['org']],
                    ['Contact Person',$r['contact']],
                    ['Requested Date',$r['date']],
                    ['Time',$r['time']],
                    ['Expected Attendance',$r['attendance']],
                    ['Date Submitted',$r['submitted']],
                  ] as $fd)
                  <div>
                    <div style="font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">{{ $fd[0] }}</div>
                    <div style="font-size:.875rem;font-weight:500;color:#1E293B;">{{ $fd[1] }}</div>
                  </div>
                  @endforeach
                  <div style="grid-column:1/-1;">
                    <div style="font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Notes / Remarks</div>
                    <div style="font-size:.875rem;color:#374151;line-height:1.6;">{{ $r['notes'] }}</div>
                  </div>
                </div>
              </div>
              <div class="mfoot">
                @if(in_array($r['status'],['pending','review']))
                <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-green btn-sm">Approve Request</button>
                </form>
                <button onclick="closeModal('view_{{ $r['id'] }}');openModal('reject_{{ $r['id'] }}')" class="btn btn-red btn-sm">Reject Request</button>
                @endif
                <button onclick="closeModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Close</button>
              </div>
            </div>
          </div>

          <!-- Reject Modal -->
          <div id="reject_{{ $r['id'] }}" class="mback hidden">
            <div class="mbox" style="max-width:440px;">
              <div class="mhead">
                <div style="font-size:.95rem;font-weight:800;color:#DC2626;">Reject Request</div>
                <button onclick="closeModal('reject_{{ $r['id'] }}')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.25rem;">&times;</button>
              </div>
              <form method="POST" action="{{ route('admin.requests.reject', $r['id']) }}">
                @csrf @method('PATCH')
                <div class="mbody">
                  <p style="font-size:.8125rem;color:#374151;margin-bottom:1rem;">You are rejecting <strong>{{ $r['ref'] }} — {{ $r['event'] }}</strong>. Please provide a reason.</p>
                  <label class="fl">Reason for Rejection <span style="color:#EF4444;">*</span></label>
                  <select name="reason" class="fi" required style="margin-bottom:.75rem;">
                    <option value="">Select a reason…</option>
                    <option>Schedule conflict with existing event</option>
                    <option>Incomplete application requirements</option>
                    <option>Gymnasium unavailable on requested date</option>
                    <option>Request does not meet MGSO guidelines</option>
                    <option>Other — see remarks below</option>
                  </select>
                  <label class="fl">Additional Remarks</label>
                  <textarea name="remarks" class="fi" rows="3" placeholder="Optional additional remarks…"></textarea>
                </div>
                <div class="mfoot">
                  <button type="button" onclick="closeModal('reject_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Cancel</button>
                  <button type="submit" class="btn btn-red btn-sm">Confirm Rejection</button>
                </div>
              </form>
            </div>
          </div>

          @empty
          <tr><td colspan="9" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">No requests found matching your filters.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <!-- Pagination footer -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:.875rem 1.25rem;border-top:1px solid #F1F5F9;background:#F8FAFC;">
      <span style="font-size:.78rem;color:#94A3B8;">Showing {{ count($requests) }} of {{ $counts['total'] }} requests</span>
      <div style="display:flex;gap:.25rem;">
        <button class="btn btn-ghost btn-xs">‹ Previous</button>
        <button class="btn btn-navy btn-xs">1</button>
        <button class="btn btn-ghost btn-xs">2</button>
        <button class="btn btn-ghost btn-xs">Next ›</button>
      </div>
    </div>
  </div>


</div>
@endsection
