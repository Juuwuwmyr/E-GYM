@extends('organizer.layouts.app')
@section('title','My Requests')
@section('content')

<style>
.req-page { padding: 1.25rem 1.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .req-page { padding: 1rem 1rem 6rem; } }

/* Sticky toolbar */
.req-toolbar {
  position: sticky; top: 56px; z-index: 40;
  background: #F1F5F9;
  padding: .625rem 0 .875rem;
  margin-bottom: 1rem;
  display: flex; align-items: center;
  justify-content: space-between; gap: .75rem;
  flex-wrap: wrap;
}

/* Stat strip */
.req-stats {
  display: flex; gap: .625rem; overflow-x: auto;
  scrollbar-width: none; margin-bottom: 1.1rem;
}
.req-stats::-webkit-scrollbar { display: none; }
.req-stat {
  flex-shrink: 0; min-width: 90px;
  background: #fff; border: 1px solid #E2E8F0;
  border-radius: .625rem; padding: .7rem .875rem; text-align: center;
}
.req-stat-num { font-size: 1.4rem; font-weight: 800; line-height: 1; }
.req-stat-lbl { font-size: .6rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .07em; margin-top: .15rem; }

/* Status filter tabs */
.req-tabs {
  display: flex; gap: .3rem; overflow-x: auto; scrollbar-width: none;
  margin-bottom: 1rem; padding-bottom: .2rem;
}
.req-tabs::-webkit-scrollbar { display: none; }
.req-tab {
  flex-shrink: 0; padding: .35rem .85rem;
  border-radius: .375rem; font-size: .78rem; font-weight: 600;
  text-decoration: none; border: 1px solid #E2E8F0;
  transition: all .15s; white-space: nowrap; color: #64748B; background: #fff;
}
.req-tab.active { background: #0f2240; color: #fff; border-color: #0f2240; }

/* Mobile request cards */
.mob-req-cards { display: none; flex-direction: column; gap: .75rem; }
@media(max-width:768px){
  .desk-req-tbl { display: none; }
  .mob-req-cards { display: flex; }
}
.req-card {
  background: #fff; border: 1px solid #E2E8F0;
  border-radius: .75rem; overflow: hidden;
  box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.req-card-head {
  display: flex; align-items: flex-start;
  justify-content: space-between; gap: .75rem;
  padding: .875rem 1rem .625rem;
}
.req-card-ref  { font-family: monospace; font-size: .72rem; font-weight: 700; color: #6366F1; margin-bottom: .2rem; }
.req-card-name { font-size: .875rem; font-weight: 700; color: #1E293B; line-height: 1.3; }
.req-card-purp { font-size: .72rem; color: #94A3B8; margin-top: .1rem; }
.req-card-meta {
  display: grid; grid-template-columns: 1fr 1fr;
  gap: .4rem .75rem; padding: .625rem 1rem;
  background: #F8FAFC; border-top: 1px solid #F1F5F9;
}
.req-card-meta-lbl { font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; }
.req-card-meta-val { font-size: .78rem; font-weight: 500; color: #374151; margin-top: .1rem; }
.req-card-foot {
  display: flex; align-items: center; gap: .5rem;
  padding: .625rem 1rem; border-top: 1px solid #F1F5F9;
}
.req-card-foot .btn { flex: 1; justify-content: center; font-size: .75rem; }
</style>

<div class="req-page">

  {{-- Sticky toolbar --}}
  <div class="req-toolbar">
    <div>
      <h1 class="pgtitle" style="font-size:1.1rem;">My Event Requests</h1>
      <p class="pgsub" style="font-size:.75rem;">Track all your gymnasium event requests.</p>
    </div>
    <button onclick="openModal('submitModal')" class="btn btn-gold btn-sm">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      New Request
    </button>
  </div>

  {{-- Stats --}}
  <div class="req-stats">
    @foreach([
      ['Total',    $counts['total'],    '#6366F1'],
      ['Pending',  $counts['pending'],  '#F59E0B'],
      ['Approved', $counts['approved'], '#10B981'],
      ['Rejected', $counts['rejected'], '#EF4444'],
    ] as [$l,$v,$c])
    <div class="req-stat">
      <div class="req-stat-num" style="color:{{ $c }};">{{ $v }}</div>
      <div class="req-stat-lbl">{{ $l }}</div>
    </div>
    @endforeach
  </div>

  {{-- Status tabs --}}
  <div class="req-tabs">
    @foreach(['all'=>'All','pending'=>'Pending','review'=>'For Review','approved'=>'Approved','rejected'=>'Rejected','cancelled'=>'Cancelled'] as $k=>$lbl)
    <a href="{{ route('organizer.requests.index') }}{{ $k!=='all'?'?status='.$k:'' }}"
       class="req-tab {{ (request('status')===$k || ($k==='all'&&!request('status'))) ? 'active' : '' }}">
      {{ $lbl }}
    </a>
    @endforeach
  </div>

  {{-- Desktop table --}}
  <div class="card desk-req-tbl" style="overflow:hidden;">
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th>Ref #</th><th>Event / Purpose</th><th>Date</th><th>Time</th>
          <th>Attendees</th><th>Submitted</th><th>Status</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @forelse($requests as $r)
        <tr>
          <td data-label="Ref #"><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['reference_number'] }}</span></td>
          <td data-label="Event">
            <div style="font-weight:600;font-size:.8rem;color:#1E293B;max-width:200px;">{{ $r['event_name'] }}</div>
            <div style="font-size:.7rem;color:#94A3B8;">{{ $r['event_purpose'] ?? '—' }}</div>
          </td>
          <td data-label="Date" style="font-size:.8rem;white-space:nowrap;">{{ \Carbon\Carbon::parse($r['event_date'])->format('M d, Y') }}</td>
          <td data-label="Time" style="font-size:.78rem;color:#64748B;white-space:nowrap;">{{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}</td>
          <td data-label="Attendees" style="font-size:.8rem;text-align:center;">{{ $r['expected_attendees'] ?? '—' }}</td>
          <td data-label="Submitted" style="font-size:.75rem;color:#94A3B8;white-space:nowrap;">{{ \Carbon\Carbon::parse($r['created_at'])->format('M d, Y') }}</td>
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
              @if(in_array($r['status'],['pending','review']))
              <form method="POST" action="{{ route('organizer.requests.cancel', $r['id']) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-xs btn-red" onclick="return confirm('Cancel this request?')">Cancel</button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">
          No requests found. <button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;">Submit your first →</button>
        </td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Mobile cards --}}
  <div class="mob-req-cards">
    @forelse($requests as $r)
    <div class="req-card">
      <div class="req-card-head">
        <div style="flex:1;min-width:0;">
          <div class="req-card-ref">{{ $r['reference_number'] }}</div>
          <div class="req-card-name">{{ $r['event_name'] }}</div>
          <div class="req-card-purp">{{ $r['event_purpose'] ?? '—' }}</div>
        </div>
        @if($r['status']==='pending')    <span class="bdg bp" style="flex-shrink:0;">Pending</span>
        @elseif($r['status']==='review') <span class="bdg br" style="flex-shrink:0;">Review</span>
        @elseif($r['status']==='approved')<span class="bdg ba" style="flex-shrink:0;">Approved</span>
        @elseif($r['status']==='rejected')<span class="bdg brej" style="flex-shrink:0;">Rejected</span>
        @else <span class="bdg bc2" style="flex-shrink:0;">{{ ucfirst($r['status']) }}</span>
        @endif
      </div>
      <div class="req-card-meta">
        <div>
          <div class="req-card-meta-lbl">Date</div>
          <div class="req-card-meta-val">{{ \Carbon\Carbon::parse($r['event_date'])->format('M d, Y') }}</div>
        </div>
        <div>
          <div class="req-card-meta-lbl">Time</div>
          <div class="req-card-meta-val">{{ date('g:i A', strtotime($r['start_time'])) }} – {{ date('g:i A', strtotime($r['end_time'])) }}</div>
        </div>
        <div>
          <div class="req-card-meta-lbl">Attendees</div>
          <div class="req-card-meta-val">{{ $r['expected_attendees'] ?? '—' }}</div>
        </div>
        <div>
          <div class="req-card-meta-lbl">Submitted</div>
          <div class="req-card-meta-val">{{ \Carbon\Carbon::parse($r['created_at'])->format('M d, Y') }}</div>
        </div>
      </div>
      <div class="req-card-foot">
        <button onclick="openModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-xs">
          <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          View Details
        </button>
        @if(in_array($r['status'],['pending','review']))
        <form method="POST" action="{{ route('organizer.requests.cancel', $r['id']) }}" style="flex:1;">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-xs btn-red" style="width:100%;justify-content:center;" onclick="return confirm('Cancel this request?')">
            Cancel Request
          </button>
        </form>
        @endif
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">
      No requests found.
      <button onclick="openModal('submitModal')" style="color:#C6922A;font-weight:600;background:none;border:none;cursor:pointer;display:block;margin:.5rem auto 0;">Submit your first →</button>
    </div>
    @endforelse
  </div>

</div>

{{-- View modals --}}
@foreach($requests as $r)
<div id="view_{{ $r['id'] }}" class="mback hidden">
  <div class="mbox">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">{{ $r['event_name'] }}</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">{{ $r['reference_number'] }}</div>
      </div>
      <button onclick="closeModal('view_{{ $r['id'] }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody">
      {{-- Status banner --}}
      <div style="margin-bottom:1rem;padding:.6rem 1rem;border-radius:.5rem;font-size:.8rem;font-weight:700;display:flex;align-items:center;gap:.5rem;
        {{ $r['status']==='approved'?'background:#D1FAE5;color:#065F46;':($r['status']==='rejected'?'background:#FEE2E2;color:#991B1B;':($r['status']==='pending'?'background:#FEF3C7;color:#92400E;':'background:#DBEAFE;color:#1E40AF;')) }}">
        Status: {{ ucfirst($r['status']) }}
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.875rem 1.25rem;">
        @foreach([
          ['Reference #',$r['reference_number']],
          ['Event Name',$r['event_name']],
          ['Purpose',$r['event_purpose']??'—'],
          ['Date',\Carbon\Carbon::parse($r['event_date'])->format('F d, Y')],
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
      </div>
    </div>
    <div class="mfoot">
      @if(in_array($r['status'],['pending','review']))
      <form method="POST" action="{{ route('organizer.requests.cancel', $r['id']) }}">
        @csrf @method('PATCH')
        <button type="submit" class="btn btn-sm btn-red" onclick="return confirm('Cancel this request?')">Cancel Request</button>
      </form>
      @endif
      <button onclick="closeModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Close</button>
    </div>
  </div>
</div>
@endforeach

{{-- Submit Modal --}}
@include('organizer.partials.submit-modal')

@endsection
