@forelse($data as $row)
@php
  $statusMap = [
    'pending'   => ['bg'=>'#FEF3C7','color'=>'#92400E','dot'=>'#F59E0B','label'=>'Pending'],
    'review'    => ['bg'=>'#EDE9FE','color'=>'#5B21B6','dot'=>'#8B5CF6','label'=>'For Review'],
    'approved'  => ['bg'=>'#D1FAE5','color'=>'#065F46','dot'=>'#10B981','label'=>'Approved'],
    'rejected'  => ['bg'=>'#FEE2E2','color'=>'#991B1B','dot'=>'#EF4444','label'=>'Rejected'],
    'cancelled' => ['bg'=>'#F3F4F6','color'=>'#374151','dot'=>'#9CA3AF','label'=>'Cancelled'],
    'completed' => ['bg'=>'#DBEAFE','color'=>'#1E40AF','dot'=>'#3B82F6','label'=>'Completed'],
    'reserved'  => ['bg'=>'#DBEAFE','color'=>'#1E40AF','dot'=>'#3B82F6','label'=>'Reserved'],
  ];
  $st = $statusMap[$row['status'] ?? ''] ?? ['bg'=>'#F3F4F6','color'=>'#374151','dot'=>'#9CA3AF','label'=>ucfirst($row['status'] ?? 'Unknown')];
@endphp

<div class="rpt-mob-card">
  @if($type === 'schedule')
    <div class="rpt-mob-head">
      <div class="rpt-mob-top">
        <span class="rpt-date-chip">
          {{ \Carbon\Carbon::parse($row['event_date'])->format('M d, Y') }}
          <span class="rpt-date-day">({{ \Carbon\Carbon::parse($row['event_date'])->format('D') }})</span>
        </span>
        <span class="rpt-status-pill" style="background:{{ $st['bg'] }};color:{{ $st['color'] }};">
          <span class="rpt-status-dot" style="background:{{ $st['dot'] }};"></span>
          {{ $st['label'] }}
        </span>
      </div>
      <div class="rpt-mob-title">{{ $row['event_title'] }}</div>
    </div>

    <div class="rpt-mob-meta">
      <div class="rpt-mob-meta-item">
        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
        <span>{{ $row['organizer_name'] ?: '—' }}</span>
      </div>
      <div class="rpt-mob-meta-item">
        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ date('g:i A', strtotime($row['start_time'])) }} – {{ date('g:i A', strtotime($row['end_time'])) }}</span>
      </div>
    </div>

    @if(!empty($row['notes']))
    <div class="rpt-mob-notes">{{ $row['notes'] }}</div>
    @endif
  @else
    @php
      $rawPhone = trim((string) ($row['phone'] ?? ''));
      $telHref  = $rawPhone !== '' ? preg_replace('/[^0-9+]/', '', $rawPhone) : '';
    @endphp
    <div class="rpt-mob-head">
      <div class="rpt-mob-top">
        <span class="rpt-ref-pill">{{ $row['reference_number'] }}</span>
        <span class="rpt-status-pill" style="background:{{ $st['bg'] }};color:{{ $st['color'] }};">
          <span class="rpt-status-dot" style="background:{{ $st['dot'] }};"></span>
          {{ $st['label'] }}
        </span>
      </div>
      <div class="rpt-mob-title">{{ $row['event_name'] }}</div>
      <div class="rpt-mob-sub">{{ $row['event_purpose'] ?? '—' }}</div>
    </div>

    <div class="rpt-mob-meta">
      <div class="rpt-mob-meta-item">
        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
        <span style="font-weight:600;">{{ $row['organizer'] ?? '—' }}</span>
      </div>
      <div class="rpt-mob-meta-item">
        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
        <span>{{ \Carbon\Carbon::parse($row['event_date'])->format('M d, Y') }}</span>
      </div>
      <div class="rpt-mob-meta-item">
        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ date('g:i A', strtotime($row['start_time'])) }} – {{ date('g:i A', strtotime($row['end_time'])) }}</span>
      </div>
      @if(!empty($row['expected_attendees']))
      <div class="rpt-mob-meta-item">
        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
        <span>{{ $row['expected_attendees'] }} attendees</span>
      </div>
      @endif
    </div>

    <div class="rpt-mob-foot">
      <span class="rpt-mob-submitted">Submitted {{ \Carbon\Carbon::parse($row['created_at'])->format('M d, Y') }}</span>
      @if($telHref !== '')
      <a href="tel:{{ $telHref }}" class="rpt-call-btn" title="Call {{ $rawPhone }}">
        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
        {{ $rawPhone }}
      </a>
      @endif
    </div>
  @endif
</div>
@empty
<div class="rpt-mob-empty">
  <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2" style="margin:0 auto .75rem;display:block;color:#CBD5E1;"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
  <p style="font-size:.875rem;font-weight:600;color:#64748B;">No data found for the selected period</p>
  <p style="font-size:.76rem;color:#94A3B8;margin-top:.2rem;">Try changing the report type, date range, or status filter.</p>
</div>
@endforelse
