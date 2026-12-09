<tr style="background:#F8FAFC;">
  @if($type === 'schedule')
    @foreach(['Date','Event Title','Organizer','Time','Status','Notes'] as $h)
    <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;white-space:nowrap;">{{ $h }}</th>
    @endforeach
  @else
    @foreach(['Event Name','Purpose','Organizer','Phone','Date','Time','Attendees','Status','Submitted'] as $h)
    <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;white-space:nowrap;">{{ $h }}</th>
    @endforeach
  @endif
</tr>
