@extends('admin.layouts.app')
@section('title','Activity Logs')
@section('breadcrumb','Activity Logs')
@section('content')
<div class="pgbody">

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
  <div>
    <h1 class="pgtitle">Activity Logs</h1>
    <p class="pgsub">Complete audit trail of all system actions and events.</p>
  </div>
  <div class="logs-header-btns" style="display:flex;gap:.5rem;">
    <a href="{{ route('admin.logs.export') }}"
       style="display:inline-flex;align-items:center;gap:.4rem;padding:.5rem 1rem;background:#fff;border:1px solid #E2E8F0;border-radius:.5rem;font-size:.8rem;font-weight:600;color:#374151;text-decoration:none;transition:all .15s;"
       onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='#fff'">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
      Export CSV
    </a>
    <form method="POST" action="{{ route('admin.logs.clear') }}" onsubmit="return confirm('Clear logs older than 30 days?')">
      @csrf @method('DELETE')
      <button type="submit" style="display:inline-flex;align-items:center;gap:.4rem;padding:.5rem 1rem;background:#FEE2E2;border:1px solid #FECACA;border-radius:.5rem;font-size:.8rem;font-weight:600;color:#991B1B;cursor:pointer;transition:all .15s;"
              onmouseover="this.style.background='#FECACA'" onmouseout="this.style.background='#FEE2E2'">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
        Clear Old Logs
      </button>
    </form>
  </div>
</div>

{{-- Stats — horizontal scrollable row --}}
<div style="overflow-x:auto;margin-bottom:1.5rem;padding-bottom:.25rem;">
  <div style="display:flex;gap:.75rem;min-width:max-content;">
    @foreach([
      ['Today',      $stats['today'],  '#6366F1'],
      ['This Week',  $stats['week'],   '#10B981'],
      ['This Month', $stats['month'],  '#F59E0B'],
      ['All Time',   $stats['total'],  '#3B82F6'],
    ] as [$label, $val, $color])
    <div style="background:#fff;border:1px solid #E2E8F0;border-radius:.875rem;padding:.875rem 1.25rem;min-width:150px;display:flex;align-items:center;gap:.875rem;">
      <div style="width:34px;height:34px;border-radius:.5rem;background:{{ $color }}15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <div style="width:9px;height:9px;border-radius:50%;background:{{ $color }};"></div>
      </div>
      <div>
        <div style="font-size:1.4rem;font-weight:800;color:#0f2240;line-height:1;">{{ number_format($val) }}</div>
        <div style="font-size:.7rem;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-top:.1rem;">{{ $label }}</div>
      </div>
    </div>
    @endforeach
  </div>
</div>

{{-- Filters --}}
<div style="background:#fff;border:1px solid #E2E8F0;border-radius:.875rem;padding:1rem 1.25rem;margin-bottom:1.25rem;">
  <form method="GET" action="{{ route('admin.logs.index') }}" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
    {{-- Search --}}
    <div style="display:flex;align-items:center;gap:.5rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.5rem;padding:.45rem .75rem;flex:1 1 180px;min-width:0;">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
      <input name="q" value="{{ request('q') }}" placeholder="Search actions, descriptions, users…"
             style="background:transparent;border:none;outline:none;font-size:.8125rem;color:#374151;width:100%;font-family:Inter,sans-serif;"/>
    </div>
    {{-- Type filter --}}
    <select name="type" onchange="this.form.submit()" style="border:1px solid #E2E8F0;border-radius:.5rem;padding:.45rem .75rem;font-size:.8rem;color:#374151;outline:none;background:#fff;font-family:Inter,sans-serif;">
      <option value="">All Types</option>
      @foreach(['info'=>'Info','success'=>'Success','warning'=>'Warning','danger'=>'Error/Danger'] as $val=>$lbl)
      <option value="{{ $val }}" {{ request('type')===$val?'selected':'' }}>{{ $lbl }}</option>
      @endforeach
    </select>
    <button type="submit" style="padding:.45rem 1rem;background:#0f2240;color:#fff;border:none;border-radius:.5rem;font-size:.8rem;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;">Search</button>
    @if(request('q') || request('type') || request('action'))
    <a href="{{ route('admin.logs.index') }}" style="font-size:.8rem;color:#94A3B8;text-decoration:none;padding:.45rem .75rem;">Clear</a>
    @endif
  </form>
