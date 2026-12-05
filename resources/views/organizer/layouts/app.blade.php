<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title','My Portal') — MGSO-GymSched</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Inter',sans-serif;background:#F1F5F9;color:#1E293B;-webkit-font-smoothing:antialiased;}

/* NAV */
.topnav{height:56px;background:#0f2240;display:flex;align-items:center;padding:0 1.5rem;gap:1.5rem;position:sticky;top:0;z-index:50;box-shadow:0 2px 8px rgba(0,0,0,.2);}
.brand{display:flex;align-items:center;gap:.625rem;text-decoration:none;flex-shrink:0;}
.brand-ico{width:30px;height:30px;border-radius:50%;background:rgba(198,146,42,.2);border:1.5px solid #C6922A;display:flex;align-items:center;justify-content:center;overflow:hidden;}
.brand-name{font-size:.85rem;font-weight:800;color:#fff;line-height:1;}
.brand-sub{font-size:.58rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.09em;font-weight:600;}
.nav-links{display:flex;align-items:center;gap:.125rem;flex:1;}
.nlink{display:flex;align-items:center;gap:.35rem;padding:.4rem .8rem;border-radius:.375rem;font-size:.8rem;font-weight:500;color:rgba(255,255,255,.65);text-decoration:none;cursor:pointer;border:none;background:transparent;transition:background .15s,color .15s;white-space:nowrap;}
.nlink:hover,.nlink.active{background:rgba(255,255,255,.1);color:#fff;}
.nlink.active{color:#C6922A;}
.nlink svg{width:14px;height:14px;flex-shrink:0;}

/* DROPDOWN */
.nd{position:relative;}
.ndrop{position:absolute;top:calc(100% + 6px);left:50%;transform:translateX(-50%);min-width:200px;background:#fff;border:1px solid #E2E8F0;border-radius:.625rem;box-shadow:0 8px 32px rgba(0,0,0,.12);padding:.35rem;z-index:60;display:none;}
.ndrop.show{display:block;}
.di{display:flex;align-items:center;gap:.5rem;padding:.45rem .7rem;border-radius:.375rem;font-size:.8rem;font-weight:500;color:#374151;text-decoration:none;transition:background .12s;}
.di:hover{background:#F1F5F9;color:#0f2240;}
.di svg{width:13px;height:13px;color:#9CA3AF;flex-shrink:0;}
.dsep{height:1px;background:#F1F5F9;margin:.25rem 0;}

/* NAV RIGHT */
.nav-right{display:flex;align-items:center;gap:.4rem;margin-left:auto;}
.icobtn{width:32px;height:32px;border-radius:.375rem;background:rgba(255,255,255,.07);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.65);transition:background .15s,color .15s;text-decoration:none;}
.icobtn:hover{background:rgba(255,255,255,.14);color:#fff;}
.icobtn svg{width:16px;height:16px;}
.ppill{display:flex;align-items:center;gap:.45rem;padding:.25rem .6rem .25rem .3rem;border-radius:999px;background:rgba(255,255,255,.08);cursor:pointer;border:none;transition:background .15s;}
.ppill:hover{background:rgba(255,255,255,.14);}
.ava{width:26px;height:26px;border-radius:50%;background:#C6922A;color:#fff;font-size:.62rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.pname{font-size:.75rem;font-weight:600;color:#fff;}
.prole{font-size:.6rem;color:rgba(255,255,255,.4);font-weight:500;}

/* BREADBAR */
.breadbar{background:#fff;border-bottom:1px solid #E2E8F0;padding:.55rem 1.5rem;display:flex;align-items:center;justify-content:space-between;}
.bc{display:flex;align-items:center;gap:.35rem;font-size:.73rem;color:#94A3B8;}
.bc a{color:#94A3B8;text-decoration:none;}.bc a:hover{color:#0f2240;}
.bcsep{color:#CBD5E1;}
.bccur{color:#1E293B;font-weight:600;}

/* LAYOUT */
.pgbody{padding:1.75rem 1.5rem;max-width:1380px;margin:0 auto;}
.pgtitle{font-size:1.25rem;font-weight:800;color:#0f2240;letter-spacing:-.02em;}
.pgsub{font-size:.8rem;color:#94A3B8;margin-top:.2rem;}

/* CARD */
.card{background:#fff;border:1px solid #E2E8F0;border-radius:.75rem;}
.ch{padding:1rem 1.25rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;gap:.75rem;}
.ct{font-size:.875rem;font-weight:700;color:#1E293B;}

/* STAT */
.stat-card{background:#fff;border:1px solid #E2E8F0;border-radius:.75rem;padding:1.25rem 1.5rem;}

/* TABLE */
.tbl{width:100%;border-collapse:collapse;}
.tbl thead th{font-size:.67rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;padding:.7rem 1rem;background:#F8FAFC;border-bottom:1px solid #E2E8F0;text-align:left;white-space:nowrap;}
.tbl tbody td{padding:.8rem 1rem;font-size:.8125rem;border-bottom:1px solid #F1F5F9;color:#374151;vertical-align:middle;}
.tbl tbody tr:hover td{background:#FAFAFA;}
.tbl tbody tr:last-child td{border-bottom:none;}

/* BADGES */
.bdg{display:inline-flex;align-items:center;gap:.25rem;font-size:.63rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:.18rem .55rem;border-radius:999px;}
.bp{background:#FEF3C7;color:#92400E;}
.br{background:#DBEAFE;color:#1E40AF;}
.ba{background:#D1FAE5;color:#065F46;}
.brej{background:#FEE2E2;color:#991B1B;}
.bc2{background:#F3F4F6;color:#374151;}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;font-size:.8125rem;font-weight:600;padding:.5rem 1rem;border-radius:.375rem;border:none;cursor:pointer;text-decoration:none;transition:all .15s;white-space:nowrap;font-family:'Inter',sans-serif;}
.btn-xs{font-size:.7rem;padding:.25rem .6rem;}
.btn-sm{font-size:.75rem;padding:.38rem .75rem;}
.btn-navy{background:#0f2240;color:#fff;}.btn-navy:hover{background:#0a1a30;}
.btn-gold{background:#C6922A;color:#fff;}.btn-gold:hover{background:#a97920;}
.btn-red{background:#FEE2E2;color:#991B1B;}.btn-red:hover{background:#FECACA;}
.btn-ghost{background:#F1F5F9;color:#374151;border:1px solid #E2E8F0;}.btn-ghost:hover{background:#E2E8F0;}

/* FORM */
.fl{display:block;font-size:.78rem;font-weight:600;color:#374151;margin-bottom:.3rem;}
.fi{width:100%;border:1px solid #E2E8F0;border-radius:.375rem;padding:.5rem .75rem;font-size:.875rem;color:#1E293B;outline:none;font-family:'Inter',sans-serif;transition:border .15s,box-shadow .15s;background:#fff;}
.fi:focus{border-color:#0f2240;box-shadow:0 0 0 3px rgba(15,34,64,.08);}
textarea.fi{resize:vertical;}

/* MODAL */
.mback{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:200;display:flex;align-items:center;justify-content:center;padding:1rem;}
.mbox{background:#fff;border-radius:.875rem;width:100%;max-width:580px;max-height:90vh;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 20px 60px rgba(0,0,0,.2);}
.mhead{padding:1.1rem 1.5rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;}
.mbody{padding:1.5rem;overflow-y:auto;flex:1;}
.mfoot{padding:.9rem 1.5rem;border-top:1px solid #F1F5F9;display:flex;justify-content:flex-end;gap:.5rem;flex-shrink:0;}

.hidden{display:none!important;}

/* ═══════════════════════════════════════════
   BOTTOM NAV BAR  (mobile-only ≤860px)
   ═══════════════════════════════════════════ */
.bot-nav{
  display:none;
  position:fixed;bottom:0;left:0;right:0;z-index:200;
  background:#fff;
  border-top:1px solid #E2E8F0;
  box-shadow:0 -4px 20px rgba(0,0,0,.08);
  padding-bottom:env(safe-area-inset-bottom);
}
.bot-nav-inner{
  display:flex;align-items:stretch;
  height:62px;
  position:relative;
}

/* Regular tabs */
.bot-tab{
  flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;
  gap:3px;text-decoration:none;border:none;background:transparent;cursor:pointer;
  font-family:'Inter',sans-serif;padding:.35rem .25rem;
  position:relative;transition:background .12s;
  -webkit-tap-highlight-color:transparent;
}
.bot-tab:active{background:#F8FAFC;}
.bot-tab svg{width:21px;height:21px;color:#94A3B8;transition:color .15s;}
.bot-tab span{font-size:.62rem;font-weight:600;color:#94A3B8;line-height:1;transition:color .15s;}
.bot-tab.active svg{color:#0f2240;}
.bot-tab.active span{color:#0f2240;}
.bot-tab.active::before{
  content:'';position:absolute;top:0;left:20%;right:20%;
  height:2.5px;background:#C6922A;border-radius:0 0 3px 3px;
}

/* FAB spacer — keeps two tabs on each side */
.bot-fab-spacer{
  flex:1;pointer-events:none;
}

/* FAB — floating action button */
.bot-fab{
  position:absolute;
  left:50%;transform:translateX(-50%);
  bottom:calc(14px + env(safe-area-inset-bottom));
  width:56px;height:56px;border-radius:50%;
  background:linear-gradient(135deg,#C6922A 0%,#a97920 100%);
  box-shadow:0 4px 20px rgba(198,146,42,.5);
  border:none;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  -webkit-tap-highlight-color:transparent;
  transition:transform .15s,box-shadow .15s;
  z-index:10;
}
.bot-fab:active{
  transform:translateX(-50%) scale(.93);
  box-shadow:0 2px 10px rgba(198,146,42,.4);
}
.bot-fab svg{width:26px;height:26px;color:#fff;transition:transform .2s;}
.bot-fab.open svg{transform:rotate(45deg);}

/* Responsive */
@media(max-width:860px){
  .nav-links{display:none;}
  .pname,.prole{display:none;}
  .ppill{padding:.25rem;}
  .topnav{padding:0 1rem;gap:.75rem;}
  .pgbody{padding:1.25rem 1rem 6rem;}   /* clear the bottom nav */
  .bot-nav{display:block;}
}

/* Modals full-screen on mobile */
@media(max-width:540px){
  .mback{padding:.35rem .35rem calc(.35rem + env(safe-area-inset-bottom));}
  .mbox{max-width:100%!important;border-radius:.75rem .75rem 0 0;max-height:92vh;}
  .mbody{padding:1rem;}
  .mhead,.mfoot{padding:.875rem 1rem;}
  .mfoot{flex-wrap:wrap;gap:.5rem;}
  .mfoot .btn{flex:1;justify-content:center;}
}

/* Stat grid: 2 cols on small */
@media(max-width:600px){
  .org-stat-grid{grid-template-columns:repeat(2,1fr)!important;}
}

/* Page header stack */
@media(max-width:600px){
  .pgheader{flex-direction:column!important;align-items:flex-start!important;}
  .pgheader .btn{align-self:stretch;justify-content:center;}
}

/* Status tabs scroll */
@media(max-width:600px){
  .statustabs{overflow-x:auto;flex-wrap:nowrap!important;padding-bottom:.25rem;-webkit-overflow-scrolling:touch;}
  .statustabs a{white-space:nowrap;flex-shrink:0;}
}

/* Breadbar date hidden on mobile */
@media(max-width:600px){
  .breadbar-date{display:none;}
  .breadbar{padding:.55rem 1rem;}
}

/* ═══════════════════════════════════════════════
   MOBILE TABLE → CARD  (≤ 768px)
   ═══════════════════════════════════════════════ */
@media(max-width:768px){
  .tbl thead { display:none; }
  .tbl, .tbl tbody { display:block; width:100%; }

  .tbl tbody tr {
    display:block;
    background:#fff;
    border:1px solid #E2E8F0;
    border-radius:.75rem;
    margin:.625rem 0;
    padding:.875rem 1rem;
    box-shadow:0 1px 6px rgba(0,0,0,.05);
  }
  .tbl tbody tr:hover { background:#FAFBFF; }
  .tbl tbody td { border-bottom:none !important; }

  .tbl tbody td {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:.5rem;
    padding:.35rem 0;
    font-size:.8125rem;
    color:#374151;
  }
  .tbl tbody td::before {
    content: attr(data-label);
    font-size:.68rem;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.06em;
    color:#94A3B8;
    flex-shrink:0;
    min-width:80px;
    padding-top:.1rem;
  }
  .tbl tbody td > * { text-align:right; }
  .tbl tbody td > div { text-align:right; }

  /* Actions row — no label, buttons flush right */
  .tbl tbody td:last-child {
    padding-top:.6rem;
    margin-top:.35rem;
    border-top:1px solid #F1F5F9;
    justify-content:flex-end;
  }
  .tbl tbody td:last-child::before { display:none; }
  .tbl tbody td:last-child > div  { justify-content:flex-end; }
}
</style>
</head>
<body>

<!-- TOP NAV -->
<nav class="topnav">

    <!-- Brand -->
    <a href="{{ route('organizer.dashboard') }}" class="brand">
        <div class="brand-ico">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:100%;height:100%;object-fit:contain;"/>
        </div>
        <div>
            <div class="brand-name">MGSO-GymSched</div>
            <div class="brand-sub">Organizer Portal</div>
        </div>
    </a>

    <!-- Nav links -->
    <div class="nav-links">

        <a href="{{ route('organizer.dashboard') }}"
           class="nlink {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
            Dashboard
        </a>

        <div class="nd">
            <button class="nlink {{ request()->routeIs('organizer.requests.*') ? 'active' : '' }}"
                    onclick="toggleDrop('reqDrop')">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                My Requests
                <svg width="9" height="9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </button>
            <div class="ndrop" id="reqDrop">
                <a href="{{ route('organizer.requests.index') }}" class="di">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                    All My Requests
                </a>
                <a href="{{ route('organizer.requests.index') }}?status=pending" class="di">
                    <span style="width:7px;height:7px;border-radius:50%;background:#F59E0B;flex-shrink:0;display:inline-block;"></span>
                    Pending
                </a>
                <a href="{{ route('organizer.requests.index') }}?status=approved" class="di">
                    <span style="width:7px;height:7px;border-radius:50%;background:#10B981;flex-shrink:0;display:inline-block;"></span>
                    Approved
                </a>
                <a href="{{ route('organizer.requests.index') }}?status=rejected" class="di">
                    <span style="width:7px;height:7px;border-radius:50%;background:#EF4444;flex-shrink:0;display:inline-block;"></span>
                    Rejected
                </a>
                <div class="dsep"></div>
                <a href="{{ route('organizer.dashboard') }}#schedule" class="di">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    Gym Schedule
                </a>
            </div>
        </div>

    </div>

    <!-- Right -->
    <div class="nav-right">

        <!-- Back to site -->
        <a href="{{ url('/') }}" class="icobtn" title="Back to public site">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
        </a>

        <div style="width:1px;height:22px;background:rgba(255,255,255,.12);"></div>

        <!-- Profile dropdown -->
        <div class="nd">
            <button class="ppill" onclick="toggleDrop('profDrop')">
                @php $initials = strtoupper(substr(session('organizer_name','?'), 0, 1)); @endphp
                <div class="ava">{{ $initials }}</div>
                <div style="text-align:left;">
                    <div class="pname">{{ session('organizer_name') }}</div>
                    <div class="prole">Organizer</div>
                </div>
                <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="rgba(255,255,255,.5)" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </button>
            <div class="ndrop" id="profDrop" style="right:0;left:auto;transform:none;min-width:190px;">
                <div style="padding:.5rem .75rem;border-bottom:1px solid #F1F5F9;">
                    <p style="font-size:.8rem;font-weight:700;color:#1E293B;">{{ session('organizer_name') }}</p>
                    <p style="font-size:.7rem;color:#94A3B8;">{{ session('organizer_email') }}</p>
                </div>
                <a href="{{ route('organizer.requests.index') }}" class="di">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    My Requests
                </a>
                <div class="dsep"></div>
                <form method="POST" action="{{ route('organizer.logout') }}" style="display:contents;">
                    @csrf
                    <button type="submit" class="di" style="color:#DC2626;width:100%;text-align:left;cursor:pointer;background:none;border:none;font-family:inherit;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</nav>

<!-- BOTTOM NAV + FAB (mobile only) -->
<nav class="bot-nav" aria-label="Bottom navigation">
  <div class="bot-nav-inner">

    {{-- Tab 1: Dashboard --}}
    <a href="{{ route('organizer.dashboard') }}"
       class="bot-tab {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
      </svg>
      <span>Home</span>
    </a>

    {{-- Tab 2: My Requests --}}
    <a href="{{ route('organizer.requests.index') }}"
       class="bot-tab {{ request()->routeIs('organizer.requests.*') ? 'active' : '' }}">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
      </svg>
      <span>Requests</span>
    </a>

    {{-- FAB spacer (center) --}}
    <div class="bot-fab-spacer"></div>

    {{-- Tab 3: Schedule --}}
    <a href="{{ route('organizer.dashboard') }}#schedule"
       class="bot-tab">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
      </svg>
      <span>Schedule</span>
    </a>

    {{-- Tab 4: Profile / logout --}}
    <button class="bot-tab" onclick="toggleDrop('profDrop')" type="button">
      <div style="width:26px;height:26px;border-radius:50%;background:#C6922A;color:#fff;font-size:.65rem;font-weight:800;display:flex;align-items:center;justify-content:center;">
        {{ strtoupper(substr(session('organizer_name','?'), 0, 1)) }}
      </div>
      <span>Me</span>
    </button>

    {{-- FAB (floats above center) --}}
    <button class="bot-fab" id="botFab" onclick="openModal('submitModal')" type="button" title="Submit a Request">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
      </svg>
    </button>

  </div>
</nav>

<!-- BREADCRUMB BAR -->
<div class="breadbar">
    <div class="bc">
        <a href="{{ route('organizer.dashboard') }}">Portal</a>
        <span class="bcsep">/</span>
        <span class="bccur">@yield('title','Dashboard')</span>
    </div>
    <div style="font-size:.73rem;color:#94A3B8;" class="breadbar-date">{{ now()->format('F d, Y — g:i A') }}</div>
</div>

<!-- FLASH MESSAGES -->
@if(session('success'))
<div style="padding:.6rem 1.5rem;background:#D1FAE5;border-bottom:1px solid #A7F3D0;">
    <div style="max-width:1380px;margin:0 auto;display:flex;align-items:center;gap:.5rem;font-size:.8125rem;color:#065F46;font-weight:500;">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
</div>
@endif
@if(session('error'))
<div style="padding:.6rem 1.5rem;background:#FEE2E2;border-bottom:1px solid #FECACA;">
    <div style="max-width:1380px;margin:0 auto;font-size:.8125rem;color:#991B1B;font-weight:500;">{{ session('error') }}</div>
</div>
@endif

<!-- PAGE CONTENT -->
<main>
    @yield('content')
</main>

<script>
function toggleDrop(id) {
    const all = ['reqDrop','profDrop'];
    all.forEach(d => { if (d !== id) document.getElementById(d)?.classList.remove('show'); });
    document.getElementById(id)?.classList.toggle('show');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nd') && !e.target.closest('.ppill')) {
        ['reqDrop','profDrop'].forEach(d => document.getElementById(d)?.classList.remove('show'));
    }
});
function openModal(id)  { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') document.querySelectorAll('.mback').forEach(m => m.classList.add('hidden'));
});
</script>
</body>
</html>
