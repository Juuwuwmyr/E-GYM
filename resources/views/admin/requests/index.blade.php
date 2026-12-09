@extends('admin.layouts.app')
@section('title','Event Requests')
@section('breadcrumb','Event Requests')
@section('content')
<div class="pgbody">

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;">
  <div>
    <h1 class="pgtitle">Event Requests</h1>
    <p class="pgsub">Review, approve, or reject gymnasium event requests submitted by organizers.</p>
  </div>
</div>

{{-- Stats — horizontal scrollable row --}}
<div style="overflow-x:auto;margin-bottom:1.25rem;padding-bottom:.25rem;">
  <div style="display:flex;gap:.75rem;min-width:max-content;">
    @foreach([
      ['Total',    $counts['total'],    '#6366F1', ''],
      ['Pending',  $counts['pending'],  '#F59E0B', 'pending'],
      ['Review',   $counts['review'],   '#8B5CF6', 'review'],
      ['Approved', $counts['approved'], '#10B981', 'approved'],
      ['Rejected', $counts['rejected'], '#EF4444', 'rejected'],
      ['Archived', $counts['archived'] ?? 0, '#64748B', 'archived'],
    ] as [$label, $val, $color, $stParam])
    <a href="{{ $stParam !== '' ? route('admin.requests.index', ['status' => $stParam]) : route('admin.requests.index') }}"
       style="background:#fff;border:1px solid {{ request('status', '') === $stParam && $stParam !== '' ? $color : '#E2E8F0' }};border-radius:.75rem;padding:.875rem 1.25rem;min-width:130px;display:flex;align-items:center;gap:.75rem;text-decoration:none;transition:border-color .15s;">
      <div style="width:32px;height:32px;border-radius:.5rem;background:{{ $color }}15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <div style="width:9px;height:9px;border-radius:50%;background:{{ $color }};"></div>
      </div>
      <div>
        <div style="font-size:1.4rem;font-weight:800;color:#0f2240;line-height:1;">{{ $val }}</div>
        <div style="font-size:.7rem;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-top:.1rem;">{{ $label }}</div>
      </div>
    </a>
    @endforeach
  </div>
</div>

{{-- Search + Filter --}}
<div style="background:#fff;border:1px solid #E2E8F0;border-radius:.875rem;padding:.75rem 1rem;margin-bottom:1.25rem;">
  <form method="GET" action="{{ route('admin.requests.index') }}" class="admin-req-filter"
        style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;">

    {{-- Search box --}}
    <div style="display:flex;align-items:center;gap:.5rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.5rem;padding:.45rem .75rem;flex:1 1 200px;min-width:0;">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="flex-shrink:0;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
      </svg>
      <input name="q" value="{{ request('q') }}"
             placeholder="Search by event name, organizer, ref #…  (press Enter)"
             style="background:transparent;border:none;outline:none;font-size:.8125rem;color:#374151;width:100%;min-width:0;font-family:Inter,sans-serif;"/>
    </div>

    {{-- Status dropdown --}}
    <select name="status" onchange="this.form.submit()"
            style="border:1px solid #E2E8F0;border-radius:.5rem;padding:.45rem .75rem;font-size:.8rem;color:#374151;outline:none;background:#fff;font-family:Inter,sans-serif;white-space:nowrap;flex-shrink:0;">
      <option value="">All Statuses</option>
      @foreach(['pending','review','approved','rejected','cancelled','rescheduled','completed'] as $s)
        <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
      @endforeach
      <option value="archived" {{ request('status')==='archived'?'selected':'' }}>Archived ({{ $counts['archived'] ?? 0 }})</option>
    </select>

    {{-- Search button --}}
    <button type="submit" style="display:none;"></button>

    {{-- Clear --}}
    @if(request('status') || request('q'))
    <a href="{{ route('admin.requests.index') }}"
       style="font-size:.8rem;color:#94A3B8;text-decoration:none;padding:.45rem .4rem;flex-shrink:0;white-space:nowrap;">
      Clear
    </a>
    @endif
  </form>