</div>

{{-- Table --}}
<div style="background:#fff;border:1px solid #E2E8F0;border-radius:.875rem;overflow:hidden;">
  <div style="overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#F8FAFC;">
          <th style="padding:.7rem 1.25rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;white-space:nowrap;">Time</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">User</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Action</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Description</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;white-space:nowrap;">IP Address</th>
          <th style="padding:.7rem 1.25rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Type</th>
        </tr>
      </thead>
      <tbody>
        @forelse($logs as $log)
        <tr style="border-top:1px solid #F8FAFC;transition:background .12s;" onmouseover="this.style.background='#FAFAFA'" onmouseout="this.style.background='transparent'">
          <td style="padding:.8rem 1.25rem;white-space:nowrap;">
            <div style="font-size:.8rem;font-weight:600;color:#374151;">{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y') }}</div>
            <div style="font-size:.7rem;color:#94A3B8;margin-top:.05rem;">{{ \Carbon\Carbon::parse($log->created_at)->format('g:i A') }}</div>
          </td>
          <td style="padding:.8rem 1rem;">
            <div style="display:flex;align-items:center;gap:.5rem;">
              <div style="width:28px;height:28px;border-radius:50%;background:{{ $log->actor_type==='admin'?'#EEF2FF':'#D1FAE5' }};color:{{ $log->actor_type==='admin'?'#6366F1':'#065F46' }};font-size:.65rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                {{ strtoupper(substr($log->actor_name ?? '?', 0, 2)) }}
              </div>
              <div>
                <div style="font-size:.8rem;font-weight:600;color:#1E293B;">{{ $log->actor_name ?? '—' }}</div>
                <div style="font-size:.68rem;color:#94A3B8;">{{ ucfirst($log->actor_type) }}</div>
              </div>
            </div>
          </td>
          <td style="padding:.8rem 1rem;">
            <span style="font-size:.78rem;font-weight:600;color:#0f2240;">{{ $log->action }}</span>
            @if($log->module)
            <div style="font-size:.68rem;color:#94A3B8;margin-top:.1rem;">{{ $log->module }}</div>
            @endif
          </td>
          <td style="padding:.8rem 1rem;max-width:280px;">
            <div style="font-size:.78rem;color:#374151;line-height:1.5;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
              {{ $log->description }}
            </div>
          </td>
          <td style="padding:.8rem 1rem;font-size:.78rem;color:#64748B;white-space:nowrap;font-family:monospace;">
            {{ $log->ip_address ?? '—' }}
          </td>
          <td style="padding:.8rem 1.25rem;">
            @php
              $badges = [
                'success' => ['#D1FAE5','#065F46','✓'],
                'danger'  => ['#FEE2E2','#991B1B','✕'],
                'warning' => ['#FEF3C7','#92400E','!'],
                'info'    => ['#EFF6FF','#1D4ED8','i'],
              ];
              $b = $badges[$log->log_type] ?? $badges['info'];
            @endphp
            <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.68rem;font-weight:700;padding:.25rem .65rem;border-radius:999px;background:{{ $b[0] }};color:{{ $b[1] }};">
              {{ ucfirst($log->log_type) }}
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;padding:3rem;color:#94A3B8;">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" style="margin:0 auto 1rem;display:block;color:#E2E8F0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
            <p style="font-size:.875rem;font-weight:500;">No logs found</p>
            <p style="font-size:.8rem;margin-top:.25rem;">Try adjusting your search filters</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{-- Footer --}}
  <div style="display:flex;align-items:center;justify-content:space-between;padding:.875rem 1.25rem;border-top:1px solid #F1F5F9;background:#F8FAFC;">
    <span style="font-size:.78rem;color:#94A3B8;">Showing {{ $logs->count() }} of {{ number_format($stats['total']) }} total logs</span>
    <span style="font-size:.72rem;color:#94A3B8;">Last updated: {{ now()->format('g:i A') }}</span>
  </div>
</div>

</div>
@endsection
