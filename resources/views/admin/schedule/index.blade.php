@extends('admin.layouts.app')
@section('title','Schedule Management')
@section('breadcrumb','Schedule')
@section('content')

<style>
/* ══════════════════════════════════════════════════════════════════════════════
   SCHEDULE MANAGEMENT - MODERN CALENDAR STYLES
   ══════════════════════════════════════════════════════════════════════════════ */

/* ── CSS Variables ── */
:root {
  --sched-primary: #C6922A;
  --sched-primary-light: #FEF3C7;
  --sched-primary-dark: #A67B1E;
  --sched-bg: #F8FAFC;
  --sched-card-bg: #FFFFFF;
  --sched-text-dark: #0F172A;
  --sched-text-muted: #64748B;
  --sched-text-light: #94A3B8;
  --sched-border: #E2E8F0;
  --sched-border-light: #F1F5F9;
  --sched-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
  --sched-shadow-md: 0 4px 6px -1px rgba(15, 23, 42, 0.05), 0 2px 4px -2px rgba(15, 23, 42, 0.05);
  --sched-shadow-lg: 0 10px 15px -3px rgba(15, 23, 42, 0.08), 0 4px 6px -4px rgba(15, 23, 42, 0.04);
  --sched-radius-sm: 0.375rem;
  --sched-radius-md: 0.75rem;
  --sched-radius-lg: 1rem;
  --sched-transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── Panel Headers + Collapsible Bodies ── */
.sched-panel-row {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1rem;
  align-items: start;
  width: 100%;
  margin-bottom: 1.25rem;
}
.sched-panel-row > .card {
  position: relative;
  min-width: 0;
  width: 100%;
  overflow: hidden;
}
.sched-panel-row .ch {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: nowrap;
  padding: .9rem 1.15rem;
  gap: .65rem;
  min-width: 0;
}
.sched-panel-row .ch .ct {
  min-width: 0;
  font-size: .95rem;
  display: flex;
  align-items: center;
  gap: .45rem;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
@media (max-width: 420px) {
  .sched-panel-row .ch .upev-sub-lbl { display: none; }
}
#conflictBody,
#upevBody {
  position: static;
  width: 100%;
}
@media (max-width: 768px) {
  .sched-panel-row {
    grid-template-columns: 1fr;
    gap: .875rem;
  }
}

/* ── Page Container ── */
.sched-page {
  padding: 1.5rem 2rem 3rem;
  max-width: 1440px;
  margin: 0 auto;
}
@media (max-width: 860px) {
  .sched-page { padding: 1rem 1rem 5.5rem; }
}

/* ── Header Toolbar (natural scroll flow — avoids sticky overlap) ── */
.sched-toolbar {
  position: static;
  padding: .25rem 0 1rem;
  margin-bottom: 0.25rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
}
@media (max-width: 600px) {
  .sched-toolbar {
    flex-wrap: wrap;
    gap: 0.75rem;
  }
  .sched-toolbar .btn {
    width: 100%;
    justify-content: center;
    padding: 0.7rem 1rem;
  }
}

/* ── Stats Strip ── */
.sched-stats {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}
.sched-stat {
  min-width: 0;
  background: var(--sched-card-bg);
  border: 1px solid var(--sched-border-light);
  border-radius: var(--sched-radius-lg);
  padding: 1rem 1.25rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  box-shadow: var(--sched-shadow-sm);
  transition: var(--sched-transition);
}
.sched-stat:hover {
  box-shadow: var(--sched-shadow-md);
  transform: translateY(-1px);
}
@media (max-width: 768px) {
  .sched-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 360px) {
  .sched-stats { gap: 0.5rem; }
  .sched-stat { padding: 0.75rem; gap: 0.5rem; }
}
.sched-stat-dot {
  width: 42px;
  height: 42px;
  border-radius: var(--sched-radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.sched-stat-num {
  font-size: 1.75rem;
  font-weight: 800;
  color: var(--sched-text-dark);
  line-height: 1;
  letter-spacing: -0.025em;
}
.sched-stat-lbl {
  font-size: 0.65rem;
  font-weight: 600;
  color: var(--sched-text-light);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-top: 0.25rem;
}

/* ── Main Grid Layout ── */
.sched-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.5rem;
  align-items: start;
}

/* ── Panel Row (Conflict Checker + Upcoming Events) — defined above ── */

/* ── Calendar Card ── */
.cal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1.25rem;
  background: var(--sched-card-bg);
  border-bottom: 1px solid var(--sched-border-light);
  flex-wrap: wrap;
  gap: 0.75rem;
}

/* Calendar Navigation */
.cal-nav {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.cal-nav button {
  width: 36px;
  height: 36px;
  border-radius: var(--sched-radius-sm);
  border: 1px solid var(--sched-border);
  background: var(--sched-card-bg);
  color: var(--sched-text-muted);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: var(--sched-transition);
}
.cal-nav button:hover {
  background: var(--sched-bg);
  border-color: var(--sched-primary);
  color: var(--sched-primary);
  transform: scale(1.05);
}
.cal-nav button:active {
  transform: scale(0.95);
}
.cal-month {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--sched-text-dark);
  min-width: 160px;
  text-align: center;
  letter-spacing: -0.01em;
}
.cal-count {
  font-size: 0.75rem;
  color: var(--sched-text-light);
  background: var(--sched-bg);
  padding: 0.25rem 0.75rem;
  border-radius: 999px;
  font-weight: 500;
}

/* Calendar Grid */
.cal-grid-wrap {
  padding: 1rem 1.25rem 1.25rem;
}
.cal-day-headers {
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
  margin-bottom: 0.5rem;
  gap: 4px;
}
.cal-day-hdr {
  text-align: center;
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--sched-text-light);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 0.5rem 0;
}
.cal-cells {
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
  gap: 4px;
}