</div>

{{-- Table (desktop) + Cards (mobile) --}}
<div style="background:#fff;border:1px solid #E2E8F0;border-radius:.875rem;overflow:hidden;">

  {{-- ── DESKTOP TABLE ── --}}
  <div class="req-desktop" style="overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#F8FAFC;">
          <th style="padding:.7rem 1.25rem;"><input type="checkbox" id="chkAll" onchange="document.querySelectorAll('.rowchk').forEach(c=>c.checked=this.checked)"/></th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;white-space:nowrap;">Ref #</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Event / Purpose</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Organizer</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;white-space:nowrap;">Date</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Time</th>
          <th style="padding:.7rem 1rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Status</th>
          <th style="padding:.7rem 1.25rem;text-align:left;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($requests as $r)
        @php
          $rawPhone = trim((string) ($r['phone'] ?? ''));
          $telHref  = $rawPhone !== '' ? preg_replace('/[^0-9+]/', '', $rawPhone) : '';
        @endphp
        <tr style="border-top:1px solid #F8FAFC;transition:background .12s;" onmouseover="this.style.background='#FAFAFA'" onmouseout="this.style.background='transparent'">
          <td style="padding:.85rem 1.25rem;"><input type="checkbox" class="rowchk"/></td>
          <td style="padding:.85rem 1rem;white-space:nowrap;">
            <span style="font-family:monospace;font-size:.73rem;color:#6366F1;font-weight:700;background:#EEF2FF;padding:.2rem .5rem;border-radius:.25rem;">{{ $r['ref'] }}</span>
          </td>
          <td style="padding:.85rem 1rem;">
            <div style="font-weight:600;font-size:.8125rem;color:#1E293B;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $r['event'] }}</div>
            <div style="font-size:.7rem;color:#94A3B8;margin-top:.1rem;">{{ $r['purpose'] }}</div>
          </td>
          <td style="padding:.85rem 1rem;">
            <div style="font-size:.8rem;font-weight:500;color:#374151;">{{ $r['org'] }}</div>
            <div style="font-size:.7rem;color:#94A3B8;margin-top:.05rem;">{{ $r['contact'] }}</div>
            @if($telHref !== '')
            <a href="tel:{{ $telHref }}" class="req-call-link" title="Call {{ $rawPhone }}">{{ $rawPhone }}</a>
            @endif
          </td>
          <td style="padding:.85rem 1rem;font-size:.8rem;color:#374151;white-space:nowrap;">{{ $r['date'] }}</td>
          <td style="padding:.85rem 1rem;font-size:.78rem;color:#64748B;white-space:nowrap;">{{ $r['time'] }}</td>
          <td style="padding:.85rem 1rem;">
            @if($r['status']==='pending')
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.68rem;font-weight:700;padding:.25rem .65rem;border-radius:999px;background:#FEF3C7;color:#92400E;">
                <span style="width:5px;height:5px;border-radius:50%;background:#F59E0B;"></span>Pending
              </span>
            @elseif($r['status']==='review')
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.68rem;font-weight:700;padding:.25rem .65rem;border-radius:999px;background:#EDE9FE;color:#5B21B6;">
                <span style="width:5px;height:5px;border-radius:50%;background:#8B5CF6;"></span>For Review
              </span>
            @elseif($r['status']==='approved')
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.68rem;font-weight:700;padding:.25rem .65rem;border-radius:999px;background:#D1FAE5;color:#065F46;">
                <span style="width:5px;height:5px;border-radius:50%;background:#10B981;"></span>Approved
              </span>
            @elseif($r['status']==='rejected')
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.68rem;font-weight:700;padding:.25rem .65rem;border-radius:999px;background:#FEE2E2;color:#991B1B;">
                <span style="width:5px;height:5px;border-radius:50%;background:#EF4444;"></span>Rejected
              </span>
            @elseif($r['status']==='cancelled')
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.68rem;font-weight:700;padding:.25rem .65rem;border-radius:999px;background:#F3F4F6;color:#374151;">
                <span style="width:5px;height:5px;border-radius:50%;background:#9CA3AF;"></span>Cancelled
              </span>
            @elseif($r['status']==='rescheduled')
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.68rem;font-weight:700;padding:.25rem .65rem;border-radius:999px;background:#E0E7FF;color:#3730A3;">
                <span style="width:5px;height:5px;border-radius:50%;background:#6366F1;"></span>Rescheduled
              </span>
            @endif
          </td>
          <td style="padding:.85rem 1.25rem;">
            <div style="display:flex;gap:.35rem;align-items:center;">
              <button onclick="openModal('view_{{ $r['id'] }}')"
                      style="padding:.3rem .65rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.375rem;font-size:.73rem;font-weight:600;color:#374151;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:.3rem;"
                      onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                View
              </button>
              @if($telHref !== '')
              <a href="tel:{{ $telHref }}" class="req-call-btn" title="Call {{ $rawPhone }}">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                Call
              </a>
              @endif
              @if(in_array($r['status'], ['pending','review']))
              <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit"
                        style="padding:.3rem .65rem;background:#D1FAE5;border:1px solid #A7F3D0;border-radius:.375rem;font-size:.73rem;font-weight:600;color:#065F46;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:.3rem;"
                        onmouseover="this.style.background='#A7F3D0'" onmouseout="this.style.background='#D1FAE5'">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                  Approve
                </button>
              </form>
              <button onclick="openModal('reject_{{ $r['id'] }}')"
                      style="padding:.3rem .65rem;background:#FEE2E2;border:1px solid #FECACA;border-radius:.375rem;font-size:.73rem;font-weight:600;color:#991B1B;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:.3rem;"
                      onmouseover="this.style.background='#FECACA'" onmouseout="this.style.background='#FEE2E2'">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                Reject
              </button>
              @endif
              @if(!empty($r['is_archived']))
              <form method="POST" action="{{ route('admin.requests.restore', $r['id']) }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="req-restore-btn">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                  Restore
                </button>
              </form>
              @elseif(!in_array($r['status'], ['pending','review']))
              <form method="POST" action="{{ route('admin.requests.archive', $r['id']) }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="req-arch-btn">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                  Archive
                </button>
              </form>
              @endif
              @if(in_array($r['status'], ['approved','rejected','cancelled','completed','rescheduled']))
              <form method="POST" action="{{ route('admin.requests.destroy', $r['id']) }}" style="display:inline;"
                    onsubmit="return confirm('Permanently delete this request? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="req-del-btn">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd"/></svg>
                  Delete
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>

        {{-- Modals are rendered separately below --}}

        @empty
        <tr>
          <td colspan="8" style="text-align:center;padding:3.5rem;color:#94A3B8;">
            <svg width="44" height="44" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" style="margin:0 auto 1rem;display:block;color:#E2E8F0;">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
            <p style="font-size:.9rem;font-weight:600;color:#64748B;">
              @if(request('status'))
                No {{ ucfirst(request('status')) }} requests found
              @elseif(request('q'))
                No results for "{{ request('q') }}"
              @else
                No requests found
              @endif
            </p>
            <p style="font-size:.8rem;margin-top:.3rem;color:#94A3B8;">
              @if(request('status') || request('q'))
                <a href="{{ route('admin.requests.index') }}" style="color:#C6922A;text-decoration:none;font-weight:600;">Clear filters</a> to see all requests
              @else
                No event requests have been submitted yet
              @endif
            </p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>{{-- end desktop --}}

  {{-- ── MOBILE CARDS ── --}}
  <div class="req-mobile" style="display:none;padding:.75rem;">
    @forelse($requests as $r)
    @php
      $rawPhone = trim((string) ($r['phone'] ?? ''));
      $telHref  = $rawPhone !== '' ? preg_replace('/[^0-9+]/', '', $rawPhone) : '';
      $statusStyles = [
        'pending'   => ['bg'=>'#FEF3C7','color'=>'#92400E','dot'=>'#F59E0B','label'=>'Pending'],
        'review'    => ['bg'=>'#EDE9FE','color'=>'#5B21B6','dot'=>'#8B5CF6','label'=>'For Review'],
        'approved'  => ['bg'=>'#D1FAE5','color'=>'#065F46','dot'=>'#10B981','label'=>'Approved'],
        'rejected'  => ['bg'=>'#FEE2E2','color'=>'#991B1B','dot'=>'#EF4444','label'=>'Rejected'],
        'cancelled' => ['bg'=>'#F3F4F6','color'=>'#374151','dot'=>'#9CA3AF','label'=>'Cancelled'],
      ];
      $st = $statusStyles[$r['status']] ?? ['bg'=>'#F3F4F6','color'=>'#374151','dot'=>'#9CA3AF','label'=>ucfirst($r['status'])];
    @endphp
    <div style="background:#fff;border:1px solid #E2E8F0;border-radius:.875rem;margin-bottom:.75rem;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">

      {{-- Card header --}}
      <div style="padding:.875rem 1rem .6rem;">
        {{-- Ref + Status --}}
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.6rem;">
          <span style="font-family:monospace;font-size:.7rem;color:#6366F1;font-weight:700;background:#EEF2FF;padding:.2rem .5rem;border-radius:.25rem;">{{ $r['ref'] }}</span>
          <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.68rem;font-weight:700;padding:.2rem .65rem;border-radius:999px;background:{{ $st['bg'] }};color:{{ $st['color'] }};">
            <span style="width:5px;height:5px;border-radius:50%;background:{{ $st['dot'] }};flex-shrink:0;"></span>
            {{ $st['label'] }}
          </span>
        </div>

        {{-- Event title --}}
        <div style="font-size:.9rem;font-weight:700;color:#0f2240;line-height:1.3;margin-bottom:.2rem;">{{ $r['event'] }}</div>
        <div style="font-size:.73rem;color:#94A3B8;">{{ $r['purpose'] }}</div>
      </div>

      {{-- Info row with icons --}}
      <div style="display:flex;flex-wrap:wrap;gap:.5rem .75rem;padding:.6rem 1rem;border-top:1px solid #F8FAFC;border-bottom:1px solid #F8FAFC;background:#FAFAFA;">
        {{-- Organizer --}}
        <div style="display:flex;align-items:center;gap:.35rem;font-size:.73rem;color:#374151;">
          <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
          </svg>
          <span style="font-weight:500;">{{ $r['org'] }}</span>
        </div>
        {{-- Date --}}
        <div style="display:flex;align-items:center;gap:.35rem;font-size:.73rem;color:#374151;">
          <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
          </svg>
          <span>{{ $r['date'] }}</span>
        </div>
        {{-- Time --}}
        <div style="display:flex;align-items:center;gap:.35rem;font-size:.73rem;color:#374151;">
          <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <span>{{ $r['time'] }}</span>
        </div>
        @if($telHref !== '')
        <div style="display:flex;align-items:center;gap:.35rem;font-size:.73rem;color:#374151;">
          <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#0284C7" stroke-width="2" style="flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
          </svg>
          <span>{{ $rawPhone }}</span>
        </div>
        @endif
      </div>

      {{-- Actions --}}
      <div style="display:flex;gap:.5rem;flex-wrap:wrap;padding:.75rem 1rem;">
        <button onclick="openModal('view_{{ $r['id'] }}')"
                style="flex:1;display:flex;align-items:center;justify-content:center;gap:.4rem;padding:.5rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.5rem;font-size:.78rem;font-weight:600;color:#374151;cursor:pointer;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          Details
        </button>
        @if($telHref !== '')
        <a href="tel:{{ $telHref }}" class="req-call-btn" style="flex:1;justify-content:center;padding:.5rem;font-size:.78rem;" title="Call {{ $rawPhone }}">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
          Call
        </a>
        @endif
        @if(in_array($r['status'], ['pending','review']))
        <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}" style="flex:1;">
          @csrf @method('PATCH')
          <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:.4rem;padding:.5rem;background:#D1FAE5;border:1px solid #A7F3D0;border-radius:.5rem;font-size:.78rem;font-weight:600;color:#065F46;cursor:pointer;">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            Approve
          </button>
        </form>
        <button onclick="openModal('reject_{{ $r['id'] }}')"
                style="flex:1;display:flex;align-items:center;justify-content:center;gap:.4rem;padding:.5rem;background:#FEE2E2;border:1px solid #FECACA;border-radius:.5rem;font-size:.78rem;font-weight:600;color:#991B1B;cursor:pointer;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          Reject
        </button>
        @endif
        @if(!empty($r['is_archived']))
        <form method="POST" action="{{ route('admin.requests.restore', $r['id']) }}" style="flex:1;">
          @csrf @method('PATCH')
          <button type="submit" class="req-restore-btn" style="width:100%;justify-content:center;padding:.5rem;font-size:.78rem;border-radius:.5rem;">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
            Restore
          </button>
        </form>
        @elseif(!in_array($r['status'], ['pending','review']))
        <form method="POST" action="{{ route('admin.requests.archive', $r['id']) }}" style="flex:1;">
          @csrf @method('PATCH')
          <button type="submit" class="req-arch-btn" style="width:100%;justify-content:center;padding:.5rem;font-size:.78rem;border-radius:.5rem;">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
            Archive
          </button>
        </form>
        @endif
        @if(in_array($r['status'], ['approved','rejected','cancelled','completed','rescheduled']))
        <form method="POST" action="{{ route('admin.requests.destroy', $r['id']) }}" style="flex:1;"
              onsubmit="return confirm('Permanently delete this request? This cannot be undone.')">
          @csrf @method('DELETE')
          <button type="submit" class="req-del-btn" style="width:100%;justify-content:center;padding:.5rem;font-size:.78rem;border-radius:.5rem;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd"/></svg>
            Delete
          </button>
        </form>
        @endif
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem;color:#94A3B8;">
      <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" style="margin:0 auto 1rem;display:block;color:#E2E8F0;"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
      <p style="font-size:.9rem;font-weight:600;color:#64748B;">
        @if(request('status'))
          No {{ ucfirst(request('status')) }} requests found
        @elseif(request('q'))
          No results for "{{ request('q') }}"
        @else
          No requests found
        @endif
      </p>
      @if(request('status') || request('q'))
      <a href="{{ route('admin.requests.index') }}" style="font-size:.8rem;color:#C6922A;text-decoration:none;font-weight:600;display:inline-block;margin-top:.5rem;">Clear filters</a>
      @endif
    </div>
    @endforelse
  </div>{{-- end mobile --}}

  {{-- Footer --}}
  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;padding:.875rem 1.25rem;border-top:1px solid #F1F5F9;background:#F8FAFC;">
    <span style="font-size:.78rem;color:#94A3B8;">Showing {{ count($requests) }} of {{ $counts['total'] }} requests</span>
    <div style="display:flex;gap:.25rem;">
      <button class="btn btn-ghost btn-xs">‹ Prev</button>
      <button class="btn btn-navy btn-xs">1</button>
      <button class="btn btn-ghost btn-xs">Next ›</button>
    </div>
  </div>
