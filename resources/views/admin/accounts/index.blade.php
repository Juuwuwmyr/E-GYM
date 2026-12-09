@extends('admin.layouts.app')
@section('title','Accounts')
@section('breadcrumb','Accounts')
@section('content')

<style>
/* ═══════════════════════════════════════════════════════════════════════════
   ACCOUNTS PAGE - MODERN CLEAN DESIGN
   ═══════════════════════════════════════════════════════════════════════════ */

/* Page container */
.acc-page {
  padding: 1.5rem 2rem 3rem;
  max-width: 1440px;
  margin: 0 auto;
}
@media (max-width: 1024px) { .acc-page { padding: 1.25rem 1.5rem 2.5rem; } }
@media (max-width: 768px)  { .acc-page { padding: 1rem 1rem 6rem; } }

/* ═══════════════════════════════════════════════════════════════════════════
   TOOLBAR / HEADER
   ═══════════════════════════════════════════════════════════════════════════ */
.acc-toolbar {
  position: static;
  padding: .25rem 0 1rem;
  margin-bottom: .75rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
}
@media (max-width: 600px) {
  .acc-toolbar { flex-direction: column; align-items: stretch; }
  .acc-toolbar .btn { width: 100%; justify-content: center; }
}

.acc-toolbar-title h1 {
  font-size: 1.25rem;
  font-weight: 800;
  color: #0f2240;
  margin: 0;
  line-height: 1.3;
}
.acc-toolbar-title p {
  font-size: .8rem;
  color: #64748B;
  margin: .2rem 0 0;
}

/* Add Account Button */
.btn-add-account {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .65rem 1.25rem;
  background: linear-gradient(135deg, #0f2240 0%, #1a365d 100%);
  color: #fff;
  border: none;
  border-radius: .75rem;
  font-size: .8125rem;
  font-weight: 600;
  cursor: pointer;
  transition: all .2s ease;
  box-shadow: 0 2px 8px rgba(15, 34, 64, .25);
}
.btn-add-account:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 16px rgba(15, 34, 64, .35);
}
.btn-add-account:active {
  transform: translateY(0);
}
.btn-add-account svg {
  width: 14px;
  height: 14px;
}

/* ═══════════════════════════════════════════════════════════════════════════
   STATS CARDS
   ═══════════════════════════════════════════════════════════════════════════ */
.acc-stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1rem;
  margin-bottom: 1.5rem;
}
@media (max-width: 900px) {
  .acc-stats { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
  .acc-stats { grid-template-columns: repeat(2, 1fr); gap: .75rem; }
}

.acc-stat {
  position: relative;
  background: #fff;
  border: 1px solid rgba(15, 34, 64, .06);
  border-radius: 1rem;
  padding: 1.25rem 1rem;
  display: flex;
  flex-direction: column;
  gap: .35rem;
  box-shadow: 0 1px 3px rgba(15, 34, 64, .04), 0 8px 24px rgba(15, 34, 64, .03);
  transition: transform .2s ease, box-shadow .2s ease;
  overflow: hidden;
}
.acc-stat::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--stat-color, #0f2240), transparent);
  opacity: .6;
}
.acc-stat:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(15, 34, 64, .08), 0 12px 32px rgba(15, 34, 64, .05);
}

