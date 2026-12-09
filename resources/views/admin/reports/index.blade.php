@extends('admin.layouts.app')
@section('title','Reports')
@section('breadcrumb','Reports')
@section('content')

<style>
.rpt-header {
  display: flex; align-items: flex-start; justify-content: space-between;
  gap: 1rem; margin-bottom: 1.35rem; flex-wrap: wrap;
}
.rpt-export-wrap { position: relative; flex-shrink: 0; }
.rpt-export-drop {
  display: none; position: absolute; right: 0; top: calc(100% + 6px);
  background: #fff; border: 1px solid #E2E8F0; border-radius: .75rem;
  box-shadow: 0 10px 28px rgba(15,23,42,.14); min-width: 190px;
  padding: .35rem; z-index: 50;
}
.rpt-export-item {
  display: flex; align-items: center; gap: .55rem; width: 100%;
  padding: .55rem .8rem; border-radius: .5rem; font-size: .8rem; font-weight: 600;
  color: #374151; background: transparent; border: none; text-decoration: none;
  cursor: pointer; font-family: 'Inter', sans-serif; transition: background .12s;
  text-align: left;
}
.rpt-export-item:hover { background: #F1F5F9; }
.rpt-export-sep { height: 1px; background: #F1F5F9; margin: .25rem 0; }

/* Filter Card (collapsible toggle matching Schedule panels) */
.rpt-filter-card {
  background: #fff; border: 1px solid #E2E8F0; border-radius: .875rem;
  margin-bottom: 1.15rem; overflow: hidden;
  box-shadow: 0 1px 3px rgba(15,23,42,.03);
}
.rpt-filter-head {
  display: flex; align-items: center; justify-content: space-between; gap: .75rem;
  padding: .85rem 1.15rem; cursor: pointer; user-select: none;
  -webkit-tap-highlight-color: transparent;
}
.rpt-filter-head-l { display: flex; align-items: center; gap: .55rem; min-width: 0; flex-wrap: wrap; }
.rpt-filter-title { font-size: .85rem; font-weight: 700; color: #0f2240; }
.rpt-filter-chip {
  font-size: .68rem; font-weight: 600; color: #64748B; background: #F1F5F9;
  padding: .18rem .55rem; border-radius: 999px; white-space: nowrap;
  max-width: 100%; overflow: hidden; text-overflow: ellipsis;
}
.rpt-filter-body {
  padding: 1rem 1.15rem; border-top: 1px solid #F1F5F9;
}
.rpt-filter-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
  gap: .75rem;
  align-items: end;
}
.rpt-filter-field { min-width: 0; }
.rpt-filter-field .fl {
  font-size: .7rem; font-weight: 700; text-transform: uppercase;
  letter-spacing: .06em; color: #64748B; margin-bottom: .35rem;
}
.rpt-filter-field .fi {
  padding: .52rem .75rem; font-size: .8125rem; border-radius: .55rem; background: #fff;
}
.rpt-gen-btn { height: 39px; padding: 0 1.25rem; border-radius: .55rem; }

/* Stats strip */
.rpt-stats-scroll {
  overflow-x: auto; margin-bottom: 1.15rem; padding-bottom: .25rem;
  -webkit-overflow-scrolling: touch; scrollbar-width: none;
}
.rpt-stats-scroll::-webkit-scrollbar { display: none; }
.rpt-stats-row { display: flex; gap: .7rem; min-width: max-content; }
.rpt-stat-card {
  background: #fff; border: 1px solid #E2E8F0; border-radius: .875rem;
  padding: .85rem 1.05rem; min-width: 124px;
  display: flex; align-items: center; gap: .65rem;
  box-shadow: 0 1px 3px rgba(15,23,42,.03);
}
.rpt-stat-ico {
  width: 32px; height: 32px; border-radius: .5rem;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.rpt-stat-num { font-size: 1.35rem; font-weight: 800; color: #0f2240; line-height: 1; }
.rpt-stat-lbl { font-size: .66rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .06em; margin-top: .15rem; }

/* Meta text */
.rpt-meta { font-size: .8rem; color: #64748B; margin-bottom: .875rem; line-height: 1.5; }
.rpt-meta strong, #metaCount { color: #1E293B; }

/* Table Card */
.rpt-table-wrap {
  background: #fff; border: 1px solid #E2E8F0; border-radius: .875rem;
  overflow: hidden; box-shadow: 0 1px 3px rgba(15,23,42,.03);
}
.rpt-mobile { display: none; padding: .75rem; flex-direction: column; gap: .7rem; }
.rpt-footer-row {
  padding: .8rem 1.25rem; border-top: 1px solid #F1F5F9; background: #F8FAFC;
  display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .5rem;
}

/* Mobile Report Cards (matches Admin Requests & Accounts cards) */
.rpt-mob-card {
  background: #fff; border: 1px solid #E2E8F0; border-radius: .875rem;
  overflow: hidden; box-shadow: 0 1px 4px rgba(15,23,42,.04);
}
.rpt-mob-head { padding: .85rem 1rem .65rem; }
.rpt-mob-top {
  display: flex; align-items: center; justify-content: space-between;
  gap: .5rem; flex-wrap: wrap; margin-bottom: .5rem;
}
.rpt-ref-pill {
  font-family: monospace; font-size: .7rem; color: #6366F1; font-weight: 700;
  background: #EEF2FF; padding: .2rem .55rem; border-radius: .3rem;
}
.rpt-date-chip { font-size: .74rem; font-weight: 700; color: #0f2240; }
.rpt-date-day { font-weight: 500; color: #94A3B8; }
.rpt-status-pill {
  display: inline-flex; align-items: center; gap: .3rem;
  font-size: .68rem; font-weight: 700; padding: .2rem .65rem; border-radius: 999px;
}
.rpt-status-dot { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.rpt-mob-title { font-size: .9rem; font-weight: 700; color: #0f2240; line-height: 1.3; overflow-wrap: anywhere; }
.rpt-mob-sub { font-size: .74rem; color: #94A3B8; margin-top: .15rem; }
.rpt-mob-meta {
  display: flex; flex-wrap: wrap; gap: .45rem .85rem;
  padding: .65rem 1rem; background: #FAFAFA;
  border-top: 1px solid #F1F5F9; border-bottom: 1px solid #F1F5F9;
}
.rpt-mob-meta-item {
  display: inline-flex; align-items: center; gap: .35rem;
  font-size: .74rem; color: #374151;
}
.rpt-mob-notes {
  padding: .6rem 1rem .75rem; font-size: .76rem; color: #64748B;
  line-height: 1.45; overflow-wrap: anywhere;
}
.rpt-mob-foot {
  display: flex; align-items: center; justify-content: space-between;
  gap: .6rem; flex-wrap: wrap; padding: .65rem 1rem;
}
.rpt-mob-submitted { font-size: .72rem; color: #94A3B8; }
.rpt-call-btn {
  display: inline-flex; align-items: center; gap: .35rem;
  padding: .35rem .7rem; background: #E0F2FE; border: 1px solid #BAE6FD;
  border-radius: .45rem; font-size: .74rem; font-weight: 600;
  color: #0369A1; text-decoration: none;
}
.rpt-call-btn:hover { background: #BAE6FD; }
.rpt-mob-empty { text-align: center; padding: 2.5rem 1rem; }

@media (max-width: 960px) {
  .rpt-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .rpt-gen-btn { grid-column: 1 / -1; width: 100%; justify-content: center; }
}
@media (max-width: 768px) {
  .rpt-desktop { display: none !important; }
  .rpt-mobile  { display: flex !important; }
}
@media (max-width: 600px) {
  .rpt-header { flex-direction: column; align-items: stretch; gap: .75rem; margin-bottom: 1rem; }
  .rpt-export-wrap { width: 100%; }
  .rpt-export-btn { width: 100%; justify-content: center; }
  .rpt-export-drop { left: 0; right: 0; width: 100%; }
  .rpt-filter-head { padding: .8rem .95rem; }
  .rpt-filter-body { padding: .875rem .95rem; }
}
@media (max-width: 400px) {
  .rpt-filter-grid { grid-template-columns: 1fr; }
}

/* Dark mode consistency */
html[data-theme="dark"] .rpt-filter-card,
html[data-theme="dark"] .rpt-stat-card,
html[data-theme="dark"] .rpt-table-wrap,
html[data-theme="dark"] .rpt-mob-card,
html[data-theme="dark"] .rpt-export-drop {
  background: #212121 !important; border-color: #2F2F2F !important; color: #ECECEC;
}
html[data-theme="dark"] .rpt-export-item { color: #E4E4E4 !important; }
html[data-theme="dark"] .rpt-export-item:hover { background: #2D2D2D !important; }
html[data-theme="dark"] .rpt-export-sep { background: #2F2F2F !important; }
html[data-theme="dark"] .rpt-stat-num,
html[data-theme="dark"] .rpt-filter-title,
html[data-theme="dark"] .rpt-mob-title,
html[data-theme="dark"] .rpt-date-chip,
html[data-theme="dark"] .rpt-meta strong,
html[data-theme="dark"] #metaCount { color: #F5F5F5 !important; }
html[data-theme="dark"] .rpt-filter-chip { background: #2A2A2A !important; color: #B4B4B4 !important; }
html[data-theme="dark"] .rpt-filter-body { border-top-color: #2F2F2F !important; }
html[data-theme="dark"] .rpt-stat-lbl,
html[data-theme="dark"] .rpt-meta,
html[data-theme="dark"] .rpt-mob-sub,
html[data-theme="dark"] .rpt-mob-notes,
html[data-theme="dark"] .rpt-mob-submitted,
html[data-theme="dark"] .rpt-date-day { color: #9E9E9E !important; }
html[data-theme="dark"] .rpt-mob-meta,
html[data-theme="dark"] .rpt-footer-row {
  background: #272727 !important; border-color: #2F2F2F !important;
}
html[data-theme="dark"] .rpt-mob-meta-item { color: #D6D6D6 !important; }
html[data-theme="dark"] .rpt-ref-pill { background: rgba(99,102,241,.2); color: #A5B4FC; }
html[data-theme="dark"] .rpt-call-btn {
  background: rgba(14,165,233,.16); border-color: rgba(56,189,248,.35); color: #7DD3FC;
}
</style>

<div class="pgbody">

{{-- Header --}}
<div class="rpt-header">
  <div>
    <h1 class="pgtitle">Reports</h1>
    <p class="pgsub">Generate, export, and print gymnasium event reports.</p>
  </div>

  {{-- Export / Print dropdown --}}
  <div class="rpt-export-wrap" id="exportDropWrap">
    <button type="button" onclick="toggleExportDrop()" class="btn btn-navy btn-sm rpt-export-btn">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
      Export / Print
      <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
    </button>
    <div id="exportDrop" class="rpt-export-drop">
      <a id="csvLink" href="#" download data-no-appnav onclick="return downloadReportCsv(event)" class="rpt-export-item">
        <svg id="csvIcon" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        <span id="csvLabel">Download CSV</span>
      </a>
      <div class="rpt-export-sep"></div>
      <button type="button" onclick="printReport()" class="rpt-export-item">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
        Print / Save PDF
      </button>
    </div>
  </div>
</div>

{{-- Filter Form (collapsible toggle) --}}
<div class="rpt-filter-card">
  <div class="rpt-filter-head" onclick="toggleRptFilter()">
    <div class="rpt-filter-head-l">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#C6922A" stroke-width="2.2" style="flex-shrink:0;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
      </svg>
      <span class="rpt-filter-title">Report Filters</span>
      <span id="rptFilterSummary" class="rpt-filter-chip">
        {{ $type === 'schedule' ? 'Schedule' : 'Requests' }} &middot; {{ \Carbon\Carbon::parse($dateFrom)->format('M d') }} – {{ \Carbon\Carbon::parse($dateTo)->format('M d') }}{{ $status ? ' · ' . ucfirst($status) : '' }}
      </span>
    </div>
    <svg id="rptFilterChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="16" height="16" style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
    </svg>
  </div>

  <div id="rptFilterBody" class="rpt-filter-body">
  <div class="rpt-filter-grid">

    <div class="rpt-filter-field">
      <label class="fl" for="fType">Report Type</label>
      <select id="fType" class="fi">
        <option value="requests"  {{ $type==='requests' ?'selected':'' }}>Event Requests</option>
        <option value="schedule"  {{ $type==='schedule' ?'selected':'' }}>Gymnasium Schedule</option>
      </select>
    </div>

    <div class="rpt-filter-field">
      <label class="fl" for="fFrom">Date From</label>
      <input type="date" id="fFrom" value="{{ $dateFrom }}" class="fi"/>
    </div>

    <div class="rpt-filter-field">
      <label class="fl" for="fTo">Date To</label>
      <input type="date" id="fTo" value="{{ $dateTo }}" class="fi"/>
    </div>

    <div class="rpt-filter-field">
      <label class="fl" for="fStatus">Status</label>
      <select id="fStatus" class="fi">
        <option value="">All</option>
        <option value="pending" {{ $status==='pending'?'selected':'' }}>Pending</option>
        <option value="review" {{ $status==='review'?'selected':'' }}>For Review</option>
        <option value="approved" {{ $status==='approved'?'selected':'' }}>Approved</option>
        <option value="rejected" {{ $status==='rejected'?'selected':'' }}>Rejected</option>
        <option value="cancelled" {{ $status==='cancelled'?'selected':'' }}>Cancelled</option>
        <option value="completed" {{ $status==='completed'?'selected':'' }}>Completed</option>
        <option value="reserved" {{ $status==='reserved'?'selected':'' }}>Reserved</option>
      </select>
    </div>

    <button type="button" onclick="generateReport()" id="generateBtn" class="btn btn-gold rpt-gen-btn">
      <svg id="generateIcon" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
      <span id="generateLabel">Generate</span>
    </button>
  </div>
  </div>
</div>

{{-- Summary Stats --}}
<div id="summaryStats" class="rpt-stats-scroll">
  <div class="rpt-stats-row">
    @foreach([
      ['Total',      $summary['total'],     '#6366F1'],
      ['Approved',   $summary['approved'],  '#10B981'],
      ['Pending',    $summary['pending'],   '#F59E0B'],
      ['Rejected',   $summary['rejected'],  '#EF4444'],
      ['Cancelled',  $summary['cancelled'], '#94A3B8'],
      ['Completed',  $summary['completed'], '#3B82F6'],
      ['Scheduled',  $summary['scheduled'], '#8B5CF6'],
    ] as [$label, $val, $color])
    <div class="rpt-stat-card">
      <div class="rpt-stat-ico" style="background:{{ $color }}15;">
        <div style="width:8px;height:8px;border-radius:50%;background:{{ $color }};"></div>
      </div>
      <div>
        <div class="stat-num rpt-stat-num" data-key="{{ strtolower($label) }}">{{ $val }}</div>
        <div class="rpt-stat-lbl">{{ $label }}</div>
      </div>
    </div>
    @endforeach
  </div>
</div>

{{-- Report period label --}}
<div id="reportMeta" class="rpt-meta">
  Showing <strong id="metaType">{{ $type === 'schedule' ? 'Gymnasium Schedule' : 'Event Requests' }}</strong>
  from <strong id="metaFrom">{{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}</strong>
  to <strong id="metaTo">{{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}</strong>
  — <span id="metaCount" style="font-weight:700;">{{ count($data) }} record{{ count($data) !== 1 ? 's' : '' }}</span>
</div>

{{-- Table (desktop + print) & Cards (mobile) --}}
<div class="rpt-table-wrap" id="reportTableWrap">
  <div class="rpt-desktop" style="overflow-x:auto;" id="printArea">
    {{-- Print header (hidden on screen, shown when printing) --}}
    <div class="print-only" style="padding:1.5rem 1.5rem .5rem;border-bottom:2px solid #0f2240;margin-bottom:1rem;">
      <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.5rem;">
        <img src="{{ asset('images/logo.png') }}" style="width:48px;height:48px;border-radius:50%;object-fit:contain;" alt="Logo"/>
        <div>
          <div style="font-size:1rem;font-weight:800;color:#0f2240;">MGSO-GymSched</div>
          <div style="font-size:.75rem;color:#64748B;">Mena G. Valencia Gymnasium — Official Report</div>
        </div>
      </div>
      <div style="font-size:.8rem;color:#374151;margin-top:.25rem;">
        <span id="printTitle" style="font-weight:700;"></span> |
        Period: <span id="printPeriod"></span> |
        Generated: {{ now()->format('M d, Y g:i A') }}
      </div>
    </div>

    <table id="reportTable" style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#F8FAFC;" id="reportThead">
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
      </thead>
      <tbody id="reportTbody">
        @include('admin.reports.partials.rows', ['data' => $data, 'type' => $type])
      </tbody>
    </table>
  </div>

  {{-- Mobile Cards --}}
  <div class="rpt-mobile" id="reportMobileCards">
    @include('admin.reports.partials.cards', ['data' => $data, 'type' => $type])
  </div>

  <div class="rpt-footer-row" id="reportFooterRow">
    <span style="font-size:.78rem;color:#94A3B8;" id="footerCount">{{ count($data) }} record{{ count($data) !== 1 ? 's' : '' }} found</span>
  </div>
</div>

</div>

{{-- Print styles --}}
<style>
.print-only { display: none; }
@media print {
  .topnav, .breadbar, nav, .bot-nav,
  #exportDropWrap,
  .rpt-header,
  .rpt-filter-card,
  #summaryStats,
  #reportMeta,
  #reportFooterRow,
  .rpt-mobile,
  #generateBtn, button, .mback { display: none !important; }

  /* Always reveal desktop table even if printed from a mobile viewport */
  .rpt-desktop, #printArea { display: block !important; overflow: visible !important; }
  #reportTableWrap { border: none !important; border-radius: 0 !important; box-shadow: none !important; overflow: visible !important; background: #fff !important; }

  .pgbody { padding: 0 !important; }
  .print-only { display: block !important; }
  body { background: white !important; color: #111827 !important; }

  #reportTable { font-size: .72rem; width: 100% !important; table-layout: fixed; }
  #reportTable th, #reportTable td { padding: .4rem .5rem !important; border-bottom: 1px solid #E2E8F0 !important; color: #111827 !important; white-space: normal !important; word-break: break-word; overflow: hidden; }
  #reportTable thead tr { background: #F8FAFC !important; }
  /* Give Submitted column enough width */
  #reportTable th:last-child, #reportTable td:last-child { min-width: 90px; width: 90px; }
  /* Ref# narrow */
  #reportTable th:first-child, #reportTable td:first-child { width: 100px; }
  /* Status column */
  #reportTable th:nth-child(9), #reportTable td:nth-child(9) { width: 80px; }
}
</style>

<script>
var _baseExportUrl = "{{ route('admin.reports.export') }}";
var _csrfToken     = "{{ csrf_token() }}";

window.getFilters = function() {
  return {
    type:      document.getElementById('fType').value,
    date_from: document.getElementById('fFrom').value,
    date_to:   document.getElementById('fTo').value,
    status:    document.getElementById('fStatus').value,
  };
};

window.generateReport = function() {
  var btn   = document.getElementById('generateBtn');
  var label = document.getElementById('generateLabel');
  var icon  = document.getElementById('generateIcon');

  label.textContent = 'Loading…';
  btn.disabled = true;
  icon.innerHTML = '<circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,.3)" stroke-width="2" fill="none"/><path d="M12 2a10 10 0 0110 10" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur=".8s" repeatCount="indefinite"/></path>';

  var f = window.getFilters();
  var params = new URLSearchParams(f).toString();

  fetch('/admin/reports?' + params, {
    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
  })
  .then(function(r) {
    if (!r.ok) throw new Error('HTTP ' + r.status);
    return r.json();
  })
  .then(function(json) {
    document.getElementById('reportTbody').innerHTML = json.rows_html;
    document.getElementById('reportThead').innerHTML = json.thead_html;
    var mobEl = document.getElementById('reportMobileCards');
    if (mobEl && json.cards_html !== undefined) {
      mobEl.innerHTML = json.cards_html;
    }

    var keys = ['total','approved','pending','rejected','cancelled','completed','scheduled'];
    keys.forEach(function(k) {
      var el = document.querySelector('.stat-num[data-key="' + k + '"]');
      if (el && json.summary[k] !== undefined) el.textContent = json.summary[k];
    });

    document.getElementById('metaType').textContent    = json.type_label;
    document.getElementById('metaFrom').textContent    = json.date_from_label;
    document.getElementById('metaTo').textContent      = json.date_to_label;
    document.getElementById('metaCount').textContent   = json.count + ' record' + (json.count !== 1 ? 's' : '');
    document.getElementById('footerCount').textContent = json.count + ' record' + (json.count !== 1 ? 's' : '') + ' found';

    window.updateCsvLink();
    window.updateRptFilterSummary();
    if (window.innerWidth <= 768) {
      window.setRptFilterOpen(false);
    }
  })
  .catch(function() {
    alert('Error generating report. Please try again.');
  })
  .finally(function() {
    label.textContent = 'Generate';
    btn.disabled = false;
    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>';
  });
};

window.updateCsvLink = function() {
  var f = window.getFilters();
  var params = new URLSearchParams(f).toString();
  var link = document.getElementById('csvLink');
  if (link) link.href = _baseExportUrl + '?' + params;
};

window.toggleExportDrop = function() {
  var d = document.getElementById('exportDrop');
  if (d) d.style.display = d.style.display === 'none' || d.style.display === '' ? 'block' : 'none';
};

window.downloadReportCsv = function(e) {
  if (e) e.preventDefault();
  var link  = document.getElementById('csvLink');
  var icon  = document.getElementById('csvIcon');
  var label = document.getElementById('csvLabel');
  if (!link || link.dataset.busy === '1') return false;

  var f = window.getFilters();
  var url = _baseExportUrl + '?' + new URLSearchParams(f).toString();
  var origIcon = icon ? icon.innerHTML : '';

  link.dataset.busy = '1';
  link.style.opacity = '.65';
  link.style.pointerEvents = 'none';
  if (label) label.textContent = 'Downloading…';
  if (icon) icon.innerHTML = '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity=".25" stroke-width="2.5" fill="none"/><path d="M12 2a10 10 0 0110 10" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur=".8s" repeatCount="indefinite"/></path>';

  fetch(url, { credentials: 'same-origin' })
    .then(function(res) {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      var disp = res.headers.get('Content-Disposition') || '';
      var match = disp.match(/filename="?([^";]+)"?/i);
      var fname = match && match[1] ? match[1] : ('mgso-report-' + f.type + '-' + f.date_from + '-to-' + f.date_to + '.csv');
      return res.blob().then(function(blob) { return { blob: blob, fname: fname }; });
    })
    .then(function(payload) {
      var objUrl = URL.createObjectURL(payload.blob);
      var tmp = document.createElement('a');
      tmp.href = objUrl;
      tmp.download = payload.fname;
      tmp.setAttribute('data-no-appnav', '1');
      document.body.appendChild(tmp);
      tmp.click();
      document.body.removeChild(tmp);
      setTimeout(function() { URL.revokeObjectURL(objUrl); }, 2000);
      var d = document.getElementById('exportDrop');
      if (d) d.style.display = 'none';
    })
    .catch(function() {
      alert('Failed to download CSV. Please try again.');
    })
    .finally(function() {
      link.dataset.busy = '0';
      link.style.opacity = '';
      link.style.pointerEvents = '';
      if (label) label.textContent = 'Download CSV';
      if (icon) icon.innerHTML = origIcon;
    });

  return false;
};

window.printReport = function() {
  var f = window.getFilters();
  var typeLabel = f.type === 'schedule' ? 'Gymnasium Schedule' : 'Event Requests';
  document.getElementById('printTitle').textContent  = typeLabel + ' Report';
  document.getElementById('printPeriod').textContent = f.date_from + ' to ' + f.date_to;
  document.getElementById('exportDrop').style.display = 'none';
  window.print();
};

if (!window._rptDocClickBound) {
  window._rptDocClickBound = true;
  document.addEventListener('click', function(e) {
    if (!e.target.closest('#exportDropWrap')) {
      var d = document.getElementById('exportDrop');
      if (d) d.style.display = 'none';
    }
  });
}

['fType','fFrom','fTo','fStatus'].forEach(function(id) {
  var el = document.getElementById(id);
  if (el) el.addEventListener('change', function() {
    window.updateCsvLink();
    window.updateRptFilterSummary();
  });
});

window.setRptFilterOpen = function(open) {
  var body = document.getElementById('rptFilterBody');
  var chev = document.getElementById('rptFilterChev');
  if (!body) return;
  body.style.display = open ? 'block' : 'none';
  if (chev) chev.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
};

window.toggleRptFilter = function() {
  var body = document.getElementById('rptFilterBody');
  if (!body) return;
  window.setRptFilterOpen(body.style.display === 'none');
};

window.updateRptFilterSummary = function() {
  var el = document.getElementById('rptFilterSummary');
  if (!el) return;
  var f = window.getFilters();
  var fmt = function(ds) {
    if (!ds) return '';
    var d = new Date(ds + 'T00:00:00');
    return isNaN(d.getTime()) ? ds : d.toLocaleDateString('en-US', { month: 'short', day: '2-digit' });
  };
  var txt = (f.type === 'schedule' ? 'Schedule' : 'Requests') + ' · ' + fmt(f.date_from) + ' – ' + fmt(f.date_to);
  if (f.status) txt += ' · ' + f.status.charAt(0).toUpperCase() + f.status.slice(1);
  el.textContent = txt;
};

window.setRptFilterOpen(window.innerWidth > 768);
window.updateCsvLink();
</script>

@endsection
