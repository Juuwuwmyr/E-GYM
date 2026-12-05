@extends('admin.layouts.app')
@section('title','Activity Logs')
@section('breadcrumb','Activity Logs')
@section('content')
<div class="pgbody">

  <div class="pgheader" style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
    <div>
      <h1 class="pgtitle">Activity Logs</h1>
      <p class="pgsub">Complete audit trail of all system actions and user activities.</p>
    </div>
    <div class="logs-header-btns" style="display:flex;gap:.5rem;">
      <a href="{{ route('admin.logs.export') }}" class="btn btn-ghost btn-sm">
        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
        Export CSV
      </a>
      <form method="POST" action="{{ route('admin.logs.clear') }}" onsubmit="return confirm('Clear logs older than 90 days? This cannot be undone.')">
        @csrf @method('DELETE')
        <button class="btn btn-red btn-sm">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
          Clear Old Logs
        </button>
      </form>
    </div>
  </div>

  <!-- Summary cards -->
  <div class="admin-stat-grid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.25rem;">
    @foreach([['Today','47','#3B82F6','#EFF6FF'],['This Week','312','#10B981','#F0FDF4'],['This Month','1,204','#F59E0B','#FFFBEB'],['Total','8,431','#64748B','#F8FAFC']] as $ls)
    <div class="sc">
      <div style="font-size:1.5rem;font-weight:800;color:{{ $ls[2] }};">{{ $ls[1] }}</div>
      <div style="font-size:.75rem;color:#94A3B8;margin-top:.2rem;font-weight:500;">{{ $ls[0] }}</div>
    </div>
    @endforeach
  </div>

  <!-- Filters -->
  <div class="card filterbar" style="padding:1rem;margin-bottom:1rem;display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;">
    <div class="sbox" style="flex:1;min-width:180px;">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
      <form method="GET" action="{{ route('admin.logs.index') }}" style="flex:1;display:flex;gap:.5rem;min-width:0;">
        <input name="q" value="{{ request('q') }}" placeholder="Search by user, action, description…" style="flex:1;min-width:0;background:transparent;border:none;outline:none;font-size:.8125rem;font-family:Inter,sans-serif;color:#374151;"/>
        <button type="submit" class="btn btn-navy btn-xs">Search</button>
      </form>
    </div>
    <form method="GET" action="{{ route('admin.logs.index') }}" style="display:flex;gap:.5rem;flex-wrap:wrap;flex:1 1 auto;">
      <input type="hidden" name="q" value="{{ request('q') }}"/>
      <select name="action" onchange="this.form.submit()" class="fi" style="flex:1 1 130px;font-size:.8rem;padding:.42rem .65rem;">
        <option value="">All Actions</option>
        @foreach(['Login','Logout','Request Approved','Request Rejected','Request Created','Schedule Updated','Settings Changed','User Created'] as $a)
        <option value="{{ $a }}" {{ request('action')===$a?'selected':'' }}>{{ $a }}</option>
        @endforeach
      </select>
      <select name="type" onchange="this.form.submit()" class="fi" style="flex:1 1 115px;font-size:.8rem;padding:.42rem .65rem;">
        <option value="">All Types</option>
        <option value="success" {{ request('type')==='success'?'selected':'' }}>Success</option>
        <option value="warning" {{ request('type')==='warning'?'selected':'' }}>Warning</option>
        <option value="danger"  {{ request('type')==='danger'?'selected':'' }}>Error</option>
        <option value="info"    {{ request('type')==='info'?'selected':'' }}>Info</option>
      </select>
      <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()" class="fi" style="flex:1 1 140px;font-size:.8rem;padding:.42rem .65rem;"/>
    </form>
    @if(request()->hasAny(['q','action','type','date']))
      <a href="{{ route('admin.logs.index') }}" class="btn btn-ghost btn-sm">Clear</a>
    @endif
  </div>

  <!-- Table -->
  <div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th>#</th><th>Timestamp</th><th>User</th><th>Action</th><th>Description</th><th>IP Address</th><th>Type</th>
        </tr></thead>
        <tbody>
          @forelse($logs as $l)
          <tr>
            <td data-label="#"><span style="font-family:monospace;font-size:.7rem;color:#CBD5E1;">#{{ $l['id'] }}</span></td>
            <td data-label="Timestamp" style="white-space:nowrap;">
              <div style="font-size:.8rem;font-weight:500;color:#374151;">{{ $l['date'] }}</div>
              <div style="font-size:.7rem;color:#94A3B8;">{{ $l['time'] }}</div>
            </td>
            <td data-label="User">
              <div style="display:flex;align-items:center;gap:.5rem;">
                <div style="width:26px;height:26px;border-radius:50%;background:#E0F2FE;color:#0369A1;font-size:.62rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  {{ strtoupper(substr($l['user'],0,2)) }}
                </div>
                <div>
                  <div style="font-size:.78rem;font-weight:500;color:#374151;">{{ $l['user'] }}</div>
                  <div style="font-size:.68rem;color:#94A3B8;">{{ $l['role'] }}</div>
                </div>
              </div>
            </td>
            <td data-label="Action"><span style="font-size:.8rem;font-weight:600;color:#1E293B;">{{ $l['action'] }}</span></td>
            <td data-label="Description" style="font-size:.78rem;color:#64748B;max-width:280px;">{{ $l['desc'] }}</td>
            <td data-label="IP"><span style="font-family:monospace;font-size:.73rem;color:#94A3B8;">{{ $l['ip'] }}</span></td>
            <td data-label="Type">
              @if($l['type']==='success') <span class="bdg ba">Success</span>
              @elseif($l['type']==='danger') <span class="bdg brej">Error</span>
              @elseif($l['type']==='warning') <span class="bdg bp">Warning</span>
              @else <span class="bdg bi">Info</span>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="7" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">No log entries found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;padding:.875rem 1.25rem;border-top:1px solid #F1F5F9;background:#F8FAFC;">
      <span style="font-size:.78rem;color:#94A3B8;">Showing {{ count($logs) }} of 8,431 entries</span>
      <div style="display:flex;gap:.25rem;">
        <button class="btn btn-ghost btn-xs">‹ Prev</button>
        <button class="btn btn-navy btn-xs">1</button>
        <button class="btn btn-ghost btn-xs">2</button>
        <button class="btn btn-ghost btn-xs">3</button>
        <button class="btn btn-ghost btn-xs">Next ›</button>
      </div>
    </div>
  </div>

</div>
@endsection
