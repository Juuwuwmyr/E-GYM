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
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent;}
body{font-family:'Inter',sans-serif;background:#F4F6FA;color:#1E293B;-webkit-font-smoothing:antialiased;overflow-x:clip;overscroll-behavior-y:contain;font-variant-numeric:tabular-nums;}

/* APP TOP BAR */
.topnav{height:60px;background:linear-gradient(135deg,#0f2240 0%,#17325e 100%);display:flex;align-items:center;padding:0 1.5rem;position:sticky;top:0;z-index:50;box-shadow:0 4px 20px rgba(15,34,64,.16);border-bottom:1px solid rgba(255,255,255,.08);}
.topnav-inner{max-width:1380px;width:100%;margin:0 auto;display:flex;align-items:center;gap:1.25rem;}
.brand{display:flex;align-items:center;gap:.625rem;text-decoration:none;flex-shrink:0;}
.brand-ico{width:34px;height:34px;border-radius:10px;background:rgba(198,146,42,.18);border:1.5px solid rgba(198,146,42,.85);display:flex;align-items:center;justify-content:center;overflow:hidden;}
.brand-name{font-size:.88rem;font-weight:800;color:#fff;line-height:1.1;letter-spacing:-.01em;}
.brand-sub{font-size:.58rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.09em;font-weight:600;margin-top:1px;}
.nav-links{display:flex;align-items:center;gap:.25rem;flex:1;}
.nlink{display:flex;align-items:center;gap:.4rem;padding:.45rem .85rem;border-radius:.55rem;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.68);text-decoration:none;cursor:pointer;border:none;background:transparent;transition:background .15s,color .15s;white-space:nowrap;}
.nlink:hover{background:rgba(255,255,255,.1);color:#fff;}
.nlink.active{background:rgba(255,255,255,.14);color:#fff;box-shadow:inset 0 0 0 1px rgba(255,255,255,.08);}
.nlink.active svg{color:#FBBF24;}
.nlink svg{width:15px;height:15px;flex-shrink:0;}

/* DROPDOWN */
.nd{position:relative;}
.ndrop{position:absolute;top:calc(100% + 8px);left:50%;transform:translateX(-50%);min-width:210px;background:#fff;border:1px solid rgba(15,34,64,.08);border-radius:.875rem;box-shadow:0 12px 36px rgba(15,34,64,.16);padding:.4rem;z-index:60;display:none;}
.ndrop.show{display:block;animation:appPop .14s ease;}
@keyframes appPop{from{opacity:0;transform:translateY(-4px) translateX(-50%)}to{opacity:1;transform:translateY(0) translateX(-50%)}}
.di{display:flex;align-items:center;gap:.55rem;padding:.5rem .75rem;border-radius:.5rem;font-size:.8rem;font-weight:500;color:#374151;text-decoration:none;transition:background .12s;}
.di:hover{background:#F1F5F9;color:#0f2240;}
.di svg{width:14px;height:14px;color:#9CA3AF;flex-shrink:0;}
.dsep{height:1px;background:#F1F5F9;margin:.3rem 0;}

/* NAV RIGHT */
.nav-right{display:flex;align-items:center;gap:.5rem;margin-left:auto;}
.nav-cta{display:inline-flex;align-items:center;gap:.35rem;padding:.42rem .85rem;border-radius:999px;background:linear-gradient(135deg,#C6922A 0%,#b27f1d 100%);color:#fff;font-size:.76rem;font-weight:700;border:none;cursor:pointer;box-shadow:0 2px 10px rgba(198,146,42,.35);transition:transform .12s,filter .15s;white-space:nowrap;font-family:'Inter',sans-serif;}
.nav-cta:hover{filter:brightness(1.06);}
.nav-cta:active{transform:scale(.96);}
.icobtn{width:34px;height:34px;border-radius:.625rem;background:rgba(255,255,255,.08);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.72);transition:background .15s,color .15s;text-decoration:none;position:relative;}
.icobtn:hover{background:rgba(255,255,255,.16);color:#fff;}
.icobtn svg{width:16px;height:16px;}
.rdot{position:absolute;top:5px;right:5px;width:7px;height:7px;background:#EF4444;border-radius:50%;border:1.5px solid #0f2240;}
.ppill{display:flex;align-items:center;gap:.5rem;padding:.25rem .65rem .25rem .28rem;border-radius:999px;background:rgba(255,255,255,.1);cursor:pointer;border:1px solid rgba(255,255,255,.08);transition:background .15s;}
.ppill:hover{background:rgba(255,255,255,.16);}
.ava{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#D4A038 0%,#b27f1d 100%);color:#fff;font-size:.66rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.pname{font-size:.75rem;font-weight:600;color:#fff;line-height:1.15;}
.prole{font-size:.6rem;color:rgba(255,255,255,.5);font-weight:500;}

/* LAYOUT */
.pgbody{padding:1.5rem;max-width:1380px;margin:0 auto;}
.pgtitle{font-size:1.25rem;font-weight:800;color:#0f2240;letter-spacing:-.02em;}
.pgsub{font-size:.8rem;color:#64748B;margin-top:.2rem;}

/* CARD */
.card{background:#fff;border:1px solid rgba(15,34,64,.07);border-radius:1rem;box-shadow:0 1px 3px rgba(15,34,64,.04),0 6px 18px rgba(15,34,64,.025);}
.ch{padding:1rem 1.25rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;gap:.75rem;}
.ct{font-size:.9rem;font-weight:700;color:#0f2240;}

/* STAT */
.stat-card{background:#fff;border:1px solid rgba(15,34,64,.07);border-radius:1rem;padding:1.25rem 1.5rem;box-shadow:0 1px 3px rgba(15,34,64,.04);}

/* TABLE */
.tbl{width:100%;border-collapse:collapse;}
.tbl thead th{font-size:.67rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94A3B8;padding:.75rem 1rem;background:#F8FAFC;border-bottom:1px solid #E2E8F0;text-align:left;white-space:nowrap;}
.tbl tbody td{padding:.85rem 1rem;font-size:.8125rem;border-bottom:1px solid #F1F5F9;color:#374151;vertical-align:middle;}
.tbl tbody tr:hover td{background:#F8FAFC;}
.tbl tbody tr:last-child td{border-bottom:none;}

/* BADGES */
.bdg{display:inline-flex;align-items:center;gap:.25rem;font-size:.64rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:.22rem .6rem;border-radius:999px;}
.bp{background:#FEF3C7;color:#92400E;}
.br{background:#DBEAFE;color:#1E40AF;}
.ba{background:#D1FAE5;color:#065F46;}
.brej{background:#FEE2E2;color:#991B1B;}
.bc2{background:#F1F5F9;color:#475569;}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;font-size:.8125rem;font-weight:600;padding:.52rem 1rem;border-radius:.625rem;border:none;cursor:pointer;text-decoration:none;transition:all .15s;white-space:nowrap;font-family:'Inter',sans-serif;}
.btn:active{transform:scale(.97);}
.btn-xs{font-size:.72rem;padding:.3rem .68rem;border-radius:.5rem;}
.btn-sm{font-size:.78rem;padding:.44rem .85rem;}
.btn-navy{background:#0f2240;color:#fff;}.btn-navy:hover{background:#0a1a30;}
.btn-gold{background:linear-gradient(135deg,#C6922A 0%,#b07e1f 100%);color:#fff;}.btn-gold:hover{filter:brightness(1.06);}
.btn-red{background:#FEE2E2;color:#991B1B;}.btn-red:hover{background:#FECACA;}
.btn-ghost{background:#F1F5F9;color:#374151;border:1px solid #E2E8F0;}.btn-ghost:hover{background:#E2E8F0;}

/* FORM */
.fl{display:block;font-size:.76rem;font-weight:600;color:#374151;margin-bottom:.32rem;}
.fi{width:100%;border:1px solid #E2E8F0;border-radius:.625rem;padding:.55rem .8rem;font-size:.875rem;color:#1E293B;outline:none;font-family:'Inter',sans-serif;transition:border .15s,box-shadow .15s,background .15s;background:#F8FAFC;}
.fi:focus{background:#fff;border-color:#0f2240;box-shadow:0 0 0 3px rgba(15,34,64,.08);}
textarea.fi{resize:vertical;}

/* MODAL */
.mback{position:fixed;inset:0;background:rgba(15,23,42,.52);backdrop-filter:blur(3px);z-index:250;display:flex;align-items:center;justify-content:center;padding:1rem;}
.mbox{background:#fff;border-radius:1.125rem;width:100%;max-width:580px;max-height:90vh;max-height:90dvh;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 24px 64px rgba(15,23,42,.26);}
.mhead{padding:1.1rem 1.5rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;}
.mbody{padding:1.5rem;overflow-y:auto;flex:1;}
.mfoot{padding:.9rem 1.5rem;border-top:1px solid #F1F5F9;display:flex;justify-content:flex-end;gap:.5rem;flex-shrink:0;}

.hidden{display:none!important;}

/* APP TOAST NOTIFICATIONS */
.app-toast{
  position:fixed;top:72px;right:1.25rem;z-index:900;
  max-width:390px;width:calc(100% - 2.5rem);
  border-radius:.875rem;padding:.8rem 1rem;
  display:flex;align-items:flex-start;gap:.65rem;
  box-shadow:0 12px 32px rgba(15,23,42,.16);
  animation:toastIn .22s ease;
}
.app-toast.ok{background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;}
.app-toast.err{background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;}
@keyframes toastIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}

/* ═══════════════════════════════════════════
   APP BOTTOM TAB BAR + FAB (mobile-only ≤860px)
   ═══════════════════════════════════════════ */
.bot-nav{
  display:none;
  position:fixed;bottom:0;left:0;right:0;z-index:200;
  background:rgba(255,255,255,.94);
  backdrop-filter:blur(14px);
  -webkit-backdrop-filter:blur(14px);
  border-top:1px solid rgba(15,34,64,.08);
  box-shadow:0 -6px 24px rgba(15,34,64,.08);
  padding-bottom:env(safe-area-inset-bottom);
}
.bot-nav-inner{
  display:flex;align-items:stretch;
  height:62px;
}

.bot-tab{
  flex:1;min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;
  gap:3px;text-decoration:none;border:none;background:transparent;cursor:pointer;
  font-family:'Inter',sans-serif;padding:.35rem .25rem;
  position:relative;transition:color .15s;
}
.bot-tab-pill{
  display:flex;align-items:center;justify-content:center;
  padding:.26rem .9rem;border-radius:999px;transition:background .15s;
}
.bot-tab svg{width:20px;height:20px;color:#94A3B8;transition:color .15s;}
.bot-tab span{font-size:.63rem;font-weight:600;color:#94A3B8;line-height:1;transition:color .15s;}
.bot-tab.active .bot-tab-pill{background:rgba(15,34,64,.08);}
.bot-tab.active svg{color:#0f2240;}
.bot-tab.active span{color:#0f2240;font-weight:700;}

/* Floating App FAB (above bottom-right) */
.bot-fab{
  display:none;
  position:fixed;
  right:1rem;
  bottom:calc(74px + env(safe-area-inset-bottom));
  height:52px;padding:0 1.15rem;border-radius:999px;
  background:linear-gradient(135deg,#C6922A 0%,#a97920 100%);
  box-shadow:0 8px 24px rgba(198,146,42,.42);
  border:none;cursor:pointer;
  align-items:center;justify-content:center;gap:.4rem;
  color:#fff;font-family:'Inter',sans-serif;font-size:.8rem;font-weight:700;
  transition:transform .15s,box-shadow .15s;
  z-index:190;
}
.bot-fab:active{transform:scale(.94);box-shadow:0 4px 12px rgba(198,146,42,.35);}
.bot-fab svg{width:19px;height:19px;color:#fff;}

/* TOGGLE SWITCH (for sidebar settings) */
.tsw{width:38px;height:21px;border-radius:999px;cursor:pointer;position:relative;border:none;flex-shrink:0;transition:background .2s;}
.tsw.on{background:#0f2240;}
.tsw.off{background:#CBD5E1;}
.tdot{position:absolute;top:2.5px;width:16px;height:16px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.2);transition:left .2s;}
.tsw.on .tdot{left:19px;}
.tsw.off .tdot{left:3px;}

/* Responsive */
@media(max-width:860px){
  .nav-links,.nav-cta{display:none;}
  .pname,.prole{display:none;}
  .ppill{padding:.22rem;}
  .topnav{padding:0 1rem;height:56px;}
  .pgbody{padding:1.1rem 1rem 8rem;}
  .bot-nav{display:block;}
  .bot-fab{display:inline-flex;}
  #profDrop,#orgNotifDrop{position:fixed;top:62px;right:1rem;left:auto;transform:none;z-index:220;max-width:calc(100vw - 2rem);animation:none;}
  .app-toast{top:64px;right:.75rem;left:.75rem;width:auto;max-width:none;}
}

@media(max-width:420px){
  #orgProfilePanel{width:100%!important;}
}

/* Modals as native bottom sheets on phones */
@media(max-width:540px){
  .mback{align-items:flex-end;padding:0;}
  .mbox{max-width:100%!important;border-radius:1.25rem 1.25rem 0 0;max-height:92vh;max-height:92dvh;position:relative;}
  .mbox::before{content:'';display:block;width:38px;height:4px;background:#E2E8F0;border-radius:999px;margin:8px auto 0;flex-shrink:0;}
  .mbody{padding:1rem;}
  .mhead{padding:.75rem 1rem .875rem;}
  .mfoot{padding:.875rem 1rem calc(.875rem + env(safe-area-inset-bottom));flex-wrap:wrap;gap:.5rem;}
  .mfoot .btn{flex:1;justify-content:center;}
  .mfoot-form{flex:1;display:flex;}
  .mfoot-form .btn{width:100%;}
}

@media(max-width:600px){
  .org-stat-grid{grid-template-columns:repeat(2,1fr)!important;}
  .pgheader{flex-direction:column!important;align-items:flex-start!important;}
  .pgheader .btn{align-self:stretch;justify-content:center;}
  .statustabs{overflow-x:auto;flex-wrap:nowrap!important;padding-bottom:.25rem;-webkit-overflow-scrolling:touch;}
  .statustabs a{white-space:nowrap;flex-shrink:0;}
}

/* MOBILE TABLE → CARD  (≤ 768px) */
@media(max-width:768px){
  .tbl thead { display:none; }
  .tbl, .tbl tbody { display:block; width:100%; }
  .tbl tbody tr {
    display:block;background:#fff;border:1px solid rgba(15,34,64,.07);border-radius:.875rem;
    margin:.625rem 0;padding:.875rem 1rem;box-shadow:0 1px 6px rgba(15,34,64,.05);
  }
  .tbl tbody tr:hover { background:#FAFBFF; }
  .tbl tbody td { border-bottom:none !important;display:flex;align-items:flex-start;justify-content:space-between;gap:.5rem;padding:.35rem 0;font-size:.8125rem;color:#374151; }
  .tbl tbody td::before { content:attr(data-label);font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94A3B8;flex-shrink:0;min-width:80px;padding-top:.1rem; }
  .tbl tbody td > *, .tbl tbody td > div { text-align:right; }
  .tbl tbody td:last-child { padding-top:.6rem;margin-top:.35rem;border-top:1px solid #F1F5F9;justify-content:flex-end; }
  .tbl tbody td:last-child::before { display:none; }
  .tbl tbody td:last-child > div  { justify-content:flex-end; }
}
</style>
</head>
<body>

<!-- TOP APP BAR -->
<nav class="topnav">
  <div class="topnav-inner">

    <!-- Brand -->
    <a href="{{ route('organizer.dashboard') }}" class="brand">
        <div class="brand-ico">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:100%;height:100%;object-fit:contain;"/>
        </div>
        <div>
            <div class="brand-name">MGSO-GymSched</div>
            <div class="brand-sub">Organizer App</div>
        </div>
    </a>

    <!-- Nav links -->
    <div class="nav-links">

        <a href="{{ route('organizer.dashboard') }}"
           class="nlink {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
            Home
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
            </div>
        </div>

        <a href="{{ route('organizer.schedule.index') }}"
           class="nlink {{ request()->routeIs('organizer.schedule.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
            Schedule
        </a>

    </div>

    <!-- Right -->
    <div class="nav-right">

        <button type="button" onclick="openModal('submitModal')" class="nav-cta">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Request
        </button>

        <!-- Notifications -->
        @php
            $orgNotifs = collect();
            $orgUnreadCount = 0;
            try {
                $oid = session('organizer_id');
                if ($oid) {
                    $orgNotifs = \Illuminate\Support\Facades\DB::table('event_requests')
                        ->where('organizer_id', $oid)
                        ->whereNull('deleted_at')
                        ->orderByDesc('updated_at')
                        ->limit(6)
                        ->get();
                    $orgUnreadCount = \Illuminate\Support\Facades\DB::table('event_requests')
                        ->where('organizer_id', $oid)
                        ->whereNull('deleted_at')
                        ->whereIn('status', ['approved', 'rejected', 'review'])
                        ->where('updated_at', '>=', now()->subDays(7))
                        ->count();
                }
            } catch (\Throwable) {}
        @endphp
        <div class="nd" style="position:relative;">
            <button type="button" class="icobtn" onclick="toggleDrop('orgNotifDrop')" title="Notifications">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                @if($orgUnreadCount > 0)<span class="rdot"></span>@endif
            </button>
            <div class="ndrop" id="orgNotifDrop" style="min-width:290px;right:0;left:auto;transform:none;">
                <div style="padding:.5rem .75rem .45rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.8rem;font-weight:700;color:#0f2240;">Notifications</span>
                    <span style="font-size:.68rem;color:#94A3B8;">{{ $orgUnreadCount }} recent update{{ $orgUnreadCount===1?'':'s' }}</span>
                </div>
                @forelse($orgNotifs as $on)
                @php
                    $onColor = $on->status === 'approved' ? '#10B981' : ($on->status === 'rejected' ? '#EF4444' : ($on->status === 'review' ? '#3B82F6' : ($on->status === 'cancelled' ? '#94A3B8' : '#F59E0B')));
                @endphp
                <a href="{{ route('organizer.requests.index') }}?q={{ urlencode($on->reference_number) }}" class="di" style="align-items:flex-start;padding:.55rem .75rem;">
                    <span style="width:7px;height:7px;border-radius:50%;background:{{ $onColor }};flex-shrink:0;margin-top:5px;"></span>
                    <div style="min-width:0;flex:1;">
                        <p style="font-size:.75rem;color:#1E293B;line-height:1.35;font-weight:600;overflow-wrap:anywhere;">
                            {{ $on->reference_number }} — {{ \Illuminate\Support\Str::limit($on->event_name, 32) }}
                        </p>
                        <p style="font-size:.67rem;color:#64748B;margin-top:.1rem;">
                            {{ $on->status === 'review' ? 'For Review' : ucfirst($on->status) }} &middot; {{ \Carbon\Carbon::parse($on->updated_at)->diffForHumans() }}
                        </p>
                        @if(!empty($on->admin_remarks))
                        <p style="font-size:.66rem;color:#065F46;margin-top:.15rem;overflow-wrap:anywhere;">{{ \Illuminate\Support\Str::limit($on->admin_remarks, 48) }}</p>
                        @elseif(!empty($on->rejection_reason))
                        <p style="font-size:.66rem;color:#991B1B;margin-top:.15rem;overflow-wrap:anywhere;">{{ \Illuminate\Support\Str::limit($on->rejection_reason, 48) }}</p>
                        @endif
                    </div>
                </a>
                @empty
                <div class="di" style="padding:.85rem;color:#94A3B8;font-size:.78rem;justify-content:center;">No notifications yet</div>
                @endforelse
                <div style="padding:.45rem .75rem;border-top:1px solid #F1F5F9;text-align:center;">
                    <a href="{{ route('organizer.requests.index') }}" style="font-size:.75rem;color:#0f2240;font-weight:600;text-decoration:none;">View all requests &rarr;</a>
                </div>
            </div>
        </div>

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
                <a href="#" onclick="toggleDrop('profDrop');openOrgProfilePanel('profile');return false;" class="di">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    My Profile
                </a>
                <a href="#" onclick="toggleDrop('profDrop');openOrgProfilePanel('settings');return false;" class="di">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Settings
                </a>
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
  </div>
</nav>

<!-- BOTTOM TAB BAR (mobile app nav) -->
<nav class="bot-nav" aria-label="Bottom navigation">
  <div class="bot-nav-inner">

    <a href="{{ route('organizer.dashboard') }}" id="botHomeTab"
       class="bot-tab {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">
      <div class="bot-tab-pill">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
        </svg>
      </div>
      <span>Home</span>
    </a>

    <a href="{{ route('organizer.requests.index') }}"
       class="bot-tab {{ request()->routeIs('organizer.requests.*') ? 'active' : '' }}">
      <div class="bot-tab-pill">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
        </svg>
      </div>
      <span>Requests</span>
    </a>

    <a href="{{ route('organizer.schedule.index') }}" id="botSchedTab"
       class="bot-tab {{ request()->routeIs('organizer.schedule.*') ? 'active' : '' }}">
      <div class="bot-tab-pill">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
        </svg>
      </div>
      <span>Schedule</span>
    </a>

  </div>
</nav>

{{-- FLOATING APP FAB (mobile) --}}
<button class="bot-fab" id="botFab" onclick="openModal('submitModal')" type="button" title="Submit a Request">
  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
  </svg>
  <span>New Request</span>
</button>

{{-- PROFILE / SETTINGS SLIDE-OVER SIDEBAR (matches admin side) --}}
@php
    $orgSettings = session('organizer_settings', [
        'email_notifications' => true,
        'conflict_alerts'     => true,
        'default_start_time'  => '08:00',
        'default_end_time'    => '17:00',
    ]);
    $orgInitials = strtoupper(substr(session('organizer_name', 'O'), 0, 2));
@endphp
<div id="orgProfileOverlay" onclick="closeOrgProfilePanel()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:999;"></div>

<div id="orgProfilePanel"
     style="position:fixed;top:0;right:-420px;width:380px;height:100vh;height:100dvh;background:#fff;z-index:1000;
            box-shadow:-8px 0 32px rgba(0,0,0,.15);display:flex;flex-direction:column;
            transition:right .3s cubic-bezier(.4,0,.2,1);overflow:hidden;">

    {{-- Panel header --}}
    <div style="background:#0f2240;padding:1.25rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.875rem;min-width:0;">
            <div style="width:44px;height:44px;border-radius:50%;background:#C6922A;color:#fff;font-size:1rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                {{ $orgInitials }}
            </div>
            <div style="min-width:0;">
                <div style="font-size:.9rem;font-weight:800;color:#fff;overflow-wrap:anywhere;">{{ session('organizer_name', 'Organizer') }}</div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.5);margin-top:.1rem;">Organizer — MGSO-GymSched</div>
            </div>
        </div>
        <button type="button" onclick="closeOrgProfilePanel()"
                style="background:rgba(255,255,255,.1);border:none;cursor:pointer;width:30px;height:30px;border-radius:.375rem;color:#fff;font-size:1.1rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            &times;
        </button>
    </div>

    {{-- Tabs --}}
    <div style="display:flex;border-bottom:1px solid #E2E8F0;flex-shrink:0;overflow-x:auto;">
        <button type="button" id="optab-profile" onclick="switchOrgPanelTab('profile')"
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:700;border:none;cursor:pointer;border-bottom:2px solid #0f2240;color:#0f2240;background:#fff;white-space:nowrap;transition:all .15s;">
            Profile
        </button>
        <button type="button" id="optab-password" onclick="switchOrgPanelTab('password')"
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:600;border:none;cursor:pointer;border-bottom:2px solid transparent;color:#94A3B8;background:#fff;white-space:nowrap;transition:all .15s;">
            Password
        </button>
        <button type="button" id="optab-settings" onclick="switchOrgPanelTab('settings')"
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:600;border:none;cursor:pointer;border-bottom:2px solid transparent;color:#94A3B8;background:#fff;white-space:nowrap;transition:all .15s;">
            Settings
        </button>
    </div>

    {{-- Scrollable body --}}
    <div style="flex:1;overflow-y:auto;">

        {{-- Profile Tab --}}
        <div id="oppanel-profile" style="padding:1.5rem;">
            <form method="POST" action="{{ route('organizer.profile.update') }}">
                @csrf

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Full Name</label>
                    <input name="name" class="fi" value="{{ session('organizer_name', '') }}"
                           placeholder="Your full name" required/>
                </div>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Email Address</label>
                    <input type="email" name="email" class="fi" value="{{ session('organizer_email', '') }}"
                           placeholder="your@email.com" required/>
                </div>

                <div style="margin-bottom:1.5rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Role</label>
                    <input class="fi" value="Organizer — Event Portal" readonly
                           style="background:#F9FAFB;cursor:not-allowed;color:#94A3B8;"/>
                </div>

                <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Save Profile
                </button>
            </form>

            <div style="border-top:1px solid #E2E8F0;margin-top:1.5rem;padding-top:1.5rem;">
                <div style="font-size:.78rem;font-weight:700;color:#374151;margin-bottom:.75rem;">Quick Links</div>
                <a href="{{ route('organizer.dashboard') }}" style="display:flex;align-items:center;gap:.6rem;padding:.6rem .75rem;border-radius:.375rem;background:#F8FAFC;border:1px solid #E2E8F0;text-decoration:none;margin-bottom:.5rem;">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#0f2240" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    <span style="font-size:.8rem;font-weight:600;color:#374151;">Dashboard</span>
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="margin-left:auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('organizer.requests.index') }}" style="display:flex;align-items:center;gap:.6rem;padding:.6rem .75rem;border-radius:.375rem;background:#F8FAFC;border:1px solid #E2E8F0;text-decoration:none;margin-bottom:.5rem;">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#0f2240" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    <span style="font-size:.8rem;font-weight:600;color:#374151;">My Event Requests</span>
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="margin-left:auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('organizer.schedule.index') }}" style="display:flex;align-items:center;gap:.6rem;padding:.6rem .75rem;border-radius:.375rem;background:#F8FAFC;border:1px solid #E2E8F0;text-decoration:none;">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#0f2240" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    <span style="font-size:.8rem;font-weight:600;color:#374151;">Gymnasium Schedule</span>
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2" style="margin-left:auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

        {{-- Password Tab --}}
        <div id="oppanel-password" style="padding:1.5rem;display:none;">
            <form method="POST" action="{{ route('organizer.password.update') }}">
                @csrf

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Current Password</label>
                    <input type="password" name="current_password" class="fi" placeholder="Enter current password" required/>
                </div>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">New Password</label>
                    <input type="password" name="new_password" class="fi" placeholder="Min. 8 characters" required/>
                </div>

                <div style="margin-bottom:1.25rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="fi" placeholder="Repeat new password" required/>
                </div>

                <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:.5rem;padding:.7rem 1rem;font-size:.75rem;color:#92400E;display:flex;gap:.5rem;margin-bottom:1.25rem;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    Password must be at least 8 characters long.
                </div>

                <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    Update Password
                </button>
            </form>
        </div>

        {{-- Settings Tab --}}
        <div id="oppanel-settings" style="padding:1.25rem 1.5rem;display:none;">
            <form method="POST" action="{{ route('organizer.settings.update') }}">
                @csrf

                <div style="font-size:.8rem;font-weight:700;color:#0f2240;margin-bottom:.875rem;">Portal Preferences</div>

                <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.75rem;border-radius:.5rem;background:#F8FAFC;border:1px solid #E2E8F0;margin-bottom:.625rem;">
                    <div>
                        <div style="font-size:.8rem;font-weight:600;color:#1E293B;">Email Notifications</div>
                        <div style="font-size:.68rem;color:#94A3B8;margin-top:.1rem;">Receive status updates on event requests</div>
                    </div>
                    <input type="hidden" name="email_notifications" id="inp_email_notifications" value="{{ !empty($orgSettings['email_notifications']) ? '1' : '0' }}"/>
                    <button type="button" class="tsw {{ !empty($orgSettings['email_notifications']) ? 'on' : 'off' }}"
                            onclick="toggleOrgSetting(this, 'inp_email_notifications')">
                        <span class="tdot"></span>
                    </button>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.75rem;border-radius:.5rem;background:#F8FAFC;border:1px solid #E2E8F0;margin-bottom:1.125rem;">
                    <div>
                        <div style="font-size:.8rem;font-weight:600;color:#1E293B;">Conflict Warnings</div>
                        <div style="font-size:.68rem;color:#94A3B8;margin-top:.1rem;">Alert when selected date has bookings</div>
                    </div>
                    <input type="hidden" name="conflict_alerts" id="inp_conflict_alerts" value="{{ !empty($orgSettings['conflict_alerts']) ? '1' : '0' }}"/>
                    <button type="button" class="tsw {{ !empty($orgSettings['conflict_alerts']) ? 'on' : 'off' }}"
                            onclick="toggleOrgSetting(this, 'inp_conflict_alerts')">
                        <span class="tdot"></span>
                    </button>
                </div>

                <div style="font-size:.8rem;font-weight:700;color:#0f2240;margin-bottom:.75rem;">Default Event Time</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.25rem;">
                    <div>
                        <label class="fl" style="font-size:.73rem;">Start Time</label>
                        <input type="time" name="default_start_time" class="fi" value="{{ $orgSettings['default_start_time'] ?? '08:00' }}"/>
                    </div>
                    <div>
                        <label class="fl" style="font-size:.73rem;">End Time</label>
                        <input type="time" name="default_end_time" class="fi" value="{{ $orgSettings['default_end_time'] ?? '17:00' }}"/>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Save Settings
                </button>
            </form>
        </div>

    </div>

    {{-- Footer --}}
    <div style="padding:1rem 1.5rem;border-top:1px solid #E2E8F0;flex-shrink:0;">
        <form method="POST" action="{{ route('organizer.logout') }}">
            @csrf
            <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:.5rem;padding:.6rem;border-radius:.375rem;background:#FEE2E2;border:none;cursor:pointer;color:#991B1B;font-size:.8rem;font-weight:700;font-family:inherit;transition:background .15s;"
                    onmouseover="this.style.background='#FECACA'"
                    onmouseout="this.style.background='#FEE2E2'">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                Sign Out
            </button>
        </form>
    </div>
</div>

<!-- APP TOAST NOTIFICATIONS -->
@if(session('success'))
<div id="appToast" class="app-toast ok" role="status">
    <svg style="flex-shrink:0;margin-top:1px;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <span style="flex:1;font-size:.8125rem;font-weight:600;line-height:1.4;">{{ session('success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;font-size:1.1rem;line-height:1;cursor:pointer;opacity:.7;">&times;</button>
</div>
@elseif(session('error') || $errors->any())
<div id="appToast" class="app-toast err" role="alert">
    <svg style="flex-shrink:0;margin-top:1px;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c-.866 1.5-.217 3.374-1.948 3.374H4.645c-1.73 0-2.813-1.874-1.948-3.374L10.051 3.378c.866-1.5 3.032-1.5 3.898 0l7.354 12.748zM12 15.75h.007v.008H12v-.008z"/></svg>
    <span style="flex:1;font-size:.8125rem;font-weight:600;line-height:1.4;">{{ session('error') ?: $errors->first() }}</span>
    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;font-size:1.1rem;line-height:1;cursor:pointer;opacity:.7;">&times;</button>
</div>
@endif

<!-- PAGE CONTENT -->
<main>
    @yield('content')
</main>

<script>
function toggleDrop(id) {
    const all = ['reqDrop','profDrop','orgNotifDrop'];
    all.forEach(d => { if (d !== id) document.getElementById(d)?.classList.remove('show'); });
    document.getElementById(id)?.classList.toggle('show');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nd') && !e.target.closest('.ppill') && !e.target.closest('.icobtn')) {
        ['reqDrop','profDrop','orgNotifDrop'].forEach(d => document.getElementById(d)?.classList.remove('show'));
    }
});
function openOrgProfilePanel(tab) {
    document.getElementById('orgProfilePanel').style.right = '0';
    document.getElementById('orgProfileOverlay').style.display = 'block';
    document.body.style.overflow = 'hidden';
    switchOrgPanelTab(tab || 'profile');
}
function closeOrgProfilePanel() {
    document.getElementById('orgProfilePanel').style.right = '-420px';
    document.getElementById('orgProfileOverlay').style.display = 'none';
    document.body.style.overflow = '';
}
function switchOrgPanelTab(tab) {
    ['profile','password','settings'].forEach(function(t) {
        var btn = document.getElementById('optab-' + t);
        var panel = document.getElementById('oppanel-' + t);
        var active = t === tab;
        if (btn) {
            btn.style.borderBottomColor = active ? '#0f2240' : 'transparent';
            btn.style.color             = active ? '#0f2240' : '#94A3B8';
            btn.style.fontWeight        = active ? '700' : '600';
        }
        if (panel) panel.style.display = active ? 'block' : 'none';
    });
}
function toggleOrgSetting(btn, inputId) {
    var isOn = btn.classList.contains('on');
    btn.classList.toggle('on', !isOn);
    btn.classList.toggle('off', isOn);
    var inp = document.getElementById(inputId);
    if (inp) inp.value = isOn ? '0' : '1';
}
function openModal(id)  { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.mback').forEach(m => m.classList.add('hidden'));
        closeOrgProfilePanel();
    }
});
document.addEventListener('DOMContentLoaded', () => {
    var toast = document.getElementById('appToast');
    if (toast) {
        setTimeout(() => {
            toast.style.transition = 'opacity .3s, transform .3s';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-6px)';
            setTimeout(() => toast.remove(), 320);
        }, 5000);
    }
});
</script>
</body>
</html>
