@forelse($data as $row)
<tr style="border-top:1px solid #F8FAFC;" onmouseover="this.style.background='#FAFAFA'" onmouseout="this.style.background='transparent'">
  @if($type === 'schedule')
    <td style="padding:.8rem 1rem;font-size:.8rem;font-weight:600;color:#374151;white-space:nowrap;">
      {{ \Carbon\Carbon::parse($row['event_date'])->format('M d, Y') }}<br>
      <span style="font-size:.68rem;color:#94A3B8;font-weight:400;">{{ \Carbon\Carbon::parse($row['event_date'])->format('l') }}</span>
    </td>
    <td style="padding:.8rem 1rem;font-size:.8rem;font-weight:600;color:#1E293B;">{{ $row['event_title'] }}</td>
    <td style="padding:.8rem 1rem;font-size:.8rem;color:#374151;">{{ $row['organizer_name'] ?? '—' }}</td>
    <td style="padding:.8rem 1rem;font-size:.78rem;color:#64748B;white-space:nowrap;">
      {{ date('g:i A', strtotime($row['start_time'])) }} – {{ date('g:i A', strtotime($row['end_time'])) }}
    </td>
    <td style="padding:.8rem 1rem;">
      @php $sc=['approved'=>['#D1FAE5','#065F46'],'reserved'=>['#DBEAFE','#1E40AF'],'completed'=>['#F3F4F6','#374151'],'cancelled'=>['#FEE2E2','#991B1B']]; $c=$sc[$row['status']]??['#F3F4F6','#374151']; @endphp
      <span style="display:inline-flex;font-size:.68rem;font-weight:700;padding:.2rem .6rem;border-radius:999px;background:{{ $c[0] }};color:{{ $c[1] }};">{{ ucfirst($row['status']) }}</span>
    </td>
    <td style="padding:.8rem 1rem;font-size:.78rem;color:#64748B;max-width:200px;">{{ $row['notes'] ?? '—' }}</td>
  @else
    <td style="padding:.8rem 1rem;font-size:.8rem;font-weight:600;color:#1E293B;max-width:180px;">{{ $row['event_name'] }}</td>
    <td style="padding:.8rem 1rem;font-size:.78rem;color:#64748B;">{{ $row['event_purpose'] ?? '—' }}</td>
    <td style="padding:.8rem 1rem;font-size:.8rem;color:#374151;">{{ $row['organizer'] ?? '—' }}</td>
    <td style="padding:.8rem 1rem;font-size:.78rem;white-space:nowrap;">
      @if(!empty($row['phone']))
        <a href="tel:{{ preg_replace('/\D/','', $row['phone']) }}" style="color:#065F46;text-decoration:none;font-weight:600;">{{ $row['phone'] }}</a>
      @else —
      @endif
    </td>
    <td style="padding:.8rem 1rem;font-size:.8rem;white-space:nowrap;color:#374151;">{{ \Carbon\Carbon::parse($row['event_date'])->format('M d, Y') }}</td>
    <td style="padding:.8rem 1rem;font-size:.78rem;color:#64748B;white-space:nowrap;">
      {{ date('g:i A', strtotime($row['start_time'])) }} – {{ date('g:i A', strtotime($row['end_time'])) }}
    </td>
    <td style="padding:.8rem 1rem;font-size:.8rem;text-align:center;color:#374151;">{{ $row['expected_attendees'] ?? '—' }}</td>
    <td style="padding:.8rem 1rem;">
      @php $st=['pending'=>['#FEF3C7','#92400E'],'review'=>['#EDE9FE','#5B21B6'],'approved'=>['#D1FAE5','#065F46'],'rejected'=>['#FEE2E2','#991B1B'],'cancelled'=>['#F3F4F6','#374151'],'completed'=>['#DBEAFE','#1E40AF']]; $c=$st[$row['status']]??['#F3F4F6','#374151']; @endphp
      <span style="display:inline-flex;font-size:.68rem;font-weight:700;padding:.2rem .6rem;border-radius:999px;background:{{ $c[0] }};color:{{ $c[1] }};">{{ ucfirst($row['status']) }}</span>
    </td>
    <td style="padding:.8rem 1rem;font-size:.75rem;color:#94A3B8;white-space:nowrap;">{{ \Carbon\Carbon::parse($row['created_at'])->format('M d, Y') }}</td>
  @endif
</tr>
@empty
<tr>
  <td colspan="{{ $type === 'schedule' ? 6 : 9 }}" style="text-align:center;padding:3rem;color:#94A3B8;">
    <p style="font-size:.9rem;font-weight:600;color:#64748B;">No data found for the selected period</p>
  </td>
</tr>
@endforelse