/* Calendar Day Cells */
.cal-cell {
  min-width: 0;
  min-height: 85px;
  border-radius: var(--sched-radius-md);
  border: 2px solid transparent;
  padding: 0.5rem;
  background: var(--sched-card-bg);
  transition: var(--sched-transition);
  position: relative;
  overflow: hidden;
  box-shadow: inset 0 0 0 1px var(--sched-border-light);
  touch-action: manipulation;
  user-select: none;
}
.cal-cell-num, .cal-event-pill, .cal-more { pointer-events: none; }
.cal-cell:not(.empty):hover {
  box-shadow: var(--sched-shadow-md), inset 0 0 0 1px var(--sched-border);
  transform: translateY(-2px);
}

/* Today's Cell */
.cal-cell.today {
  border-color: var(--sched-primary);
  background: linear-gradient(135deg, var(--sched-primary-light) 0%, #FFF7E6 100%);
  box-shadow: 0 0 0 3px rgba(198, 146, 42, 0.1);
}
.cal-cell.today:hover {
  box-shadow: var(--sched-shadow-md), 0 0 0 3px rgba(198, 146, 42, 0.15);
}

/* Cells with Events */
.cal-cell.has-events {
  cursor: pointer;
}
.cal-cell.has-events::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--sched-primary), var(--sched-primary-dark));
  opacity: 0;
  transition: var(--sched-transition);
  pointer-events: none;
}
.cal-cell.has-events:hover::after {
  opacity: 1;
}

/* Empty & Past Cells */
.cal-cell.empty {
  background: var(--sched-bg);
  box-shadow: none;
}
.cal-cell.past {
  opacity: 0.6;
}

/* Day Number */
.cal-cell-num {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--sched-text-dark);
  display: flex;
  align-items: center;
  justify-content: center;
  width: 26px;
  height: 26px;
  line-height: 1;
  border-radius: 50%;
  margin-bottom: 0.35rem;
}
.cal-cell.today .cal-cell-num {
  background: var(--sched-primary);
  color: white;
  font-weight: 700;
}
.cal-cell.past .cal-cell-num {
  color: var(--sched-text-light);
}

/* Event Pills/Badges */
.cal-event-pill {
  margin-top: 0.25rem;
  font-size: 0.65rem;
  font-weight: 600;
  color: #fff;
  border-radius: var(--sched-radius-sm);
  padding: 0.2rem 0.5rem;
  line-height: 1.4;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  display: block;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
  transition: var(--sched-transition);
}
.cal-cell:hover .cal-event-pill {
  transform: scale(1.02);
}
.cal-more {
  font-size: 0.6rem;
  color: var(--sched-primary);
  font-weight: 600;
  margin-top: 0.25rem;
  display: inline-block;
  padding: 0.1rem 0.3rem;
  background: var(--sched-primary-light);
  border-radius: var(--sched-radius-sm);
}

/* Calendar Legend */
.cal-legend {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  padding: 1rem 1.25rem;
  border-top: 1px solid var(--sched-border-light);
  background: linear-gradient(to bottom, var(--sched-bg), var(--sched-card-bg));
  border-radius: 0 0 var(--sched-radius-lg) var(--sched-radius-lg);
}
.cal-legend-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.72rem;
  color: var(--sched-text-muted);
  font-weight: 500;
}
.cal-legend-dot {
  width: 12px;
  height: 12px;
  border-radius: var(--sched-radius-sm);
  display: inline-block;
  box-shadow: var(--sched-shadow-sm);
}

/* Mobile Calendar Responsiveness */
@media (max-width: 600px) {
  .cal-cell {
    min-height: 65px;
    padding: 0.35rem;
    border-radius: var(--sched-radius-sm);
  }
  .cal-cell-num {
    width: 22px;
    height: 22px;
    font-size: 0.7rem;
  }
  .cal-event-pill {
    font-size: 0.55rem;
    padding: 0.15rem 0.35rem;
  }
  .cal-month {
    font-size: 0.95rem;
    min-width: 120px;
  }
  .cal-header {
    padding: 0.75rem 1rem;
  }
}
@media (max-width: 420px) {
  .cal-cell {
    min-height: 52px;
    padding: 0.25rem;
  }
  .cal-cell-num {
    width: 18px;
    height: 18px;
    font-size: 0.6rem;
    margin-bottom: 0.2rem;
  }
  .cal-event-pill {
    font-size: 0.5rem;
    padding: 0.1rem 0.25rem;
    margin-top: 0.15rem;
  }
  .cal-day-hdr {
    font-size: 0.55rem;
  }
  .cal-more {
    font-size: 0.5rem;
  }
  .cal-legend {
    gap: 0.5rem;
    padding: 0.75rem;
  }
  .cal-legend-item {
    font-size: 0.6rem;
  }
}

