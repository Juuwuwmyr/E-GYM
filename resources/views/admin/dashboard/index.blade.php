@extends('admin.layouts.app')
@section('title','Dashboard')
@section('breadcrumb','Dashboard')
@section('content')
<div class="pgbody">

  <!-- Header -->
  <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
    <div>
      <h1 class="pgtitle">Dashboard</h1>
      <p class="pgsub">Welcome back, Admin. Here's what's happening at Mena G. Valencia Gymnasium.</p>
    </div>
    <a href="{{ route('admin.requests.index') }}" class="btn btn-navy" style="flex-shrink:0;">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      New Request
    </a>
  </div>

  <!-- Stat Cards -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;">

    <div class="sc">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:.75rem;">
        <div style="width:36px;height:36px;border-radius:.5rem;background:#EFF6FF;display:flex;align-items:center;justify-content:center;">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#3B82F6" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
        <span style="font-size:.68rem;font-weight:700;background:#EFF6FF;color:#1D4ED8;padding:.15rem .5rem;border-radius:999px;">All time</span>
      </div>
      <div style="font-size:1.75rem;font-weight:800;color:#0f2240;line-height:1;">{{ $stats['total'] }}</div>
      <div style="font-size:.75rem;color:#94A3B8;margin-top:.25rem;font-weight:500;">Total Requests</div>
    </div>

    <div class="sc">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:.75rem;">
        <div style="width:36px;height:36px;border-radius:.5rem;background:#FFFBEB;display:flex;align-items:center;justify-content:center;">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#F59E0B" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <span style="font-size:.68rem;font-weight:700;background:#FEF3C7;color:#92400E;padding:.15rem .5rem;border-radius:999px;">Needs action</span>
      </div>
      <div style="font-size:1.75rem;font-weight:800;color:#0f2240;line-height:1;">{{ $stats['pending'] }}</div>
      <div style="font-size:.75rem;color:#94A3B8;margin-top:.25rem;font-weight:500;">Pending Review</div>
    </div>

    <div class="sc">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:.75rem;">
        <div style="width:36px;height:36px;border-radius:.5rem;background:#F0FDF4;display:flex;align-items:center;justify-content:center;">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#10B981" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <span style="font-size:.68rem;font-weight:700;background:#D1FAE5;color:#065F46;padding:.15rem .5rem;border-radius:999px;">This month</span>
      </div>
      <div style="font-size:1.75rem;font-weight:800;color:#0f2240;line-height:1;">{{ $stats['approved'] }}</div>
      <div style="font-size:.75rem;color:#94A3B8;margin-top:.25rem;font-weight:500;">Approved</div>
    </div>

    <div class="sc">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:.75rem;">
        <div style="width:36px;height:36px;border-radius:.5rem;background:#F8FAFC;display:flex;align-items:center;justify-content:center;">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#64748B" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
        </div>
        <span style="font-size:.68rem;font-weight:700;background:#F1F5F9;color:#475569;padding:.15rem .5rem;border-radius:999px;">{{ now()->format('M Y') }}</span>
      </div>
      <div style="font-size:1.75rem;font-weight:800;color:#0f2240;line-height:1;">{{ $stats['scheduled'] }}</div>
      <div style="font-size:.75rem;color:#94A3B8;margin-top:.25rem;font-weight:500;">Scheduled Events</div>
    </div>

  </div>

  <!-- Main Grid -->
  <div style="display:grid;grid-template-columns:1fr 340px;gap:1.25rem;">

    <!-- Recent Requests Table -->
    <div class="card">
      <div class="ch">
        <div>
          <div class="ct">Recent Event Requests</div>
          <div class="cs">Latest submissions requiring attention</div>
        </div>
        <a href="{{ route('admin.requests.index') }}" class="btn btn-ghost btn-sm">View All →</a>
      </div>
      <div style="overflow-x:auto;">
        <table class="tbl">
          <thead><tr>
            <th>Ref #</th><th>Event</th><th>Organizer</th><th>Date</th><th>Status</th><th>Action</th>
          </tr></thead>
          <tbody>
            @foreach($recent as $r)
            <tr>
              <td><span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:600;">{{ $r['ref'] }}</span></td>
              <td>
                <div style="font-weight:600;font-size:.8125rem;color:#1E293B;">{{ $r['event'] }}</div>
                <div style="font-size:.7rem;color:#94A3B8;">{{ $r['purpose'] }}</div>
              </td>
              <td style="font-size:.8rem;color:#374151;">{{ $r['org'] }}</td>
              <td style="font-size:.8rem;color:#374151;white-space:nowrap;">{{ $r['date'] }}</td>
              <td>
                @if($r['status']==='pending')   <span class="bdg bp">Pending</span>
                @elseif($r['status']==='approved') <span class="bdg ba">Approved</span>
                @elseif($r['status']==='review')   <span class="bdg br">For Review</span>
                @elseif($r['status']==='rejected') <span class="bdg brej">Rejected</span>
                @endif
              </td>
              <td>
                <a href="{{ route('admin.requests.index') }}" class="btn btn-ghost btn-xs">View</a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- Right Column -->
    <div style="display:flex;flex-direction:column;gap:1.25rem;">

      <!-- Upcoming Events -->
      <div class="card">
        <div class="ch">
          <div class="ct">Upcoming Events</div>
          <a href="{{ route('admin.schedule.index') }}" class="btn btn-ghost btn-xs">Calendar</a>
        </div>
        <div>
          @foreach($upcoming as $u)
          <div style="display:flex;align-items:center;gap:.75rem;padding:.7rem 1.25rem;border-bottom:1px solid #F8FAFC;">
            <div style="text-align:center;min-width:32px;">
              <div style="font-size:1.1rem;font-weight:800;color:#0f2240;line-height:1;">{{ $u['day'] }}</div>
              <div style="font-size:.6rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">{{ $u['mon'] }}</div>
            </div>
            <div style="width:3px;height:32px;border-radius:2px;background:{{ $u['color'] }};flex-shrink:0;"></div>
            <div>
              <div style="font-size:.8125rem;font-weight:600;color:#1E293B;">{{ $u['title'] }}</div>
              <div style="font-size:.7rem;color:#94A3B8;">{{ $u['time'] }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card">
        <div class="ch"><div class="ct">Quick Actions</div></div>
        <div style="padding:.75rem;display:grid;grid-template-columns:1fr 1fr;gap:.5rem;">
          @foreach([
            [route('admin.requests.index'),'#EFF6FF','#3B82F6','M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z','Review Requests'],
            [route('admin.schedule.index'),'#FFFBEB','#F59E0B','M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5','Manage Schedule'],
            [route('admin.logs.index'),'#F0FDF4','#10B981','M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z','View Logs'],
            [route('admin.settings.index'),'#F8FAFC','#64748B','M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z M15 12a3 3 0 11-6 0 3 3 0 016 0z','Settings'],
          ] as $qa)
          <a href="{{ $qa[0] }}" style="display:flex;flex-direction:column;align-items:center;gap:.4rem;padding:.75rem .5rem;border-radius:.5rem;background:{{ $qa[1] }};text-decoration:none;border:1px solid transparent;transition:all .15s;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="{{ $qa[2] }}" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $qa[3] }}"/></svg>
            <span style="font-size:.7rem;font-weight:600;color:#374151;text-align:center;">{{ $qa[4] }}</span>
          </a>
          @endforeach
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