.acc-stat-num {
  font-size: 1.75rem;
  font-weight: 800;
  color: var(--stat-color, #0f2240);
  line-height: 1;
  letter-spacing: -.025em;
}
.acc-stat-lbl {
  font-size: .7rem;
  font-weight: 700;
  color: #94A3B8;
  text-transform: uppercase;
  letter-spacing: .08em;
}

/* Stat color variants */
.acc-stat--total { --stat-color: #0f2240; }
.acc-stat--admin { --stat-color: #3B82F6; }
.acc-stat--staff { --stat-color: #10B981; }
.acc-stat--active { --stat-color: #8B5CF6; }

/* ═══════════════════════════════════════════════════════════════════════════
   SEARCH & FILTER BAR
   ═══════════════════════════════════════════════════════════════════════════ */
.acc-search {
  background: #fff;
  border: 1px solid rgba(15, 34, 64, .06);
  border-radius: 1rem;
  padding: 1rem 1.25rem;
  display: flex;
  align-items: center;
  gap: .875rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 1px 3px rgba(15, 34, 64, .04), 0 8px 24px rgba(15, 34, 64, .03);
  flex-wrap: wrap;
}

.sbox-acc {
  display: flex;
  align-items: center;
  gap: .625rem;
  background: #F8FAFC;
  border: 1.5px solid #E2E8F0;
  border-radius: .75rem;
  padding: .6rem 1rem;
  flex: 1;
  min-width: 200px;
  transition: border-color .2s ease, box-shadow .2s ease;
}
.sbox-acc:focus-within {
  border-color: #3B82F6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
}
.sbox-acc input {
  background: transparent;
  border: none;
  outline: none;
  font-size: .875rem;
  color: #1E293B;
  width: 100%;
  font-family: 'Inter', sans-serif;
}
.sbox-acc input::placeholder {
  color: #94A3B8;
}
.sbox-acc svg {
  width: 16px;
  height: 16px;
  color: #94A3B8;
  flex-shrink: 0;
}

/* Clear search button */
.search-clear {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 20px;
  height: 20px;
  background: #E2E8F0;
  border-radius: 50%;
  color: #64748B;
  text-decoration: none;
  transition: background .15s ease;
}
.search-clear:hover {
  background: #CBD5E1;
  color: #475569;
}

/* Role filter dropdown */
.acc-filter-wrap {
  position: relative;
  flex-shrink: 0;
}
@media (max-width: 600px) {
  .sbox-acc { min-width: 0; width: 100%; flex: 1 1 100%; }
  .acc-filter-wrap, .acc-filter-select { width: 100%; }
}
.acc-filter-select {
  appearance: none;
  -webkit-appearance: none;
  padding: .6rem 2.5rem .6rem 1rem;
  border: 1.5px solid #E2E8F0;
  border-radius: .75rem;
  font-size: .8125rem;
  font-weight: 600;
  color: #374151;
  background: #F8FAFC;
  cursor: pointer;
  outline: none;
  font-family: 'Inter', sans-serif;
  transition: border-color .2s ease, box-shadow .2s ease;
  min-width: 130px;
}
.acc-filter-select:hover {
  border-color: #CBD5E1;
}
.acc-filter-select:focus {
  border-color: #3B82F6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
}
.acc-filter-icon {
  position: absolute;
  right: .75rem;
  top: 50%;
  transform: translateY(-50%);
  pointer-events: none;
  width: 14px;
  height: 14px;
  color: #64748B;
}

/* ═══════════════════════════════════════════════════════════════════════════
   TABLE STYLING (DESKTOP)
   ═══════════════════════════════════════════════════════════════════════════ */
.acc-table-wrap {
  background: #fff;
  border: 1px solid rgba(15, 34, 64, .06);
  border-radius: 1rem;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(15, 34, 64, .04), 0 8px 24px rgba(15, 34, 64, .03);
}

.acc-table {
  width: 100%;
  border-collapse: collapse;
}
.acc-table thead {
  background: linear-gradient(to bottom, #F8FAFC, #F1F5F9);
}
.acc-table thead th {
  padding: .875rem 1rem;
  font-size: .7rem;
  font-weight: 700;
  color: #64748B;
  text-transform: uppercase;
  letter-spacing: .06em;
  text-align: left;
  border-bottom: 1px solid #E2E8F0;
}
.acc-table thead th:first-child { padding-left: 1.5rem; }
.acc-table thead th:last-child { padding-right: 1.5rem; text-align: right; }

.acc-table tbody tr {
  transition: background .15s ease;
}
.acc-table tbody tr:hover {
  background: #FAFBFC;
}
.acc-table tbody tr:not(:last-child) td {
  border-bottom: 1px solid #F1F5F9;
}

.acc-table tbody td {
  padding: 1rem;
  font-size: .8125rem;
  color: #475569;
  vertical-align: middle;
}
.acc-table tbody td:first-child { padding-left: 1.5rem; }
.acc-table tbody td:last-child { padding-right: 1.5rem; }

/* User cell with avatar */
.acc-user-cell {
  display: flex;
  align-items: center;
  gap: .875rem;
}
.acc-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: linear-gradient(135deg, #0f2240 0%, #1a365d 100%);
  color: #fff;
  font-size: .8rem;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 2px 8px rgba(15, 34, 64, .15);
}
.acc-avatar--admin {
  background: linear-gradient(135deg, #1D4ED8 0%, #3B82F6 100%);
}
.acc-avatar--staff {
  background: linear-gradient(135deg, #059669 0%, #10B981 100%);
}

.acc-user-info {
  min-width: 0;
}
.acc-user-name {
  font-size: .875rem;
  font-weight: 700;
  color: #1E293B;
  line-height: 1.3;
}
.acc-user-you {
  display: inline-block;
  font-size: .65rem;
  font-weight: 700;
  color: #fff;
  background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
  padding: .15rem .4rem;
  border-radius: .25rem;
  margin-left: .35rem;
  text-transform: uppercase;
  letter-spacing: .03em;
}

/* Email column */
.acc-email {
  color: #64748B;
  font-size: .8125rem;
}

/* ═══════════════════════════════════════════════════════════════════════════
   ROLE BADGES
   ═══════════════════════════════════════════════════════════════════════════ */
.role-badge {
  display: inline-flex;
  align-items: center;
  gap: .35rem;
  padding: .4rem .75rem;
  border-radius: 2rem;
  font-size: .7rem;
  font-weight: 700;
  letter-spacing: .02em;
  text-transform: uppercase;
}
.role-badge svg {
  width: 12px;
  height: 12px;
}

.role-admin {
  background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
  color: #1D4ED8;
  border: 1px solid rgba(29, 78, 216, .15);
}
.role-staff {
  background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
  color: #059669;
  border: 1px solid rgba(5, 150, 105, .15);
}

/* ═══════════════════════════════════════════════════════════════════════════
   STATUS INDICATORS
   ═══════════════════════════════════════════════════════════════════════════ */
.status-badge {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  padding: .35rem .65rem;
  border-radius: 2rem;
  font-size: .75rem;
  font-weight: 600;
}

.status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  display: inline-block;
  position: relative;
}
.status-on {
  background: #10B981;
  box-shadow: 0 0 0 2px rgba(16, 185, 129, .2);
}
.status-on::after {
  content: '';
  position: absolute;
  inset: -2px;
  border-radius: 50%;
  background: rgba(16, 185, 129, .3);
  animation: pulse 2s ease-in-out infinite;
}
.status-off {
  background: #CBD5E1;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.4); opacity: 0; }
}

.status-active {
  color: #059669;
  background: #ECFDF5;
}
.status-inactive {
  color: #64748B;
  background: #F1F5F9;
}

/* Last login */
.acc-last-login {
  font-size: .8rem;
  color: #94A3B8;
  white-space: nowrap;
}

/* ═══════════════════════════════════════════════════════════════════════════
   ACTION BUTTONS
   ═══════════════════════════════════════════════════════════════════════════ */
.acc-actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: .4rem;
  flex-wrap: wrap;
}

.acc-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .3rem;
  padding: .4rem .65rem;
  border: none;
  border-radius: .5rem;
  font-size: .7rem;
  font-weight: 600;
  cursor: pointer;
  transition: all .15s ease;
  font-family: 'Inter', sans-serif;
}
.acc-btn svg {
  width: 13px;
  height: 13px;
}

/* Button variants */
.acc-btn--edit {
  background: #F1F5F9;
  color: #475569;
}
.acc-btn--edit:hover {
  background: #E2E8F0;
  color: #1E293B;
}

.acc-btn--activate {
  background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
  color: #059669;
  border: 1px solid rgba(5, 150, 105, .15);
}
.acc-btn--activate:hover {
  background: #D1FAE5;
  box-shadow: 0 2px 6px rgba(5, 150, 105, .2);
}

.acc-btn--deactivate {
  background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
  color: #B45309;
  border: 1px solid rgba(180, 83, 9, .15);
}
.acc-btn--deactivate:hover {
  background: #FDE68A;
  box-shadow: 0 2px 6px rgba(180, 83, 9, .2);
}

.acc-btn--reset {
  background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
  color: #1D4ED8;
  border: 1px solid rgba(29, 78, 216, .15);
}
.acc-btn--reset:hover {
  background: #DBEAFE;
  box-shadow: 0 2px 6px rgba(29, 78, 216, .2);
}

.acc-btn--delete {
  background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
  color: #DC2626;
  border: 1px solid rgba(220, 38, 38, .15);
}
.acc-btn--delete:hover {
  background: #FECACA;
  box-shadow: 0 2px 6px rgba(220, 38, 38, .2);
}

/* Table footer */
.acc-table-footer {
  padding: .875rem 1.5rem;
  border-top: 1px solid #F1F5F9;
  background: #FAFBFC;
  font-size: .8rem;
  color: #64748B;
}

/* Empty state */
.acc-empty {
  text-align: center;
  padding: 4rem 2rem;
  color: #94A3B8;
}
.acc-empty svg {
  width: 48px;
  height: 48px;
  margin-bottom: 1rem;
  opacity: .5;
}
.acc-empty-text {
  font-size: .9rem;
  font-weight: 500;
}

/* ═══════════════════════════════════════════════════════════════════════════
   MOBILE CARDS
   ═══════════════════════════════════════════════════════════════════════════ */
.acc-card-list {
  display: none;
  flex-direction: column;
  gap: 1rem;
}
@media (max-width: 768px) {
  .acc-table-wrap { display: none; }
  .acc-card-list  { display: flex; }
}

.acc-card {
  background: #fff;
  border: 1px solid rgba(15, 34, 64, .06);
  border-radius: 1rem;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(15, 34, 64, .04), 0 8px 24px rgba(15, 34, 64, .03);
  transition: transform .2s ease, box-shadow .2s ease;
}
.acc-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(15, 34, 64, .08);
}

.acc-card-click {
  padding: 1rem 1.25rem;
  cursor: pointer;
}
.acc-card-click:focus-visible {
  outline: 2px solid #C6922A;
  outline-offset: 2px;
}
.acc-card-name {
  font-size: .9375rem;
  font-weight: 700;
  color: #1E293B;
  line-height: 1.3;
  overflow-wrap: anywhere;
}
.acc-card-email {
  font-size: .8rem;
  color: #64748B;
  margin-top: .15rem;
  overflow-wrap: anywhere;
}

/* Detail modal action bar — tidy 2-column grid on phones */
@media(max-width:540px){
  .acc-actions-mfoot{display:grid!important;grid-template-columns:1fr 1fr;gap:.5rem;}
  .acc-actions-mfoot > .btn,
  .acc-actions-mfoot > form,
  .acc-actions-mfoot > form .btn{width:100%;}
}

/* ═══════════════════════════════════════════════════════════════════════════
   MODAL DIALOGS
   ═══════════════════════════════════════════════════════════════════════════ */
.acc-modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(15x: 1; min-width: 82px; justify-content: center; font-size: .75rem; }

/* Role badge colors */
.role-admin     { background: #EFF6FF; color: #1D4ED8; }
.role-organizer { background: #F0FDF4; color: #15803D; }

/* Status dot */
.status-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
.status-on  { background: #10B981; }
.status-off { background: #CBD5E1; }

/* Dark mode */
html[data-theme="dark"] .acc-search { background: #212121 !important; border-color: #2F2F2F !important; }
html[data-theme="dark"] .sbox-acc { background: #161616 !important; border-color: #353535 !important; }
html[data-theme="dark"] .sbox-acc input { color: #F2F2F2 !important; }
html[data-theme="dark"] .acc-filter-select { background: #161616 !important; border-color: #353535 !important; color: #F2F2F2 !important; }
html[data-theme="dark"] .role-admin { background: rgba(59,130,246,.16) !important; color: #93C5FD !important; border: 1px solid rgba(59,130,246,.3); }
html[data-theme="dark"] .role-organizer { background: rgba(16,185,129,.16) !important; color: #6EE7B7 !important; border: 1px solid rgba(16,185,129,.3); }
html[data-theme="dark"] .acc-page button[style*="background:#EFF6FF"] { background: rgba(59,130,246,.18) !important; color: #93C5FD !important; border: 1px solid rgba(59,130,246,.3) !important; }
html[data-theme="dark"] .acc-page button[style*="background:#FEE2E2"] { background: rgba(239,68,68,.18) !important; color: #FCA5A5 !important; border: 1px solid rgba(239,68,68,.3) !important; }
html[data-theme="dark"] .acc-page button[style*="background:#FEF3C7"] { background: rgba(245,158,11,.18) !important; color: #FCD34D !important; border: 1px solid rgba(245,158,11,.3) !important; }
html[data-theme="dark"] .acc-page button[style*="background:#D1FAE5"] { background: rgba(16,185,129,.18) !important; color: #6EE7B7 !important; border: 1px solid rgba(16,185,129,.3) !important; }
</style>

<div class="acc-page">

  {{-- Toolbar --}}
  <div class="acc-toolbar">
    <div>
      <h1 class="pgtitle" style="font-size:1.1rem;">User Accounts</h1>
      <p class="pgsub" style="font-size:.75rem;">Manage administrator and organizer accounts.</p>
    </div>
    <button onclick="openModal('addAccount')" class="btn btn-navy btn-sm">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Add Account
    </button>
  </div>

  {{-- Stats — horizontal scrollable row --}}
  <div style="overflow-x:auto;margin-bottom:1.5rem;padding-bottom:.25rem;">
    <div style="display:flex;gap:.75rem;min-width:max-content;">
      @foreach([
        ['Total',      $counts['total'],     '#6366F1'],
        ['Admins',     $counts['admin'],     '#3B82F6'],
        ['Organizers', $counts['organizer'], '#10B981'],
        ['Active',     $counts['active'],    '#8B5CF6'],
      ] as [$label, $val, $color])
      <div style="background:#fff;border:1px solid #E2E8F0;border-radius:.75rem;padding:.875rem 1.25rem;min-width:130px;display:flex;align-items:center;gap:.75rem;">
        <div style="width:32px;height:32px;border-radius:.5rem;background:{{ $color }}15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <div style="width:9px;height:9px;border-radius:50%;background:{{ $color }};"></div>
        </div>
        <div>
          <div style="font-size:1.4rem;font-weight:800;color:{{ $color }};line-height:1;">{{ $val }}</div>
          <div style="font-size:.7rem;font-weight:600;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-top:.1rem;">{{ $label }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  {{-- Search + Role filter --}}
  <form method="GET" action="{{ route('admin.accounts.index') }}" class="acc-search">
    <div class="sbox-acc" style="flex:1;">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
      <input name="q" value="{{ request('q') }}" placeholder="Search by name or email…" autocomplete="off"/>
      @if(request('q') || request('role'))
        <a href="{{ route('admin.accounts.index') }}" style="color:#94A3B8;text-decoration:none;display:flex;align-items:center;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </a>
      @endif
    </div>
    <div style="position:relative;flex-shrink:0;">
      <select name="role" onchange="this.form.submit()"
              style="appearance:none;-webkit-appearance:none;padding:.48rem 2.1rem .48rem .8rem;border:1px solid #E2E8F0;border-radius:.5rem;font-size:.8rem;font-weight:500;color:#374151;background:#F8FAFC;cursor:pointer;outline:none;font-family:'Inter',sans-serif;">
        <option value="">All Roles</option>
        <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Admin</option>
        <option value="organizer" {{ request('role')==='organizer'?'selected':'' }}>Organizer</option>
      </select>
      <svg style="position:absolute;right:.5rem;top:50%;transform:translateY(-50%);pointer-events:none;width:12px;height:12px;color:#64748B;"
           fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
      </svg>
    </div>
    <button type="submit" style="display:none;"></button>
  </form>

  {{-- ══ DESKTOP TABLE ══ --}}
  <div class="card acc-table-wrap" style="overflow:hidden;">
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th>Account</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Last Login</th>
          <th>Actions</th>
        </tr></thead>
        <tbody>
          @forelse($accounts as $a)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:.75rem;">
                <div style="width:34px;height:34px;border-radius:50%;background:#0f2240;color:#fff;font-size:.75rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  {{ strtoupper(substr($a->name,0,2)) }}
                </div>
                <div>
                  <div style="font-size:.8125rem;font-weight:600;color:#1E293B;">{{ $a->name }}</div>
                  @if($a->id == session('admin_id'))
                    <div style="font-size:.68rem;color:#C6922A;font-weight:600;">You</div>
                  @endif
                </div>
              </div>
            </td>
            <td style="font-size:.8rem;color:#374151;">{{ $a->email }}</td>
            <td>
              <span class="bdg {{ $a->role==='admin' ? 'role-admin' : 'role-organizer' }}" style="font-size:.68rem;">
                {{ $a->role === 'admin' ? 'Administrator' : ($a->role === 'organizer' ? 'Organizer' : ucfirst($a->role)) }}
              </span>
            </td>
            <td>
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.78rem;color:{{ $a->is_active ? '#10B981' : '#94A3B8' }};font-weight:600;">
                <span class="status-dot {{ $a->is_active ? 'status-on' : 'status-off' }}"></span>
                {{ $a->is_active ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td style="font-size:.78rem;color:#94A3B8;white-space:nowrap;">
              {{ $a->last_login_at ? \Carbon\Carbon::parse($a->last_login_at)->diffForHumans() : 'Never' }}
            </td>
            <td>
              <div style="display:flex;gap:.3rem;flex-wrap:wrap;">
                <button onclick="openModal('edit_{{ $a->id }}')" class="btn btn-ghost btn-xs">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                  Edit
                </button>
                <form method="POST" action="{{ route('admin.accounts.toggle', $a->id) }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-xs" style="{{ $a->is_active ? 'background:#FEF3C7;color:#92400E;' : 'background:#D1FAE5;color:#065F46;' }}">
                    {{ $a->is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                </form>
                <button onclick="openModal('reset_{{ $a->id }}')" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                  Reset PW
                </button>
                @if($a->id != session('admin_id'))
                <form method="POST" action="{{ route('admin.accounts.destroy', $a->id) }}"
                      onsubmit="return confirm('Remove this account? This cannot be undone.')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;">
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                  </button>
                </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">No accounts found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="padding:.75rem 1.25rem;border-top:1px solid #F1F5F9;background:#F8FAFC;">
      <span style="font-size:.78rem;color:#94A3B8;">Showing {{ $accounts->firstItem() ?? 0 }}–{{ $accounts->lastItem() ?? 0 }} of {{ $accounts->total() }} accounts</span>
    </div>
  </div>

  {{-- ══ MOBILE CARDS ══ --}}
  <div class="acc-card-list">
    @forelse($accounts as $a)
    <div class="acc-card acc-card-click" role="button" tabindex="0" onclick="openModal('view_{{ $a->id }}')"
         onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openModal('view_{{ $a->id }}');}">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.55rem;">
        <span class="bdg {{ $a->role==='admin' ? 'role-admin' : 'role-organizer' }}" style="display:inline-flex;align-items:center;gap:.3rem;font-size:.68rem;">
          @if($a->role === 'admin')
          <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink:0;"><path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 00-1.032 0 11.209 11.209 0 01-7.877 3.08.75.75 0 00-.722.515A12.74 12.74 0 002.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 00.374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 00-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08z" clip-rule="evenodd"/></svg>
          @else
          <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink:0;"><path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd"/></svg>
          @endif
          {{ $a->role === 'admin' ? 'Administrator' : ($a->role === 'organizer' ? 'Organizer' : ucfirst($a->role)) }}
        </span>
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.68rem;font-weight:700;padding:.22rem .65rem;border-radius:999px;flex-shrink:0;background:{{ $a->is_active ? '#D1FAE5' : '#F3F4F6' }};color:{{ $a->is_active ? '#065F46' : '#374151' }};">
          <span style="width:5px;height:5px;border-radius:50%;flex-shrink:0;background:{{ $a->is_active ? '#10B981' : '#9CA3AF' }};"></span>
          {{ $a->is_active ? 'Active' : 'Inactive' }}
        </span>
      </div>
      <div class="acc-card-name">
        {{ $a->name }}
        @if($a->id==session('admin_id'))
        <span style="display:inline-flex;align-items:center;font-size:.62rem;font-weight:700;color:#92400E;background:#FEF3C7;padding:.12rem .45rem;border-radius:999px;vertical-align:middle;margin-left:.3rem;">You</span>
        @endif
      </div>
      <div class="acc-card-email" style="display:flex;align-items:center;gap:.3rem;white-space:nowrap;overflow:hidden;">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="#94A3B8" style="flex-shrink:0;"><path d="M1.5 8.67v8.58a3 3 0 003 3h15a3 3 0 003-3V8.67l-8.928 5.493a3 3 0 01-3.144 0L1.5 8.67z"/><path d="M22.5 6.908V6.75a3 3 0 00-3-3h-15a3 3 0 00-3 3v.158l9.714 5.978a1.5 1.5 0 001.572 0L22.5 6.908z"/></svg>
        <span style="overflow:hidden;text-overflow:ellipsis;">{{ $a->email }}</span>
      </div>

      <div style="display:flex;align-items:center;flex-wrap:wrap;gap:.35rem .9rem;margin-top:.6rem;padding-top:.55rem;border-top:1px dashed #F1F5F9;">
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;color:#64748B;white-space:nowrap;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="#94A3B8" style="flex-shrink:0;"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd"/></svg>
          {{ $a->last_login_at ? 'Last login ' . \Carbon\Carbon::parse($a->last_login_at)->diffForHumans() : 'Never logged in' }}
        </span>
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;color:#64748B;white-space:nowrap;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="#94A3B8" style="flex-shrink:0;"><path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 017.5 3v1.5h9V3A.75.75 0 0118 3v1.5h.75a3 3 0 013 3v11.25a3 3 0 01-3 3H5.25a3 3 0 01-3-3V7.5a3 3 0 013-3H6V3a.75.75 0 01.75-.75zm13.5 9a1.5 1.5 0 00-1.5-1.5H5.25a1.5 1.5 0 00-1.5 1.5v7.5a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-7.5z" clip-rule="evenodd"/></svg>
          Joined {{ $a->created_at ? \Carbon\Carbon::parse($a->created_at)->format('M d, Y') : '—' }}
        </span>
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">No accounts found.</div>
    @endforelse
  </div>

  @include('partials.pagination', ['paginator' => $accounts])

</div>

{{-- ══ ADD ACCOUNT MODAL ══ --}}
<div id="addAccount" class="mback hidden">
  <div class="mbox" style="max-width:440px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Add New Account</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">Create an administrator or organizer account</div>
      </div>
      <button onclick="closeModal('addAccount')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.accounts.store') }}">
      @csrf
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div>
          <label class="fl">Full Name <span style="color:#EF4444;">*</span></label>
          <input name="name" class="fi" required placeholder="e.g. Juan dela Cruz"/>
        </div>
        <div>
          <label class="fl">Email Address <span style="color:#EF4444;">*</span></label>
          <input type="email" name="email" class="fi" required placeholder="user@mgso.gov.ph"/>
        </div>
        <div>
          <label class="fl">Role <span style="color:#EF4444;">*</span></label>
          <select name="role" class="fi" required>
            <option value="">Select role…</option>
            <option value="admin">Administrator — Full access</option>
            <option value="organizer">Organizer — Event portal access</option>
          </select>
        </div>
        <div>
          <label class="fl">Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="password" class="fi" required placeholder="Min. 8 characters"/>
        </div>
        <div>
          <label class="fl">Confirm Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="password_confirmation" class="fi" required placeholder="Repeat password"/>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('addAccount')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Create Account</button>
      </div>
    </form>
  </div>
</div>

{{-- ══ VIEW / EDIT / RESET PW MODALS per account ══ --}}
@foreach($accounts as $a)

<div id="view_{{ $a->id }}" class="mback hidden">
  <div class="mbox" style="max-width:460px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">{{ $a->name }} @if($a->id==session('admin_id')) <span style="font-size:.7rem;color:#C6922A;">(You)</span> @endif</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">{{ $a->email }}</div>
      </div>
      <button onclick="closeModal('view_{{ $a->id }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <div class="mbody">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem;">
        <div style="background:#F8FAFC;border:1px solid #F1F5F9;border-radius:.6rem;padding:.6rem .8rem;min-width:0;">
          <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.25rem;">Role</div>
          <span class="bdg {{ $a->role==='admin' ? 'role-admin' : 'role-organizer' }}" style="font-size:.68rem;">
            {{ $a->role === 'admin' ? 'Administrator' : ($a->role === 'organizer' ? 'Organizer' : ucfirst($a->role)) }}
          </span>
        </div>
        <div style="background:#F8FAFC;border:1px solid #F1F5F9;border-radius:.6rem;padding:.6rem .8rem;min-width:0;">
          <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.25rem;">Status</div>
          <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.78rem;color:{{ $a->is_active ? '#10B981' : '#94A3B8' }};font-weight:600;">
            <span class="status-dot {{ $a->is_active ? 'status-on' : 'status-off' }}"></span>
            {{ $a->is_active ? 'Active' : 'Inactive' }}
          </span>
        </div>
        <div style="grid-column:1/-1;background:#F8FAFC;border:1px solid #F1F5F9;border-radius:.6rem;padding:.6rem .8rem;min-width:0;">
          <div style="font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.25rem;">Last Login</div>
          <div style="font-size:.84rem;font-weight:600;color:#1E293B;">
            {{ $a->last_login_at ? \Carbon\Carbon::parse($a->last_login_at)->format('M d, Y g:i A') : 'Never' }}
          </div>
        </div>
      </div>
    </div>
    <div class="mfoot acc-actions-mfoot">
      <button type="button" onclick='closeModal("view_{{ $a->id }}");openModal("edit_{{ $a->id }}")' class="btn btn-ghost btn-sm">Edit Account</button>
      <form method="POST" action="{{ route('admin.accounts.toggle', $a->id) }}" style="display:inline;">
        @csrf @method('PATCH')
        <button type="submit" class="btn btn-sm" style="background:{{ $a->is_active ? '#FEF3C7' : '#D1FAE5' }};color:{{ $a->is_active ? '#92400E' : '#065F46' }};">
          {{ $a->is_active ? 'Deactivate' : 'Activate' }}
        </button>
      </form>
      <button type="button" onclick='closeModal("view_{{ $a->id }}");openModal("reset_{{ $a->id }}")' class="btn btn-sm" style="background:#EFF6FF;color:#1D4ED8;">Reset PW</button>
      @if($a->id != session('admin_id'))
      <form method="POST" action="{{ route('admin.accounts.destroy', $a->id) }}"
            onsubmit="return confirm('Remove this account? This cannot be undone.')" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-sm" style="background:#FEE2E2;color:#991B1B;">Delete</button>
      </form>
      @endif
      <button type="button" onclick="closeModal('view_{{ $a->id }}')" class="btn btn-ghost btn-sm">Close</button>
    </div>
  </div>
</div>

<div id="edit_{{ $a->id }}" class="mback hidden">
  <div class="mbox" style="max-width:420px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Edit Account</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">{{ $a->email }}</div>
      </div>
      <button onclick="closeModal('edit_{{ $a->id }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.accounts.update', $a->id) }}">
      @csrf @method('PATCH')
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div>
          <label class="fl">Full Name</label>
          <input name="name" class="fi" value="{{ $a->name }}" required/>
        </div>
        <div>
          <label class="fl">Email Address</label>
          <input type="email" name="email" class="fi" value="{{ $a->email }}" required/>
        </div>
        <div>
          <label class="fl">Role</label>
          <select name="role" class="fi" {{ $a->id==session('admin_id') ? 'disabled' : '' }}>
            <option value="admin" {{ $a->role==='admin' ? 'selected' : '' }}>Administrator</option>
            <option value="organizer" {{ $a->role==='organizer' ? 'selected' : '' }}>Organizer</option>
          </select>
          @if($a->id==session('admin_id'))
            <input type="hidden" name="role" value="{{ $a->role }}"/>
            <p style="font-size:.7rem;color:#94A3B8;margin-top:.25rem;">You cannot change your own role.</p>
          @endif
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('edit_{{ $a->id }}')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<div id="reset_{{ $a->id }}" class="mback hidden">
  <div class="mbox" style="max-width:400px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Reset Password</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">{{ $a->name }}</div>
      </div>
      <button onclick="closeModal('reset_{{ $a->id }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.accounts.reset-password', $a->id) }}">
      @csrf @method('PATCH')
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:.5rem;padding:.7rem 1rem;font-size:.8rem;color:#92400E;display:flex;gap:.5rem;">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
          The user will need to use the new password on their next login.
        </div>
        <div>
          <label class="fl">New Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="new_password" class="fi" required placeholder="Min. 8 characters"/>
        </div>
        <div>
          <label class="fl">Confirm New Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="new_password_confirmation" class="fi" required placeholder="Repeat password"/>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('reset_{{ $a->id }}')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Reset Password</button>
      </div>
    </form>
  </div>
</div>

@endforeach

@endsection