/* ── Conflict Checker Result ── */
.conflict-result {
  margin-top: 1rem;
  padding: 0.875rem 1rem;
  border-radius: var(--sched-radius-md);
  font-size: 0.85rem;
  font-weight: 500;
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
  transition: var(--sched-transition);
}
.conflict-result.ok {
  background: linear-gradient(135deg, #D1FAE5 0%, #ECFDF5 100%);
  border: 1px solid #A7F3D0;
  color: #065F46;
}
.conflict-result.bad {
  background: linear-gradient(135deg, #FEE2E2 0%, #FEF2F2 100%);
  border: 1px solid #FECACA;
  color: #991B1B;
}

/* ── Upcoming Events List ── */
.upev-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.875rem 1.25rem;
  border-bottom: 1px solid var(--sched-border-light);
  gap: 1rem;
  transition: var(--sched-transition);
  border-radius: var(--sched-radius-sm);
  margin: 0.25rem 0;
}
.upev-row:last-child {
  border-bottom: none;
}
.upev-row:hover {
  background: linear-gradient(to right, var(--sched-bg), transparent);
  transform: translateX(4px);
}
.upev-date {
  text-align: center;
  min-width: 44px;
  flex-shrink: 0;
  background: linear-gradient(135deg, var(--sched-primary-light) 0%, #FFF7E6 100%);
  border-radius: var(--sched-radius-md);
  padding: 0.5rem 0.35rem;
  border: 1px solid rgba(198, 146, 42, 0.15);
}
.upev-day {
  font-size: 1rem;
  font-weight: 800;
  color: var(--sched-primary-dark);
  line-height: 1;
}
.upev-mon {
  font-size: 0.6rem;
  font-weight: 700;
  color: var(--sched-primary);
  text-transform: uppercase;
  letter-spacing: 0.03em;
  margin-top: 0.15rem;
}
.upev-title {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--sched-text-dark);
  overflow-wrap: anywhere;
  line-height: 1.4;
}
.upev-time {
  font-size: 0.72rem;
  color: var(--sched-text-muted);
  margin-top: 0.2rem;
  display: flex;
  align-items: center;
  gap: 0.35rem;
}
.upev-time::before {
  content: '';
  width: 4px;
  height: 4px;
  background: var(--sched-primary);
  border-radius: 50%;
}

/* ── Panel Cards (Sidebar Styling) ── */
.sched-panel-row > div,
.sched-grid > div > div {
  background: var(--sched-card-bg);
  border-radius: var(--sched-radius-lg);
  box-shadow: var(--sched-shadow-sm);
  border: 1px solid var(--sched-border-light);
  overflow: hidden;
  transition: var(--sched-transition);
}
.sched-panel-row > div:hover,
.sched-grid > div > div:hover {
  box-shadow: var(--sched-shadow-md);
}

/* ── Smooth Scroll Behavior ── */
.sched-page {
  scroll-behavior: smooth;
}

/* ── Focus States for Accessibility ── */
.cal-cell:focus-visible,
.cal-nav button:focus-visible {
  outline: 2px solid var(--sched-primary);
  outline-offset: 2px;
}

/* ── Event Type Color Indicators ── */
.cal-event-pill[style*="#10B981"] { background: linear-gradient(135deg, #10B981, #059669) !important; }
.cal-event-pill[style*="#3B82F6"] { background: linear-gradient(135deg, #3B82F6, #2563EB) !important; }
.cal-event-pill[style*="#8B5CF6"] { background: linear-gradient(135deg, #8B5CF6, #7C3AED) !important; }
.cal-event-pill[style*="#F59E0B"] { background: linear-gradient(135deg, #F59E0B, #D97706) !important; }
.cal-event-pill[style*="#EF4444"] { background: linear-gradient(135deg, #EF4444, #DC2626) !important; }
.cal-event-pill[style*="#EC4899"] { background: linear-gradient(135deg, #EC4899, #DB2777) !important; }

/* ── Loading/Skeleton States ── */
@keyframes shimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}
.cal-cell.loading {
  background: linear-gradient(90deg, var(--sched-bg) 25%, var(--sched-border-light) 50%, var(--sched-bg) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}

/* ── Print Styles ── */
@media print {
  .sched-toolbar,
  .cal-nav,
  .sched-panel-row {
    display: none !important;
  }
  .cal-cell {
    border: 1px solid #ccc !important;
    min-height: auto !important;
  }
}

/* ── Dark Mode Overrides ── */
html[data-theme="dark"] {
  --sched-bg: #181818;
  --sched-card-bg: #212121;
  --sched-text-dark: #F2F2F2;
  --sched-text-muted: #A3A3A3;
  --sched-text-light: #8A8A8A;
  --sched-border: #353535;
  --sched-border-light: #2E2E2E;
  --sched-primary-light: rgba(198, 146, 42, 0.16);
}
html[data-theme="dark"] .cal-grid-wrap { background: #212121; }
html[data-theme="dark"] .cal-count { background: #2A2A2A !important; color: #D4D4D4 !important; border: 1px solid #353535; }
html[data-theme="dark"] .cal-cell { background: #212121 !important; box-shadow: inset 0 0 0 1px #2F2F2F !important; }
html[data-theme="dark"] .cal-cell:not(.empty):hover { border-color: #C6922A !important; }
html[data-theme="dark"] .cal-cell.empty { background: #1A1A1A !important; border-color: #262626 !important; }
html[data-theme="dark"] .cal-cell.past { background: #1C1C1C !important; }
html[data-theme="dark"] .cal-cell.today { background: rgba(198, 146, 42, 0.16) !important; border-color: #C6922A !important; }
html[data-theme="dark"] .cal-legend { background: #1C1C1C !important; border-top-color: #2E2E2E !important; }
html[data-theme="dark"] .upev-date { background: rgba(198, 146, 42, 0.16) !important; border-color: rgba(198, 146, 42, 0.35) !important; }
html[data-theme="dark"] .upev-day { color: #FCD34D !important; }
html[data-theme="dark"] .conflict-result.ok { background: rgba(16, 185, 129, 0.14) !important; border-color: rgba(16, 185, 129, 0.35) !important; color: #6EE7B7 !important; }
html[data-theme="dark"] .conflict-result.bad { background: rgba(239, 68, 68, 0.14) !important; border-color: rgba(239, 68, 68, 0.35) !important; color: #FCA5A5 !important; }
</style>

<div class="sched-page">

  {{-- ══ STICKY TOOLBAR ══ --}}
  <div class="sched-toolbar">
    <div>
      <h1 class="pgtitle" style="font-size:1.1rem;">Schedule Management</h1>
      <p class="pgsub" style="font-size:.75rem;">Approved requests appear automatically.</p>
    </div>
    <button onclick="openAddEventModal()" class="btn btn-navy btn-sm">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Add Event
    </button>
  </div>

  {{-- ══ STAT STRIP — horizontal scrollable ══ --}}
  <div style="overflow-x:auto;margin-bottom:1.25rem;padding-bottom:.25rem;">
    <div style="display:flex;gap:.75rem;min-width:max-content;">
      @foreach([
        ['Total',     $stats['total'],     '#6366F1'],
        ['Approved',  $stats['approved'],  '#10B981'],
        ['Reserved',  $stats['reserved'],  '#3B82F6'],
        ['Completed', $stats['completed'], '#94A3B8'],
      ] as [$label, $val, $color])
      <div style="background:#fff;border:1px solid #E2E8F0;border-radius:.75rem;padding:.875rem 1.25rem;min-width:130px;display:flex;align-items:center;gap:.75rem;">
        <div style="width:32px;height:32px;border-radius:.5rem;background:{{ $color }}15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <div style="width:9px;height:9px;border-radius:50%;background:{{ $color }};"></div>
        </div>
        <div>
          <div style="font-size:1.4rem;font-weight:800;color:#0f2240;line-height:1;">{{ $val }}</div>
          <div style="font-size:.7rem;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-top:.1rem;">{{ $label }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  {{-- ══ MAIN GRID ══ --}}
  <div class="sched-grid">

    {{-- ── CONFLICT CHECKER + UPCOMING EVENTS (collapsible, 2-col desktop, stacked mobile) ── --}}
    <div class="sched-panel-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.25rem;align-items:start;">

      {{-- Conflict Checker --}}
      <div class="card" style="overflow:hidden;">
        <div class="ch" style="cursor:pointer;user-select:none;flex-wrap:nowrap;gap:.5rem;" onclick="toggleCard('conflictBody','conflictChev')">
          <div class="ct" style="display:flex;align-items:center;gap:.4rem;min-width:0;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#EF4444" stroke-width="2" style="flex-shrink:0;">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
            <span>Conflict Checker</span>
          </div>
          <svg id="conflictChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="15" height="15" style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
          </svg>
        </div>
        <div id="conflictBody" style="padding:1rem;border-top:1px solid #F1F5F9;">
          <form method="POST" action="{{ route('admin.schedule.check') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.5rem;margin-bottom:.65rem;align-items:end;" class="conflict-form-grid">
              <div>
                <label class="fl" style="font-size:.68rem;">Date</label>
                <input type="date" name="check_date" class="fi" value="{{ request('check_date', now()->format('Y-m-d')) }}" style="font-size:.8rem;padding:.4rem .6rem;"/>
              </div>
              <div>
                <label class="fl" style="font-size:.68rem;">Start</label>
                <input type="time" name="start_time" class="fi" value="{{ request('start_time','09:00') }}" style="font-size:.8rem;padding:.4rem .6rem;"/>
              </div>
              <div>
                <label class="fl" style="font-size:.68rem;">End</label>
                <input type="time" name="end_time" class="fi" value="{{ request('end_time','17:00') }}" style="font-size:.8rem;padding:.4rem .6rem;"/>
              </div>
            </div>
            <button type="submit" class="btn btn-navy btn-sm" style="width:100%;justify-content:center;font-size:.78rem;">Check Availability</button>
          </form>
          @if(session('conflict_result'))
          <div style="margin-top:.75rem;padding:.65rem .875rem;border-radius:.5rem;{{ session('conflict_result.available') ? 'background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;' : 'background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;' }}font-size:.78rem;">
            <div style="display:flex;align-items:center;gap:.4rem;font-weight:700;">
              @if(session('conflict_result.available'))
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              @else
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c.866 1.5-.217 3.374-1.948 3.374H4.645c-1.73 0-2.813-1.874-1.948-3.374L10.051 3.378c.866-1.5 3.032-1.5 3.898 0l7.354 12.748zM12 15.75h.007v.008H12v-.008z"/></svg>
              @endif
              {{ session('conflict_result.message') }}
            </div>
            @if(!session('conflict_result.available') && !empty(session('conflict_result.conflicts')))
            <div style="font-size:.7rem;opacity:.85;padding-left:1.1rem;margin-top:.3rem;">
              @foreach(session('conflict_result.conflicts') as $cf)
              <div>• {{ $cf->event_title }} ({{ date('g:i A', strtotime($cf->start_time)) }}–{{ date('g:i A', strtotime($cf->end_time)) }})</div>
              @endforeach
            </div>
            @endif
          </div>
          @endif
        </div>
      </div>

      {{-- Upcoming Events --}}
      <div class="card" style="overflow:hidden;">
        <div class="ch" style="cursor:pointer;user-select:none;flex-wrap:nowrap;gap:.5rem;" onclick="toggleCard('upevBody','upevChev')">
          <div class="ct" style="min-width:0;">Upcoming Events</div>
          <div style="display:flex;align-items:center;gap:.45rem;flex-shrink:0;">
            <span class="upev-sub-lbl" style="font-size:.72rem;color:#94A3B8;font-weight:500;white-space:nowrap;">Next 30 days</span>
            <svg id="upevChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="15" height="15" style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
            </svg>
          </div>
        </div>
        <div id="upevBody" style="border-top:1px solid #F1F5F9;max-height:220px;overflow-y:auto;">
          @forelse($upcoming as $s)
          <div style="display:flex;align-items:center;gap:.625rem;padding:.6rem 1rem;border-bottom:1px solid #F8FAFC;">
            <div style="text-align:center;min-width:30px;background:#F1F5F9;border-radius:.375rem;padding:.25rem .2rem;flex-shrink:0;">
              <div style="font-size:.85rem;font-weight:800;color:#0f2240;line-height:1;">{{ \Carbon\Carbon::parse($s->event_date)->format('d') }}</div>
              <div style="font-size:.55rem;font-weight:700;color:#94A3B8;text-transform:uppercase;">{{ \Carbon\Carbon::parse($s->event_date)->format('M') }}</div>
            </div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;font-weight:600;color:#1E293B;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $s->event_title }}</div>
              <div style="font-size:.68rem;color:#94A3B8;">
                @if(!empty($s->end_date) && $s->end_date !== $s->event_date)
                  {{ \App\Support\DateRangeHelper::formatDateRange($s->event_date, $s->end_date, 'M d') }} &middot;
                @endif
                {{ date('g:i A', strtotime($s->start_time)) }} – {{ date('g:i A', strtotime($s->end_time)) }}
              </div>
            </div>
            <div style="display:flex;align-items:center;gap:.3rem;flex-shrink:0;">
              <span class="bdg {{ $s->status==='approved' ? 'ba' : 'br' }}" style="font-size:.6rem;">{{ ucfirst($s->status) }}</span>
              @if(empty($s->event_request_id))
              <button type="button" onclick='openEditEventModal(@json($s))' class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;padding:.2rem .35rem;" title="Edit">
                <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
              </button>
              @endif
              <form method="POST" action="{{ route('admin.schedule.destroy', $s->id) }}" onsubmit="return confirm('Remove this event?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;padding:.2rem .35rem;" title="Delete">
                  <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </form>
            </div>
          </div>
          @empty
          <div style="text-align:center;padding:1.5rem;color:#94A3B8;font-size:.8rem;">No upcoming events in the next 30 days.</div>
          @endforelse
        </div>
      </div>

    </div>{{-- /panel row --}}

    <style>
      @media(max-width:768px){
        .sched-panel-grid{ grid-template-columns:1fr !important; }
        .conflict-form-grid{ grid-template-columns:1fr 1fr !important; }
        .conflict-form-grid > div:first-child{ grid-column:1/-1; }
      }
      @media(max-width:600px){
        .cal-header{ padding:.75rem .875rem; }
        .cal-month{ min-width:0; font-size:.9rem; }
        .cal-grid-wrap{ padding:.625rem .45rem .875rem; }
        .cal-day-headers,.cal-cells{ gap:2px; }
        .cal-cell{ min-height:52px !important; padding:.22rem !important; border-radius:.375rem; }
        .cal-cell-num{ width:20px; height:20px; font-size:.68rem; margin-bottom:.18rem; }
        .cal-event-pill{ font-size:.5rem; padding:.1rem .22rem; }
      }
    </style>

    @if(isset($archivedSchedules) && $archivedSchedules->isNotEmpty())
    {{-- Archived Schedules Collapsible Card --}}
    <div class="card" style="overflow:hidden;margin-bottom:1.15rem;">
      <div class="ch" style="cursor:pointer;user-select:none;" onclick="toggleCard('archBody','archChev')">
        <div class="ct">Archived Schedules ({{ $archivedSchedules->count() }})</div>
        <svg id="archChev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="15" height="15" style="color:#94A3B8;transition:transform .2s;flex-shrink:0;">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
        </svg>
      </div>
      <div id="archBody" style="display:none;border-top:1px solid #F1F5F9;max-height:280px;overflow-y:auto;">
        @foreach($archivedSchedules as $as)
        <div class="upev-row">
          <div class="upev-date" style="background:#94A3B8;">
            <div class="upev-day">{{ \Carbon\Carbon::parse($as->event_date)->format('d') }}</div>
            <div class="upev-mon">{{ \Carbon\Carbon::parse($as->event_date)->format('M') }}</div>
          </div>
          <div style="flex:1;min-width:0;">
            <div class="upev-title">{{ $as->event_title }}</div>
            <div class="upev-time">{{ \Carbon\Carbon::parse($as->event_date)->format('M d, Y') }} · {{ date('g:i A', strtotime($as->start_time)) }} – {{ date('g:i A', strtotime($as->end_time)) }}</div>
          </div>
          <div style="display:flex;align-items:center;gap:.35rem;flex-shrink:0;">
            <form method="POST" action="{{ route('admin.schedule.restore', $as->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;">Restore</button>
            </form>
            <form method="POST" action="{{ route('admin.schedule.destroy', $as->id) }}" onsubmit="return confirm('Delete this archived event permanently?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;">Delete</button>
            </form>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ── CALENDAR ── --}}
    <div class="card" style="overflow:hidden;">
      <div class="cal-header">
        <div class="cal-nav">
          <a href="{{ route('admin.schedule.index', ['year'=>$date->copy()->subMonth()->format('Y'),'month'=>$date->copy()->subMonth()->format('n')]) }}"
             class="btn btn-ghost btn-xs">‹</a>
          <span class="cal-month">{{ $date->format('F Y') }}</span>
          <a href="{{ route('admin.schedule.index', ['year'=>$date->copy()->addMonth()->format('Y'),'month'=>$date->copy()->addMonth()->format('n')]) }}"
             class="btn btn-ghost btn-xs">›</a>
          <a href="{{ route('admin.schedule.index') }}" class="btn btn-ghost btn-xs" style="font-size:.68rem;">Today</a>
        </div>
        <span class="cal-count">{{ $schedules->count() }} event{{ $schedules->count()!==1?'s':'' }} this month</span>
      </div>

      {{-- Calendar grid --}}
      <div class="cal-grid-wrap">
        <div class="cal-day-headers">
          @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dh)
          <div class="cal-day-hdr">{{ $dh }}</div>
          @endforeach
        </div>

        @php
          $startDay    = (int) $date->copy()->startOfMonth()->format('w');
          $daysInMonth = (int) $date->daysInMonth;
          $today       = now()->format('Y-m-d');
          $colors      = ['#F59E0B','#3B82F6','#10B981','#8B5CF6','#06B6D4','#EF4444','#F97316','#EC4899','#6366F1'];
        @endphp

        <div class="cal-cells">
          @for($i = 0; $i < $startDay; $i++)
            <div class="cal-cell empty" onclick="openAddEventModal()" style="cursor:pointer;"></div>
          @endfor

          @for($d = 1; $d <= $daysInMonth; $d++)
            @php
              $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
              $dayEvts = $calEvents[$d] ?? [];
              $isToday = $dateStr === $today;
              $isPast  = $dateStr < $today;
              $classes = 'cal-cell';
              if($isToday)         $classes .= ' today';
              elseif($isPast)      $classes .= ' past';
              if(count($dayEvts))  $classes .= ' has-events';
              $clickAction = count($dayEvts)
                ? "openModal('day_{$dateStr}')"
                : "openAddEventModal('{$dateStr}');";
            @endphp
            <div class="{{ $classes }}"
                 onclick="{{ $clickAction }}"
                 style="cursor:pointer;">
              <span class="cal-cell-num">{{ $d }}</span>
              @foreach(array_slice($dayEvts, 0, 2) as $idx => $ev)
                @php
                  $pillColor = $ev->status === 'approved' ? '#10B981' : ($ev->status === 'completed' ? '#94A3B8' : '#3B82F6');
                @endphp
                <span class="cal-event-pill" style="background:{{ $pillColor }};">{{ $ev->event_title }}</span>
              @endforeach
              @if(count($dayEvts) > 2)
                <span class="cal-more">+{{ count($dayEvts)-2 }} more</span>
              @endif
            </div>
          @endfor
        </div>
      </div>

      {{-- Legend --}}
      <div class="cal-legend">
        <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#C6922A;"></span>Today</span>
        <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#10B981;"></span>Approved</span>
        <span class="cal-legend-item"><span class="cal-legend-dot" style="background:#3B82F6;"></span>Reserved</span>
      </div>
    </div>

  </div>{{-- /sched-grid --}}

</div>{{-- /sched-page --}}

{{-- ══ DAY DETAIL MODALS ══ --}}
@foreach($calEvents as $day => $dayEvts)
@php $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day); @endphp
<div id="day_{{ $dateStr }}" class="mback hidden">
  <div class="mbox" style="max-width:460px;">
    <div class="mhead">
      <div>
        <div style="font-size:.9rem;font-weight:800;color:#0f2240;">{{ \Carbon\Carbon::parse($dateStr)->format('l, F d, Y') }}</div>
        <div style="font-size:.72rem;color:#94A3B8;margin-top:.1rem;">{{ count($dayEvts) }} event{{ count($dayEvts)!==1?'s':'' }} scheduled</div>
      </div>
      <button onclick="closeModal('day_{{ $dateStr }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody" style="display:flex;flex-direction:column;gap:.625rem;">
      @foreach($dayEvts as $ev)
      <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.625rem;padding:.875rem 1rem;">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.5rem;">
          <div style="font-size:.875rem;font-weight:700;color:#0f2240;min-width:0;overflow-wrap:anywhere;">{{ $ev->event_title }}</div>
          <div style="display:flex;align-items:center;gap:.35rem;flex-shrink:0;">
            <span class="bdg {{ $ev->status==='approved'?'ba':'br' }}">{{ ucfirst($ev->status) }}</span>
            @if(empty($ev->event_request_id))
              <button type="button" onclick='closeModal("day_{{ $dateStr }}");openEditEventModal(@json($ev))' class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;padding:.2rem .45rem;" title="Edit event">Edit</button>
            @endif
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:.2rem;font-size:.78rem;color:#64748B;">
          @if(!empty($ev->end_date) && $ev->end_date !== $ev->event_date)
          <div style="display:flex;align-items:center;gap:.4rem;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5"/></svg>
            {{ \App\Support\DateRangeHelper::formatDateRange($ev->event_date, $ev->end_date) }}
          </div>
          @endif
          <div style="display:flex;align-items:center;gap:.4rem;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ date('g:i A', strtotime($ev->start_time)) }} – {{ date('g:i A', strtotime($ev->end_time)) }}
          </div>
          @if($ev->organizer_name)
          <div style="display:flex;align-items:center;gap:.4rem;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
            {{ $ev->organizer_name }}
          </div>
          @endif
          @if($ev->notes)
          <div style="display:flex;align-items:flex-start;gap:.4rem;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
            {{ $ev->notes }}
          </div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    <div class="mfoot" style="justify-content:space-between;">
      @php
        $dayHasActive = collect($dayEvts)->contains(fn($e) => in_array($e->status ?? '', ['approved', 'reserved'], true));
      @endphp
      <div>
        @if($dayHasActive)
          <span style="font-size:.72rem;font-weight:700;color:#991B1B;background:#FEE2E2;padding:.3rem .65rem;border-radius:999px;">Date already occupied</span>
        @endif
      </div>
      <div style="display:flex;gap:.5rem;">
        <button onclick="closeModal('day_{{ $dateStr }}')" class="btn btn-ghost btn-sm">Close</button>
        @if(!$dayHasActive)
          <button onclick="closeModal('day_{{ $dateStr }}');openAddEventModal('{{ $dateStr }}')" class="btn btn-navy btn-sm">Add Event</button>
        @endif
      </div>
    </div>
  </div>
</div>
@endforeach

{{-- ══ ADD EVENT MODAL ══ --}}
<div id="addEvent" class="mback hidden">
  <div class="mbox" style="max-width:480px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Add Event to Schedule</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">Saved as a single schedule record (supports single day or date range)</div>
      </div>
      <button onclick="closeModal('addEvent')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.schedule.store') }}">
      @csrf
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">

        <div>
          <label class="fl">Event Title <span style="color:#EF4444;">*</span></label>
          <input name="title" class="fi" required placeholder="e.g. Municipal Sports Clinic"/>
        </div>

        {{-- Date range --}}
        <div>
          <label class="fl">Date Range <span style="color:#EF4444;">*</span></label>
          <div style="display:grid;grid-template-columns:1fr auto 1fr;gap:.5rem;align-items:center;">
            <input type="date" id="addDateFrom" name="date_from" class="fi" required value="{{ now()->format('Y-m-d') }}"
                   onchange="syncDateTo();checkAddEventRange();"/>
            <span style="font-size:.8rem;color:#94A3B8;font-weight:500;text-align:center;">to</span>
            <input type="date" id="addDateTo" name="date_to" class="fi" required value="{{ now()->format('Y-m-d') }}"
                   onchange="checkAddEventRange();"/>
          </div>
          <p style="font-size:.7rem;color:#94A3B8;margin-top:.35rem;">
            For a single day, set both dates the same. For multi-day events, choose a range.
          </p>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div>
            <label class="fl">Start Time <span style="color:#EF4444;">*</span></label>
            <input type="time" name="start" class="fi" value="08:00"/>
          </div>
          <div>
            <label class="fl">End Time <span style="color:#EF4444;">*</span></label>
            <input type="time" name="end" class="fi" value="17:00"/>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div>
            <label class="fl">Organizer / Office</label>
            <input name="org" class="fi" placeholder="e.g. Mayor's Office"/>
          </div>
          <div>
            <label class="fl">Status</label>
            <select name="status" class="fi">
              <option value="approved">Approved</option>
              <option value="reserved">Reserved</option>
            </select>
          </div>
        </div>

        <div>
          <label class="fl">Notes <span style="color:#94A3B8;font-weight:400;">(optional)</span></label>
          <textarea name="notes" class="fi" rows="2" placeholder="Any additional details…"></textarea>
        </div>

        <div id="addEventConflictBox" style="display:none;background:#FEE2E2;border:1px solid #FECACA;border-radius:.5rem;padding:.65rem .85rem;font-size:.76rem;color:#991B1B;"></div>

      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('addEvent')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" id="addEventSubmitBtn" class="btn btn-navy btn-sm">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
          Add to Schedule
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ══ EDIT EVENT MODAL ══ --}}
<div id="editEvent" class="mback hidden">
  <div class="mbox" style="max-width:480px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Edit Scheduled Event</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">Edit an admin-created gymnasium schedule</div>
      </div>
      <button type="button" onclick="closeModal('editEvent')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form id="editEventForm" method="POST" action="">
      @csrf @method('PATCH')
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div>
          <label class="fl">Event Title <span style="color:#EF4444;">*</span></label>
          <input name="title" id="editEventTitle" class="fi" required maxlength="255"/>
        </div>
        <div>
          <label class="fl">Date Range <span style="color:#EF4444;">*</span></label>
          <div style="display:grid;grid-template-columns:1fr auto 1fr;gap:.5rem;align-items:center;">
            <input type="date" id="editDateFrom" name="date_from" class="fi" required onchange="syncEditDateTo()"/>
            <span style="font-size:.8rem;color:#94A3B8;font-weight:500;text-align:center;">to</span>
            <input type="date" id="editDateTo" name="date_to" class="fi" required/>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div>
            <label class="fl">Start Time <span style="color:#EF4444;">*</span></label>
            <input type="time" id="editEventStart" name="start" class="fi" required/>
          </div>
          <div>
            <label class="fl">End Time <span style="color:#EF4444;">*</span></label>
            <input type="time" id="editEventEnd" name="end" class="fi" required/>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div>
            <label class="fl">Organizer / Office</label>
            <input id="editEventOrg" name="org" class="fi"/>
          </div>
          <div>
            <label class="fl">Status</label>
            <select id="editEventStatus" name="status" class="fi">
              <option value="approved">Approved</option>
              <option value="reserved">Reserved</option>
              <option value="completed">Completed</option>
            </select>
          </div>
        </div>
        <div>
          <label class="fl">Notes <span style="color:#94A3B8;font-weight:400;">(optional)</span></label>
          <textarea id="editEventNotes" name="notes" class="fi" rows="2"></textarea>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('editEvent')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>

function toggleCard(bodyId, chevId) {
    var body = document.getElementById(bodyId);
    var chev = document.getElementById(chevId);

    if (!body) return;

    var isOpen = body.style.display !== 'none';
    body.style.display = isOpen ? 'none' : 'block';

    if (chev) {
        chev.style.transform = isOpen
            ? 'rotate(0deg)'
            : 'rotate(180deg)';
    }
}

function initAdminSchedulePanels() {
    var isMobile = window.innerWidth <= 768;
    [
        { body: 'conflictBody', chev: 'conflictChev' },
        { body: 'upevBody',     chev: 'upevChev' },
    ].forEach(function(p) {
        var body = document.getElementById(p.body);
        var chev = document.getElementById(p.chev);
        if (!body) return;
        body.style.display = isMobile ? 'none' : 'block';
        if (chev) chev.style.transform = isMobile ? 'rotate(0deg)' : 'rotate(180deg)';
    });

    @if(session('conflict_result'))
    var cb = document.getElementById('conflictBody');
    var cc = document.getElementById('conflictChev');
    if (cb) cb.style.display = 'block';
    if (cc) cc.style.transform = 'rotate(180deg)';
    @endif
}
initAdminSchedulePanels();

window.ADMIN_BOOKED = @json($occupiedDates ?? []);
var ADMIN_BOOKED = window.ADMIN_BOOKED;

window.openAddEventModal = function(dateStr) {
  var target   = dateStr || '{{ now()->format('Y-m-d') }}';
  var dateFrom = document.getElementById('addDateFrom');
  var dateTo   = document.getElementById('addDateTo');
  if (dateFrom) { dateFrom.value = target; }
  if (dateTo)   { dateTo.value   = target; dateTo.min = target; }
  syncDateTo();
  checkAddEventRange();
  openModal('addEvent');
};

window.syncDateTo = function() {
  var from = document.getElementById('addDateFrom');
  var to   = document.getElementById('addDateTo');
  if (!from || !to) return;
  if (!to.value || to.value < from.value) {
    to.value = from.value;
  }
  to.min = from.value;
};

window.checkAddEventRange = function() {
  var fromEl = document.getElementById('addDateFrom');
  var toEl   = document.getElementById('addDateTo');
  var box    = document.getElementById('addEventConflictBox');
  var btn    = document.getElementById('addEventSubmitBtn');
  if (!fromEl || !toEl || !box) return;

  var ds    = fromEl.value;
  var endDs = (toEl.value && toEl.value >= ds) ? toEl.value : ds;
  if (!ds) {
    box.style.display = 'none';
    if (btn) { btn.disabled = false; btn.style.opacity = ''; btn.style.cursor = ''; }
    return;
  }

  var p1 = ds.split('-').map(Number);
  var p2 = endDs.split('-').map(Number);
  var curMs  = Date.UTC(p1[0], p1[1] - 1, p1[2]);
  var lastMs = Date.UTC(p2[0], p2[1] - 1, p2[2]);
  var hits   = [];
  var guard  = 0;
  var bookedMap = window.ADMIN_BOOKED || {};

  while (curMs <= lastMs && guard < 180) {
    var dObj = new Date(curMs);
    var key = dObj.getUTCFullYear() + '-' + String(dObj.getUTCMonth() + 1).padStart(2, '0') + '-' + String(dObj.getUTCDate()).padStart(2, '0');
    if (bookedMap[key]) {
      bookedMap[key].forEach(function(ev) {
        hits.push(key + ': ' + ev.title + ' (' + ev.time + ')');
      });
    }
    curMs += 86400000;
    guard++;
  }

  if (hits.length > 0) {
    box.style.display = 'block';
    box.innerHTML = '<strong>Cannot add event on an occupied date:</strong> ' + hits.join('; ');
    if (btn) { btn.disabled = true; btn.style.opacity = '.5'; btn.style.cursor = 'not-allowed'; }
  } else {
    box.style.display = 'none';
    box.innerHTML = '';
    if (btn) { btn.disabled = false; btn.style.opacity = ''; btn.style.cursor = ''; }
  }
};

window.syncEditDateTo = function() {
  var from = document.getElementById('editDateFrom');
  var to   = document.getElementById('editDateTo');
  if (!from || !to) return;
  if (!to.value || to.value < from.value) to.value = from.value;
  to.min = from.value;
};

window.openEditEventModal = function(ev) {
  document.getElementById('editEventForm').action = "{{ url('/admin/schedule') }}/" + ev.id;
  document.getElementById('editEventTitle').value = ev.event_title || '';
  document.getElementById('editDateFrom').value   = ev.event_date || '';
  document.getElementById('editDateTo').value     = ev.end_date || ev.event_date || '';
  syncEditDateTo();
  document.getElementById('editEventStart').value  = (ev.start_time || '').substring(0, 5);
  document.getElementById('editEventEnd').value    = (ev.end_time || '').substring(0, 5);
  document.getElementById('editEventOrg').value    = ev.organizer_name || '';
  document.getElementById('editEventStatus').value = ev.status || 'approved';
  document.getElementById('editEventNotes').value  = ev.notes || '';
  openModal('editEvent');
};

// Set min on date_to on page load
(function() {
  var from = document.getElementById('addDateFrom');
  var to   = document.getElementById('addDateTo');
  if (from && to) { to.min = from.value; }
  checkAddEventRange();
})();
</script>

@endsection