</div>

<style>
.req-call-link{display:inline-block;font-size:.7rem;font-weight:600;color:#0284C7;text-decoration:none;margin-top:.12rem;}
.req-call-link:hover{text-decoration:underline;}
.req-call-btn{padding:.3rem .65rem;background:#E0F2FE;border:1px solid #BAE6FD;border-radius:.375rem;font-size:.73rem;font-weight:600;color:#0369A1;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:.3rem;text-decoration:none;}
.req-call-btn:hover{background:#BAE6FD;}
.req-call-modal-btn{padding:.5rem .95rem;background:#0284C7;color:#fff;border:none;border-radius:.375rem;font-size:.8rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:.35rem;text-decoration:none;}
.req-call-modal-btn:hover{background:#0369A1;}
.req-del-btn{padding:.3rem .65rem;background:#FEE2E2;border:1px solid #FECACA;border-radius:.375rem;font-size:.73rem;font-weight:600;color:#991B1B;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:.3rem;font-family:'Inter',sans-serif;}
.req-del-btn:hover{background:#FECACA;}
.req-arch-btn{padding:.3rem .65rem;background:#FEF3C7;border:1px solid #FDE68A;border-radius:.375rem;font-size:.73rem;font-weight:600;color:#92400E;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:.3rem;font-family:'Inter',sans-serif;}
.req-arch-btn:hover{background:#FDE68A;}
.req-restore-btn{padding:.3rem .65rem;background:#D1FAE5;border:1px solid #A7F3D0;border-radius:.375rem;font-size:.73rem;font-weight:600;color:#065F46;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:.3rem;font-family:'Inter',sans-serif;}
.req-restore-btn:hover{background:#A7F3D0;}
html[data-theme="dark"] .req-call-link{color:#38BDF8;}
html[data-theme="dark"] .req-call-btn{background:rgba(14,165,233,.16);border-color:rgba(56,189,248,.35);color:#7DD3FC;}
html[data-theme="dark"] .req-call-btn:hover{background:rgba(14,165,233,.28);}
html[data-theme="dark"] .req-del-btn{background:rgba(239,68,68,.16);border-color:rgba(248,113,113,.35);color:#FCA5A5;}
html[data-theme="dark"] .req-del-btn:hover{background:rgba(239,68,68,.28);}
html[data-theme="dark"] .req-arch-btn{background:rgba(245,158,11,.16);border-color:rgba(251,191,36,.35);color:#FCD34D;}
html[data-theme="dark"] .req-arch-btn:hover{background:rgba(245,158,11,.28);}
html[data-theme="dark"] .req-restore-btn{background:rgba(16,185,129,.16);border-color:rgba(52,211,153,.35);color:#6EE7B7;}
html[data-theme="dark"] .req-restore-btn:hover{background:rgba(16,185,129,.28);}
@media(max-width:768px){
  .req-desktop{display:none!important;}
  .req-mobile{display:block!important;}
}
@media(max-width:520px){
  .admin-req-detail-grid{grid-template-columns:1fr!important;}
  .admin-req-filter select,
  .admin-req-filter button{flex:1 1 auto;}
}
</style>

{{-- ══ MODALS — outside table, inside section so they work on both desktop and mobile ══ --}}
@foreach($requests as $r)
@php
  $rawPhone = trim((string) ($r['phone'] ?? ''));
  $telHref  = $rawPhone !== '' ? preg_replace('/[^0-9+]/', '', $rawPhone) : '';
@endphp

<div id="view_{{ $r['id'] }}" class="mback hidden">
  <div class="mbox" style="max-width:580px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">{{ $r['event'] }}</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.15rem;">{{ $r['ref'] }}</div>
      </div>
      <button onclick="closeModal('view_{{ $r['id'] }}')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.3rem;line-height:1;width:28px;height:28px;border-radius:.375rem;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody">
      <div style="background:{{ $r['status']==='approved'?'#D1FAE5':($r['status']==='rejected'?'#FEE2E2':'#FEF3C7') }};border-radius:.5rem;padding:.65rem 1rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:.5rem;">
        <div style="width:8px;height:8px;border-radius:50%;background:{{ $r['status']==='approved'?'#10B981':($r['status']==='rejected'?'#EF4444':'#F59E0B') }};"></div>
        <span style="font-size:.8rem;font-weight:700;color:{{ $r['status']==='approved'?'#065F46':($r['status']==='rejected'?'#991B1B':'#92400E') }};">Status: {{ ucfirst($r['status']) }}</span>
      </div>
      <div class="admin-req-detail-grid" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem 1.5rem;">
        @foreach([
          ['Reference #', $r['ref']],
          ['Purpose / Type', $r['purpose']],
          ['Requesting Organization', $r['org']],
          ['Contact Person', $r['contact']],
          ['Contact Number', $rawPhone !== '' ? $rawPhone : '—'],
          ['Requested Date', $r['date']],
          ['Time', $r['time']],
          ['Expected Attendance', $r['attendance']],
          ['Date Submitted', $r['submitted']],
        ] as $fd)
        <div>
          <div style="font-size:.68rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem;">{{ $fd[0] }}</div>
          <div style="font-size:.875rem;font-weight:500;color:#1E293B;">{{ $fd[1] }}</div>
        </div>
        @endforeach
        @if(!empty($r['notes']) && $r['notes'] !== '—')
        <div style="grid-column:1/-1;">
          <div style="font-size:.68rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem;">Notes</div>
          <div style="font-size:.875rem;color:#374151;line-height:1.6;background:#F8FAFC;border-radius:.5rem;padding:.75rem 1rem;">{{ $r['notes'] }}</div>
        </div>
        @endif
        @if(!empty($r['admin_remarks']))
        <div style="grid-column:1/-1;">
          <div style="font-size:.68rem;font-weight:700;color:#065F46;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem;">Admin Remarks</div>
          <div style="font-size:.875rem;color:#374151;background:#D1FAE5;border-radius:.5rem;padding:.75rem 1rem;">{{ $r['admin_remarks'] }}</div>
        </div>
        @endif
        @if(!empty($r['rejection_reason']))
        <div style="grid-column:1/-1;">
          <div style="font-size:.68rem;font-weight:700;color:#991B1B;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem;">Rejection Reason</div>
          <div style="font-size:.875rem;color:#991B1B;background:#FEE2E2;border-radius:.5rem;padding:.75rem 1rem;">{{ $r['rejection_reason'] }}</div>
        </div>
        @endif
      </div>
    </div>
    <div class="mfoot">
      @if($telHref !== '')
      <a href="tel:{{ $telHref }}" class="req-call-modal-btn">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
        Call {{ $rawPhone }}
      </a>
      @endif
      @if(in_array($r['status'], ['pending','review']))
      <form method="POST" action="{{ route('admin.requests.approve', $r['id']) }}">
        @csrf @method('PATCH')
        <button type="submit" style="padding:.5rem 1rem;background:#059669;color:#fff;border:none;border-radius:.375rem;font-size:.8rem;font-weight:600;cursor:pointer;">&#10003; Approve</button>
      </form>
      <button onclick="closeModal('view_{{ $r['id'] }}');openModal('reject_{{ $r['id'] }}')"
              style="padding:.5rem 1rem;background:#DC2626;color:#fff;border:none;border-radius:.375rem;font-size:.8rem;font-weight:600;cursor:pointer;">&#10005; Reject</button>
      @endif
      <button onclick="closeModal('view_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Close</button>
    </div>
  </div>
</div>

<div id="reject_{{ $r['id'] }}" class="mback hidden">
  <div class="mbox" style="max-width:440px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#DC2626;">Reject Request</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">{{ $r['ref'] }} — {{ $r['event'] }}</div>
      </div>
      <button onclick="closeModal('reject_{{ $r['id'] }}')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.3rem;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.requests.reject', $r['id']) }}">
      @csrf @method('PATCH')
      <div class="mbody">
        <label class="fl">Reason for Rejection <span style="color:#EF4444;">*</span></label>
        <select name="reason" class="fi" required style="margin-bottom:.875rem;">
          <option value="">Select a reason...</option>
          <option>Schedule conflict with existing event</option>
          <option>Incomplete application requirements</option>
          <option>Gymnasium unavailable on requested date</option>
          <option>Request does not meet MGSO guidelines</option>
          <option>Other — see remarks below</option>
        </select>
        <label class="fl">Additional Remarks</label>
        <textarea name="remarks" class="fi" rows="3" placeholder="Optional additional remarks..."></textarea>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('reject_{{ $r['id'] }}')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" style="padding:.5rem 1rem;background:#DC2626;color:#fff;border:none;border-radius:.375rem;font-size:.8rem;font-weight:600;cursor:pointer;">Confirm Rejection</button>
      </div>
    </form>
  </div>
</div>

@endforeach

</div>{{-- end pgbody --}}
@endsection
