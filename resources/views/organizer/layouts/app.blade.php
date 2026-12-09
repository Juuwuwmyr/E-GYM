<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title','My Portal') — MGSO-GymSched</title>
@include('partials.pwa-head')
<script>
(function(){try{if(localStorage.getItem('mgso_theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com"></script>
<style>
/* ═══════════════════════════════════════════════════════════════════════
   MGSO-GymSched — ORGANIZER PORTAL 
   Clean • Modern • User-Friendly Design
   ═══════════════════════════════════════════════════════════════════════ */

/* ── Base Reset & Typography ── */
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent;}
html{scroll-behavior:smooth;overflow-x:clip;max-width:100%;}
main{overflow-x:clip;max-width:100%;}
body{
  font-family:'Inter',system-ui,-apple-system,BlinkMacSystemFont,sans-serif;
  background:linear-gradient(180deg, #F8FAFC 0%, #F1F5F9 100%);
  min-height:100vh;
  color:#1E293B;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  overflow-x:clip;
  overscroll-behavior-y:contain;
  font-variant-numeric:tabular-nums;
  line-height:1.6;
  letter-spacing:-0.01em;
}

/* ═══════════════════════════════════════════
   TOP NAVIGATION BAR - Clean Header
   ═══════════════════════════════════════════ */
.topnav{
  height:68px;
  background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 50%,#1e3a5f 100%);
  display:flex;
  align-items:center;
  padding:0 2rem;
  position:sticky;
  top:0;
  z-index:50;
  box-shadow:0 4px 32px rgba(15,23,42,.15),0 1px 3px rgba(15,23,42,.08);
  border-bottom:1px solid rgba(255,255,255,.08);
}
.topnav-inner{max-width:1440px;width:100%;margin:0 auto;display:flex;align-items:center;gap:1.75rem;}

/* Brand - Clear Logo Section */
.brand{
  display:flex;
  align-items:center;
  gap:.875rem;
  text-decoration:none;
  flex-shrink:0;
  padding:.5rem .25rem;
  border-radius:.75rem;
  transition:background .15s ease;
}
.brand:hover{background:rgba(255,255,255,.05);}
.brand-ico{
  width:42px;
  height:42px;
  border-radius:12px;
  background:linear-gradient(135deg,rgba(251,191,36,.18) 0%,rgba(217,119,6,.12) 100%);
  border:2px solid rgba(251,191,36,.65);
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;
  transition:all .2s ease;
  box-shadow:0 2px 8px rgba(251,191,36,.15);
}
.brand:hover .brand-ico{transform:scale(1.05);border-color:rgba(251,191,36,.85);}
.brand-name{font-size:1rem;font-weight:800;color:#fff;line-height:1.2;letter-spacing:-.02em;}
.brand-sub{font-size:.65rem;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.1em;font-weight:700;margin-top:3px;}

/* Nav Links - Clear Navigation */
.nav-links{display:flex;align-items:center;gap:.5rem;flex:1;padding-left:1rem;}
.nlink{
  display:flex;
  align-items:center;
  gap:.5rem;
  padding:.6rem 1.1rem;
  border-radius:.75rem;
  font-size:.84rem;
  font-weight:600;
  color:rgba(255,255,255,.72);
  text-decoration:none;
  cursor:pointer;
  border:none;
  background:transparent;
  transition:all .18s ease;
  white-space:nowrap;
  position:relative;
}
.nlink:hover{background:rgba(255,255,255,.1);color:#fff;transform:translateY(-1px);}
.nlink.active{background:rgba(255,255,255,.14);color:#fff;box-shadow:0 2px 8px rgba(0,0,0,.12),inset 0 0 0 1px rgba(255,255,255,.12);}
.nlink.active svg{color:#FBBF24;}
.nlink svg{width:18px;height:18px;flex-shrink:0;transition:all .15s;}

/* Dropdown Menus - Clean & Clear */
.nd{position:relative;}
.ndrop{
  position:absolute;
  top:calc(100% + 12px);
  left:50%;
  transform:translateX(-50%);
  min-width:230px;
  background:#fff;
  border:1px solid #E2E8F0;
  border-radius:1.125rem;
  box-shadow:0 20px 56px rgba(15,23,42,.16),0 8px 16px rgba(15,23,42,.08);
  padding:.6rem;
  z-index:60;
  display:none;
}
.ndrop.show{display:block;animation:dropIn .2s cubic-bezier(.4,0,.2,1);}
@keyframes dropIn{from{opacity:0;transform:translateY(-8px) translateX(-50%)}to{opacity:1;transform:translateY(0) translateX(-50%)}}
.di{
  display:flex;
  align-items:center;
  gap:.75rem;
  padding:.7rem 1rem;
  border-radius:.625rem;
  font-size:.84rem;
  font-weight:500;
  color:#374151;
  text-decoration:none;
  transition:all .15s ease;
}
.di:hover{background:#F1F5F9;color:#0f172a;transform:translateX(2px);}
.di svg{width:16px;height:16px;color:#9CA3AF;flex-shrink:0;transition:color .15s;}
.di:hover svg{color:#6366F1;}
.dsep{height:1px;background:linear-gradient(90deg,transparent,#E2E8F0,transparent);margin:.5rem .75rem;}

/* Nav Right Section - Action Buttons */
.nav-right{display:flex;align-items:center;gap:.7rem;margin-left:auto;}
.nav-cta{
  display:inline-flex;
  align-items:center;
  gap:.4rem;
  padding:.52rem 1rem;
  border-radius:999px;
  background:linear-gradient(135deg,#F59E0B 0%,#D97706 100%);
  color:#fff;
  font-size:.8rem;
  font-weight:700;
  border:none;
  cursor:pointer;
  box-shadow:0 3px 14px rgba(245,158,11,.4);
  transition:all .18s ease;
  white-space:nowrap;
  font-family:'Inter',sans-serif;
}
.nav-cta:hover{box-shadow:0 6px 20px rgba(245,158,11,.5);transform:translateY(-1px);}
.nav-cta:active{transform:scale(.96);}
.icobtn{
  width:40px;
  height:40px;
  border-radius:.75rem;
  background:rgba(255,255,255,.08);
  border:1px solid rgba(255,255,255,.06);
  cursor:pointer;
  display:flex;
  align-items:center;
  justify-content:center;
  color:rgba(255,255,255,.78);
  transition:all .18s ease;
  position:relative;
  text-decoration:none;
}
.icobtn:hover{background:rgba(255,255,255,.15);color:#fff;transform:translateY(-1px);}
.icobtn svg{width:19px;height:19px;}
.rdot{
  position:absolute;
  top:6px;
  right:6px;
  width:9px;
  height:9px;
  background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);
  border-radius:50%;
  border:2px solid #0f172a;
  animation:dotPulse 2s ease-in-out infinite;
}
@keyframes dotPulse{0%,100%{transform:scale(1);}50%{transform:scale(1.15);}}
.ppill{
  display:flex;
  align-items:center;
  gap:.7rem;
  padding:.4rem .85rem .4rem .45rem;
  border-radius:999px;
  background:rgba(255,255,255,.1);
  cursor:pointer;
  border:1px solid rgba(255,255,255,.1);
  transition:all .18s ease;
}
.ppill:hover{background:rgba(255,255,255,.16);transform:translateY(-1px);}
.ava{
  width:34px;
  height:34px;
  border-radius:50%;
  background:linear-gradient(135deg,#FBBF24 0%,#D97706 100%);
  color:#fff;
  font-size:.72rem;
  font-weight:800;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-shrink:0;
  box-shadow:0 2px 8px rgba(251,191,36,.35);
}
.pname{font-size:.82rem;font-weight:600;color:#fff;line-height:1.25;}
.prole{font-size:.65rem;color:rgba(255,255,255,.55);font-weight:500;margin-top:1px;}

/* ═══════════════════════════════════════════
   PAGE LAYOUT - Spacious & Clean
   ═══════════════════════════════════════════ */
.pgbody{padding:2rem 2.25rem 2.5rem;max-width:1440px;margin:0 auto;}
.pgtitle{font-size:1.65rem;font-weight:800;color:#0f172a;letter-spacing:-.03em;line-height:1.25;}
.pgsub{font-size:.9rem;color:#64748B;margin-top:.4rem;font-weight:450;line-height:1.5;}
/* Page Header - Clean Layout */
.pgheader{display:flex;align-items:center;justify-content:space-between;gap:1.25rem;flex-wrap:wrap;margin-bottom:1.75rem;}

/* ═══════════════════════════════════════════
   CARDS - Clean & Modern
   ═══════════════════════════════════════════ */
.card{
  background:#fff;
  border:1px solid #E2E8F0;
  border-radius:1.125rem;
  box-shadow:0 1px 3px rgba(15,23,42,.04),0 6px 16px rgba(15,23,42,.03);
  overflow:hidden;
  transition:box-shadow .2s ease;
}
.card:hover{box-shadow:0 4px 12px rgba(15,23,42,.06),0 12px 32px rgba(15,23,42,.05);}
.ch{
  padding:1.25rem 1.65rem;
  border-bottom:1px solid #F1F5F9;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:1.25rem;
  flex-wrap:wrap;
  background:linear-gradient(180deg,#FAFBFC 0%,#fff 100%);
}
.ct{font-size:1.05rem;font-weight:700;color:#0f172a;letter-spacing:-.015em;}
.cs{font-size:.8rem;color:#94A3B8;margin-top:.25rem;font-weight:450;}
.cb{padding:1.65rem;}

/* Stat Cards - Clear Data Display */
.stat-card{
  background:#fff;
  border:1px solid #E2E8F0;
  border-radius:1.125rem;
  padding:1.5rem;
  box-shadow:0 2px 6px rgba(15,23,42,.04);
  transition:all .22s cubic-bezier(.4,0,.2,1);
  position:relative;
  overflow:hidden;
}
.stat-card::before{
  content:'';
  position:absolute;
  top:0;
  left:0;
  right:0;
  height:3px;
  background:linear-gradient(90deg,#3B82F6,#8B5CF6);
  opacity:0;
  transition:opacity .2s;
}
.stat-card:hover{
  box-shadow:0 8px 28px rgba(15,23,42,.1);
  border-color:#CBD5E1;
  transform:translateY(-3px);
}
.stat-card:hover::before{opacity:1;}

/* ═══════════════════════════════════════════
   TABLES - Clear Data Tables
   ═══════════════════════════════════════════ */
.tbl{width:100%;border-collapse:collapse;}
.tbl thead th{
  font-size:.72rem;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.09em;
  color:#64748B;
  padding:1rem 1.25rem;
  background:linear-gradient(180deg,#F8FAFC 0%,#F1F5F9 100%);
  border-bottom:2px solid #E2E8F0;
  text-align:left;
  white-space:nowrap;
}
.tbl tbody td{
  padding:1.1rem 1.25rem;
  font-size:.84rem;
  border-bottom:1px solid #F1F5F9;
  color:#374151;
  vertical-align:middle;
  line-height:1.5;
}
.tbl tbody tr{transition:all .15s ease;}
.tbl tbody tr:hover td{background:#F8FAFC;}
.tbl tbody tr:hover{transform:scale(1.002);}
.tbl tbody tr:last-child td{border-bottom:none;}

/* ═══════════════════════════════════════════
   BADGES - Status Labels (Malinaw)
   ═══════════════════════════════════════════ */
.bdg{
  display:inline-flex;
  align-items:center;
  gap:.35rem;
  font-size:.7rem;
  font-weight:700;
  letter-spacing:.04em;
  text-transform:uppercase;
  padding:.35rem .8rem;
  border-radius:999px;
  box-shadow:0 1px 3px rgba(0,0,0,.08);
}
.bp{background:linear-gradient(135deg,#FEF3C7 0%,#FDE68A 100%);color:#92400E;border:1px solid rgba(245,158,11,.2);}  /* Pending - Yellow */
.br{background:linear-gradient(135deg,#DBEAFE 0%,#BFDBFE 100%);color:#1E40AF;border:1px solid rgba(59,130,246,.2);}  /* Review - Blue */
.ba{background:linear-gradient(135deg,#D1FAE5 0%,#A7F3D0 100%);color:#065F46;border:1px solid rgba(16,185,129,.2);}  /* Approved - Green */
.brej{background:linear-gradient(135deg,#FEE2E2 0%,#FECACA 100%);color:#991B1B;border:1px solid rgba(239,68,68,.2);}/* Rejected - Red */
.bc2{background:linear-gradient(135deg,#F1F5F9 0%,#E2E8F0 100%);color:#475569;border:1px solid rgba(100,116,139,.15);} /* Cancelled - Gray */

/* ═══════════════════════════════════════════
   BUTTONS - Clean Action Buttons
   ═══════════════════════════════════════════ */
.btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:.5rem;
  font-size:.84rem;
  font-weight:600;
  padding:.7rem 1.25rem;
  border-radius:.75rem;
  border:none;
  cursor:pointer;
  text-decoration:none;
  transition:all .18s cubic-bezier(.4,0,.2,1);
  white-space:nowrap;
  font-family:'Inter',sans-serif;
  position:relative;
  overflow:hidden;
}
.btn::after{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(180deg,rgba(255,255,255,.12) 0%,transparent 100%);
  opacity:0;
  transition:opacity .15s;
}
.btn:hover::after{opacity:1;}
.btn:active{transform:scale(.97);}

/* Logout loading state */
.logout-spinner{
  width:14px;height:14px;border-radius:50%;
  border:2px solid rgba(148,163,184,.35);
  border-top-color:currentColor;
  animation:logoutSpin .7s linear infinite;
  flex-shrink:0;display:inline-block;
}
.is-logging-out{opacity:.75;cursor:progress!important;pointer-events:none;}
.is-logging-out:active{transform:none!important;}
@keyframes logoutSpin{to{transform:rotate(360deg)}}
.btn-xs{font-size:.74rem;padding:.4rem .8rem;border-radius:.5rem;}
.btn-sm{font-size:.8rem;padding:.55rem 1rem;}
.btn-navy{background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);color:#fff;box-shadow:0 2px 8px rgba(15,23,42,.2);}
.btn-navy:hover{box-shadow:0 4px 16px rgba(15,23,42,.3);transform:translateY(-1px);}
.btn-gold{background:linear-gradient(135deg,#F59E0B 0%,#D97706 100%);color:#fff;box-shadow:0 3px 12px rgba(245,158,11,.35);}
.btn-gold:hover{box-shadow:0 6px 20px rgba(245,158,11,.45);transform:translateY(-1px);}
.btn-green{background:linear-gradient(135deg,#10B981 0%,#059669 100%);color:#fff;box-shadow:0 2px 8px rgba(16,185,129,.25);}
.btn-green:hover{box-shadow:0 4px 16px rgba(16,185,129,.35);transform:translateY(-1px);}
.btn-red{background:linear-gradient(135deg,#FEE2E2 0%,#FECACA 100%);color:#991B1B;border:1px solid rgba(239,68,68,.2);}
.btn-red:hover{background:linear-gradient(135deg,#FECACA 0%,#FCA5A5 100%);}
.btn-ghost{background:#F1F5F9;color:#374151;border:1px solid #E2E8F0;box-shadow:0 1px 3px rgba(0,0,0,.04);}
.btn-ghost:hover{background:#E2E8F0;border-color:#CBD5E1;}

/* ═══════════════════════════════════════════
   FORM ELEMENTS - Easy Input Fields
   ═══════════════════════════════════════════ */
.fl{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.5rem;letter-spacing:-.01em;}
.fl-hint{font-size:.72rem;color:#94A3B8;font-weight:400;margin-left:.25rem;}
.fi{
  width:100%;
  border:1.5px solid #E2E8F0;
  border-radius:.75rem;
  padding:.75rem 1rem;
  font-size:.9rem;
  color:#1E293B;
  outline:none;
  font-family:'Inter',sans-serif;
  transition:all .18s ease;
  background:#FAFBFC;
}
.fi:hover{border-color:#CBD5E1;background:#fff;}
.fi:focus{border-color:#3B82F6;box-shadow:0 0 0 4px rgba(59,130,246,.12);background:#fff;}
.fi::placeholder{color:#9CA3AF;}
textarea.fi{resize:vertical;min-height:110px;line-height:1.6;}
/* Form Group */
.fgrp{margin-bottom:1.25rem;}
.fgrp:last-child{margin-bottom:0;}

/* ═══════════════════════════════════════════
   MODALS - Clean Dialog Windows
   ═══════════════════════════════════════════ */
.mback{
  position:fixed;
  inset:0;
  background:rgba(15,23,42,.6);
  backdrop-filter:blur(6px);
  -webkit-backdrop-filter:blur(6px);
  z-index:250;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:1.5rem;
  animation:fadeIn .2s ease;
}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.mbox{
  background:#fff;
  border-radius:1.5rem;
  width:100%;
  max-width:600px;
  max-height:90vh;
  max-height:90dvh;
  overflow:hidden;
  display:flex;
  flex-direction:column;
  box-shadow:0 32px 80px rgba(15,23,42,.25),0 8px 24px rgba(15,23,42,.1);
  animation:modalSlide .25s cubic-bezier(.4,0,.2,1);
}
@keyframes modalSlide{from{opacity:0;transform:scale(.95) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}
.mhead{
  padding:1.35rem 1.85rem;
  border-bottom:1px solid #F1F5F9;
  display:flex;
  align-items:center;
  justify-content:space-between;
  flex-shrink:0;
  background:linear-gradient(180deg,#FAFBFC 0%,#fff 100%);
}
.mhead-title{font-size:1.1rem;font-weight:700;color:#0f172a;}
.mhead-close{
  width:36px;
  height:36px;
  border-radius:.5rem;
  border:none;
  background:#F1F5F9;
  color:#64748B;
  cursor:pointer;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:1.2rem;
  transition:all .15s;
}
.mhead-close:hover{background:#E2E8F0;color:#374151;}
.mbox > form{
  display:flex;
  flex-direction:column;
  flex:1;
  min-height:0;
  overflow:hidden;
}
.mbody{padding:1.85rem;overflow-y:auto;flex:1;min-height:0;-webkit-overflow-scrolling:touch;}
.mfoot{
  padding:1.1rem 1.85rem;
  border-top:1px solid #F1F5F9;
  display:flex;
  flex-wrap:wrap;
  justify-content:flex-end;
  gap:.7rem;
  flex-shrink:0;
  background:#FAFBFC;
}

.hidden{display:none!important;}

/* ═══════════════════════════════════════════
   TOAST NOTIFICATIONS - Clear Feedback
   ═══════════════════════════════════════════ */
.app-toast{
  position:fixed;
  top:84px;
  right:1.75rem;
  z-index:900;
  max-width:420px;
  width:calc(100% - 3.5rem);
  border-radius:1.125rem;
  padding:1rem 1.25rem;
  display:flex;
  align-items:flex-start;
  gap:.85rem;
  box-shadow:0 20px 48px rgba(15,23,42,.2),0 6px 16px rgba(15,23,42,.08);
  animation:toastSlide .28s cubic-bezier(.4,0,.2,1);
}
.app-toast.ok{
  background:linear-gradient(135deg,#ECFDF5 0%,#D1FAE5 100%);
  border:1px solid #A7F3D0;
  color:#065F46;
}
.app-toast.err{
  background:linear-gradient(135deg,#FEF2F2 0%,#FEE2E2 100%);
  border:1px solid #FECACA;
  color:#991B1B;
}
.app-toast-msg{flex:1;font-size:.85rem;font-weight:600;line-height:1.5;}
.app-toast-close{
  background:none;
  border:none;
  color:inherit;
  font-size:1.2rem;
  line-height:1;
  cursor:pointer;
  opacity:.6;
  transition:opacity .15s;
  padding:.25rem;
}
.app-toast-close:hover{opacity:1;}
@keyframes toastSlide{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}

/* ═══════════════════════════════════════════
   BOTTOM NAVIGATION BAR (Mobile Only ≤860px)
   Clean & Easy Mobile Navigation
   ═══════════════════════════════════════════ */
.bot-nav{
  display:none;
  position:fixed;
  bottom:1rem;
  left:50%;
  transform:translateX(-50%);
  z-index:200;
  width:calc(100% - 2rem);
  max-width:380px;
  background:rgba(255,255,255,.95);
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
  border:1px solid rgba(15,34,64,.1);
  border-radius:1.5rem;
  box-shadow:0 8px 32px rgba(15,34,64,.18), 0 2px 8px rgba(15,34,64,.08);
  padding-bottom:env(safe-area-inset-bottom);
  overflow:hidden;
}
.bot-nav-inner{
  display:flex;
  align-items:center;
  justify-content:space-around;
  height:58px;
  padding:0 .5rem;
}
.bot-tab{
  flex:0 0 auto;
  display:flex;
  align-items:center;
  justify-content:center;
  text-decoration:none;
  border:none;
  background:transparent;
  cursor:pointer;
  font-family:'Inter',sans-serif;
  padding:.35rem;
  position:relative;
  transition:all .18s ease;
  border-radius:999px;
}
.bot-tab:active{transform:scale(.92);}
.bot-tab-pill{
  display:flex;
  align-items:center;
  justify-content:center;
  width:44px;
  height:44px;
  border-radius:.875rem;
  transition:all .18s ease;
  position:relative;
}
.bot-tab svg{width:22px;height:22px;color:#94A3B8;transition:all .18s ease;}
.bot-tab.active .bot-tab-pill{background:rgba(15,23,42,.1);}
.bot-tab.active svg{color:#0f172a;}

/* Floating Action Button (FAB) - Easy New Request */
.bot-fab{
  display:none;
  position:fixed;
  right:1.25rem;
  bottom:calc(1rem + 58px + 0.75rem + env(safe-area-inset-bottom));
  height:56px;
  padding:0 1.35rem;
  border-radius:999px;
  background:linear-gradient(135deg,#F59E0B 0%,#D97706 100%);
  box-shadow:0 8px 28px rgba(245,158,11,.45),0 4px 12px rgba(245,158,11,.25);
  border:none;
  cursor:pointer;
  align-items:center;
  justify-content:center;
  gap:.5rem;
  color:#fff;
  font-family:'Inter',sans-serif;
  font-size:.84rem;
  font-weight:700;
  transition:all .2s cubic-bezier(.4,0,.2,1);
  z-index:190;
}
.bot-fab:hover{transform:translateY(-2px);box-shadow:0 12px 36px rgba(245,158,11,.5);}
.bot-fab:active{transform:scale(.95);box-shadow:0 4px 12px rgba(245,158,11,.35);}
.bot-fab svg{width:20px;height:20px;color:#fff;}

/* Toggle Switch - Clear On/Off States */
.tsw{
  width:46px;
  height:26px;
  border-radius:999px;
  cursor:pointer;
  position:relative;
  border:none;
  flex-shrink:0;
  transition:all .22s ease;
}
.tsw.on{background:linear-gradient(135deg,#10B981 0%,#059669 100%);box-shadow:0 2px 8px rgba(16,185,129,.3);}
.tsw.off{background:#CBD5E1;}
.tdot{
  position:absolute;
  top:3px;
  width:20px;
  height:20px;
  border-radius:50%;
  background:#fff;
  box-shadow:0 2px 6px rgba(0,0,0,.2);
  transition:left .22s cubic-bezier(.4,0,.2,1);
}
.tsw.on .tdot{left:23px;}
.tsw.off .tdot{left:3px;}

/* ═══════════════════════════════════════════
   RESPONSIVE BREAKPOINTS - Mobile First
   ═══════════════════════════════════════════ */
@media(max-width:860px){
  .nav-links,.nav-cta,.nav-right .nav-sep{display:none;}
  .pname,.prole{display:none;}
  .ppill{padding:.2rem .4rem .2rem .22rem;gap:.3rem;}
  .ava{width:28px;height:28px;font-size:.66rem;}
  .topnav{padding:0 .75rem;height:56px;}
  .topnav-inner{gap:.5rem;justify-content:space-between;}
  .brand{gap:.5rem;min-width:0;padding:.25rem 0;}
  .brand-ico{width:34px;height:34px;border-radius:9px;flex-shrink:0;}
  .brand-name{font-size:.88rem;white-space:nowrap;}
  .brand-sub{font-size:.55rem;letter-spacing:.06em;}
  .nav-right{gap:.38rem;flex-shrink:0;}
  .icobtn{width:34px;height:34px;border-radius:.6rem;}
  .icobtn svg{width:17px;height:17px;}
  .pgbody{padding:1.1rem .875rem 8.5rem;max-width:100%;overflow-x:clip;}
  .bot-nav{display:block;}
  .bot-fab{display:inline-flex;right:.875rem;bottom:calc(78px + env(safe-area-inset-bottom));height:50px;padding:0 1.1rem;font-size:.8rem;}
  #profDrop,#orgNotifDrop{position:fixed;top:62px;right:.75rem;left:auto;transform:none;z-index:220;max-width:calc(100vw - 1.5rem);animation:none;}
  .app-toast{top:64px;right:.75rem;left:.75rem;width:auto;max-width:none;}
  .card{border-radius:1rem;}
  .ch{padding:1rem 1.1rem;}
  .cb{padding:1.15rem;}
}
@media(max-width:360px){
  .topnav{padding:0 .6rem;}
  .brand-name{font-size:.8rem;}
}

@media(max-width:420px){
  #orgProfilePanel{width:100%!important;}
}

/* Modals as native bottom sheets on phones (≤767px only) */
@media(max-width:767px){
  .mback{align-items:flex-end;padding:0;}
  .mbox{
    max-width:100%!important;
    border-radius:1.25rem 1.25rem 0 0;
    max-height:90vh;max-height:90dvh;
    position:relative;
    animation:sheetUp .26s cubic-bezier(.32,.72,0,1);
  }
  .mbox::before{content:'';display:block;width:38px;height:4px;background:#E2E8F0;border-radius:999px;margin:8px auto 0;flex-shrink:0;}
  .mbody{padding:1rem;}
  .mhead{padding:.75rem 1rem .875rem;}
  .mfoot{padding:.875rem 1rem calc(.875rem + env(safe-area-inset-bottom));flex-wrap:wrap;gap:.5rem;}
  .mfoot .btn{flex:1 1 auto;min-width:0;justify-content:center;}
  .mfoot-form{flex:1;display:flex;}
  .mfoot-form .btn{width:100%;}
}
@keyframes sheetUp{from{opacity:.55;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}

@media(max-width:600px){
  .org-stat-grid{grid-template-columns:repeat(2,1fr)!important;}
  .pgheader{flex-direction:column!important;align-items:flex-start!important;}
  .pgheader .btn{align-self:stretch;justify-content:center;}
  .statustabs{overflow-x:auto;flex-wrap:nowrap!important;padding-bottom:.25rem;-webkit-overflow-scrolling:touch;}
  .statustabs a{white-space:nowrap;flex-shrink:0;}
}

/* ═══════════════════════════════════════════
   MOBILE TABLE → CARD LAYOUT (≤768px)
   Clean Card-Based Data on Mobile
   ═══════════════════════════════════════════ */
@media(max-width:768px){
  .tbl thead{display:none;}
  .tbl,.tbl tbody{display:block;width:100%;}
  .tbl tbody tr{
    display:block;
    background:#fff;
    border:1px solid #E2E8F0;
    border-radius:1.125rem;
    margin:.85rem 0;
    padding:1.15rem 1.25rem;
    box-shadow:0 2px 10px rgba(15,23,42,.05),0 1px 3px rgba(15,23,42,.03);
    position:relative;
    transition:all .18s ease;
  }
  .tbl tbody tr:hover{background:#FAFBFF;transform:scale(1.01);}
  .tbl tbody tr:active{transform:scale(.99);}
  .tbl tbody td{border-bottom:none!important;}
  .tbl tbody td{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:.75rem;
    padding:.45rem 0;
    font-size:.84rem;
    color:#374151;
    vertical-align:top;
    line-height:1.5;
  }
  .tbl tbody td::before{
    content:attr(data-label);
    font-size:.72rem;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.07em;
    color:#64748B;
    flex-shrink:0;
    min-width:100px;
    padding-top:.15rem;
  }
  .tbl tbody td > *{text-align:right;}
  .tbl tbody td > div{text-align:right;}
  .tbl tbody td:last-child{
    padding-top:.85rem;
    margin-top:.55rem;
    border-top:1px solid #F1F5F9;
    justify-content:flex-end;
  }
  .tbl tbody td:last-child::before{display:none;}
  .tbl tbody td:last-child > div{justify-content:flex-end;display:flex;gap:.5rem;flex-wrap:wrap;}
}

/* ═══════════════════════════════════════════
   NATIVE-APP MOBILE UX (≤767px ONLY)
   Desktop (min-width:768px) is untouched.
   ═══════════════════════════════════════════ */
@media(max-width:767px){
  /* No sideways page scroll */
  html,body{overflow-x:clip;max-width:100%;overscroll-behavior-x:none;}
  .pgbody,.org-page,.req-page,.osched-page{overflow-x:clip;max-width:100%;}

  /* Keep fixed bottom nav + FAB clear of page content */
  .org-page,.req-page,.osched-page{padding-bottom:calc(8.75rem + env(safe-area-inset-bottom))!important;}

  /* No accidental text selection / callouts on controls */
  button,
  .btn,.bot-tab,.bot-fab,.icobtn,.ppill,.nav-cta,
  .qa-btn,.org-stat,.req-card,.cal-cell.clickable,
  .statustabs a,.submit-mob-tab,.cal-day-cell{
    -webkit-user-select:none;user-select:none;-webkit-tap-highlight-color:transparent;
  }

  /* Instant tap feedback */
  button,
  .btn,.bot-tab,.bot-fab,.icobtn,.ppill,.nav-cta,
  .qa-btn,.org-stat,.req-card,.cal-cell.clickable,.statustabs a{
    transition-duration:.1s!important;
  }
  .btn:active,.bot-fab:active,.qa-btn:active,.org-stat:active,
  .req-card:active,.cal-cell.clickable:active,.statustabs a:active{
    transform:scale(.95)!important;opacity:.92;
  }
  .bot-tab:active .bot-tab-pill{background:rgba(15,23,42,.14);}
  .mhead-close:active,.app-toast-close:active{opacity:.6;}

  /* Swipeable filter rows (no wrap, smooth momentum) */
  .statustabs,.cal-legend{
    flex-wrap:nowrap!important;
    overflow-x:auto;overflow-y:hidden;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;
  }
  .statustabs::-webkit-scrollbar,.cal-legend::-webkit-scrollbar{display:none;}
}

/* ── APP SHELL SKELETON LOADING ── */
@keyframes skShimmer {
  0%   { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}
.sk-bone {
  background: linear-gradient(90deg, #E2E8F0 25%, #F1F5F9 50%, #E2E8F0 75%);
  background-size: 200% 100%;
  animation: skShimmer 1.3s ease-in-out infinite;
  border-radius: .6rem;
}
.sk-wrap {
  max-width: 1380px;
  margin: 0 auto;
  padding: 1.5rem 1.5rem 2.5rem;
}
.sk-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.25rem;
}
.sk-stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: .875rem;
  margin-bottom: 1.15rem;
}
.sk-stat-card {
  background: #fff;
  border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem;
  padding: 1.1rem;
  box-shadow: 0 1px 3px rgba(15,34,64,.04);
}
.sk-card {
  background: #fff;
  border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem;
  padding: 1.15rem;
  box-shadow: 0 1px 3px rgba(15,34,64,.04);
}
.sk-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: .85rem 0;
  border-bottom: 1px solid #F1F5F9;
}
.sk-row:last-child { border-bottom: none; padding-bottom: 0; }
@media(max-width:860px){
  .sk-wrap { padding: 1rem 1rem 6rem; }
  .sk-stats { grid-template-columns: repeat(2, 1fr); gap: .625rem; }
}

/* ── COMPLETE DARK MODE (Neutral charcoal/graphite — light mode stays untouched) ── */
html[data-theme="dark"] body { background:#181818; color:#ECECEC; }
html[data-theme="dark"] .topnav { background:#1F1F1F; border-bottom:1px solid #2E2E2E; box-shadow:0 2px 14px rgba(0,0,0,.45); }
html[data-theme="dark"] .rdot { border-color:#1F1F1F; }
html[data-theme="dark"] .pgtitle { color:#F5F5F5; }
html[data-theme="dark"] .pgsub { color:#9E9E9E; }
html[data-theme="dark"] .card,
html[data-theme="dark"] .req-card,
html[data-theme="dark"] .mcard,
html[data-theme="dark"] .sk-stat-card,
html[data-theme="dark"] .sk-card,
html[data-theme="dark"] .mbox,
html[data-theme="dark"] .ndrop {
  background:#212121 !important;
  border-color:#2F2F2F !important;
  color:#ECECEC;
  box-shadow:0 2px 10px rgba(0,0,0,.3) !important;
}
html[data-theme="dark"] .ch,
html[data-theme="dark"] .mhead,
html[data-theme="dark"] .mfoot,
html[data-theme="dark"] .dsep,
html[data-theme="dark"] .sk-row { border-color:#2E2E2E !important; background:#212121; }
html[data-theme="dark"] .ct,
html[data-theme="dark"] .req-card-name { color:#F2F2F2 !important; }
html[data-theme="dark"] .cs,
html[data-theme="dark"] .req-card-purp { color:#9E9E9E !important; }
html[data-theme="dark"] .tbl th { background:#272727 !important; color:#A0A0A0 !important; border-bottom-color:#303030 !important; }
html[data-theme="dark"] .tbl td { color:#D6D6D6 !important; border-bottom-color:#2C2C2C !important; }
html[data-theme="dark"] .tbl tbody tr { background:#212121; }
html[data-theme="dark"] .tbl tbody tr:hover { background:#292929 !important; }
html[data-theme="dark"] .di { color:#E4E4E4 !important; }
html[data-theme="dark"] .di:hover { background:#2D2D2D !important; color:#fff !important; }
html[data-theme="dark"] .fi,
html[data-theme="dark"] .req-search,
html[data-theme="dark"] .req-search input,
html[data-theme="dark"] .req-status-select,
html[data-theme="dark"] input.fi,
html[data-theme="dark"] select.fi,
html[data-theme="dark"] textarea.fi {
  background:#161616 !important;
  border-color:#353535 !important;
  color:#F2F2F2 !important;
}
html[data-theme="dark"] .fl { color:#D4D4D4 !important; }
html[data-theme="dark"] .btn-ghost { background:#2C2C2C !important; border-color:#3D3D3D !important; color:#E8E8E8 !important; }
html[data-theme="dark"] .btn-ghost:hover { background:#363636 !important; }
html[data-theme="dark"] .btn-navy { background:#0E70C0 !important; border-color:#0E70C0 !important; color:#fff !important; }
html[data-theme="dark"] .btn-navy:hover { background:#1580D8 !important; }
html[data-theme="dark"] .btn-navy *,
html[data-theme="dark"] .nav-cta,
html[data-theme="dark"] .nav-cta * { color:#fff !important; }
html[data-theme="dark"] .tsw.on { background:#0E70C0 !important; }
html[data-theme="dark"] .tsw.off { background:#3A3A3A !important; }
html[data-theme="dark"] .bot-nav { background:rgba(28,28,28,.96) !important; border-color:#2F2F2F !important; box-shadow:0 8px 32px rgba(0,0,0,.4), 0 2px 8px rgba(0,0,0,.2) !important; }ant; }
html[data-theme="dark"] .bot-tab { color:#9E9E9E !important; }
html[data-theme="dark"] .bot-tab.active { color:#FFFFFF !important; }
html[data-theme="dark"] .bot-tab.active .bot-tab-pill { background:rgba(255,255,255,.10) !important; }
html[data-theme="dark"] #orgProfilePanel { background:#1F1F1F !important; color:#ECECEC !important; border-color:#2F2F2F !important; }
html[data-theme="dark"] #orgProfilePanel > div:first-child { background:#181818 !important; border-bottom:1px solid #2E2E2E; }
html[data-theme="dark"] #orgProfilePanel button[id^="optab-"] { background:#1F1F1F !important; }
html[data-theme="dark"] .sk-bone { background:linear-gradient(90deg,#262626 25%,#323232 50%,#262626 75%) !important; background-size:200% 100% !important; }
html[data-theme="dark"] .cal-cell,
html[data-theme="dark"] .cal-day { background:#212121 !important; border-color:#2E2E2E !important; color:#E4E4E4 !important; }
html[data-theme="dark"] [style*="background:#fff"],
html[data-theme="dark"] [style*="background: #fff"],
html[data-theme="dark"] [style*="background:#ffffff"] { background:#212121 !important; }
html[data-theme="dark"] [style*="background:#F8FAFC"],
html[data-theme="dark"] [style*="background:#F4F6FA"],
html[data-theme="dark"] [style*="background:#F1F5F9"],
html[data-theme="dark"] [style*="background:#FAFBFC"],
html[data-theme="dark"] [style*="background:#F9FAFB"] { background:#272727 !important; }
html[data-theme="dark"] [style*="color:#0f2240"],
html[data-theme="dark"] [style*="color:#1E293B"],
html[data-theme="dark"] [style*="color:#111827"],
html[data-theme="dark"] [style*="color:#374151"] { color:#E8E8E8 !important; }
html[data-theme="dark"] .app-toast { background:#242424; border-color:#383838; }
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

        <button type="button" data-pwa-install-trigger data-pwa-display="inline-flex" class="pwa-nav-install-btn" title="Install MGSO-GymSched App" aria-label="Install App">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
            <span class="pwa-install-lbl">Install App</span>
        </button>

        <!-- Light / Dark Theme Toggle -->
        <button type="button" class="icobtn" onclick="toggleOrgTheme()" title="Toggle Light / Dark Mode" aria-label="Toggle Light / Dark Mode">
            <svg class="org-ico-moon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
            <svg class="org-ico-sun" style="display:none;color:#FBBF24;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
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
                <span class="rdot" id="orgNotifDot" style="{{ $orgUnreadCount > 0 ? '' : 'display:none;' }}"></span>
            </button>
            <div class="ndrop" id="orgNotifDrop" style="min-width:290px;right:0;left:auto;transform:none;">
                <div style="padding:.5rem .75rem .45rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.8rem;font-weight:700;color:#0f2240;">Notifications</span>
                    <span id="orgNotifCountLabel" style="font-size:.68rem;color:#94A3B8;">{{ $orgUnreadCount }} recent update{{ $orgUnreadCount===1?'':'s' }}</span>
                </div>
                <div id="orgNotifList">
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
                </div>
                <div style="padding:.45rem .75rem;border-top:1px solid #F1F5F9;text-align:center;">
                    <a href="{{ route('organizer.requests.index') }}" style="font-size:.75rem;color:#0f2240;font-weight:600;text-decoration:none;">View all requests &rarr;</a>
                </div>
            </div>
        </div>

        <div class="nav-sep" style="width:1px;height:22px;background:rgba(255,255,255,.12);"></div>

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
  @php
    $orgActiveTab = match(true) {
        request()->routeIs('organizer.requests.*')  => 'requests',
        request()->routeIs('organizer.schedule.*')  => 'schedule',
        request()->routeIs('organizer.dashboard')   => 'dashboard',
        default => ''
    };
  @endphp
  <div class="bot-nav-inner">

    {{-- Dashboard --}}
    <a href="{{ route('organizer.dashboard') }}" id="botHomeTab"
       class="bot-tab {{ $orgActiveTab === 'dashboard' ? 'active' : '' }}"
       title="Dashboard">
      <div class="bot-tab-pill">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M3 5a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 9a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3zm9-9a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2V5zm0 9a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z"/>
        </svg>
      </div>
    </a>

    {{-- Requests --}}
    <a href="{{ route('organizer.requests.index') }}"
       class="bot-tab {{ $orgActiveTab === 'requests' ? 'active' : '' }}"
       title="My Requests">
      <div class="bot-tab-pill">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path fill-rule="evenodd" d="M5.625 1.5H9a3.75 3.75 0 013.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 013.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 01-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875zM9.75 14.25a.75.75 0 000 1.5H15a.75.75 0 000-1.5H9.75zm0-3a.75.75 0 000 1.5H15a.75.75 0 000-1.5H9.75zm0-3a.75.75 0 000 1.5h3a.75.75 0 000-1.5h-3z" clip-rule="evenodd"/>
          <path d="M14.25 5.25a5.23 5.23 0 00-1.279-3.434 9.768 9.768 0 016.963 6.963A5.23 5.23 0 0016.5 7.5h-1.875a.375.375 0 01-.375-.375V5.25z"/>
        </svg>
      </div>
    </a>

    {{-- Schedule --}}
    <a href="{{ route('organizer.schedule.index') }}" id="botSchedTab"
       class="bot-tab {{ $orgActiveTab === 'schedule' ? 'active' : '' }}"
       title="Gym Schedule">
      <div class="bot-tab-pill">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M12.75 12.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM7.5 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM8.25 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM9.75 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM10.5 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM12 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12.75 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM14.25 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM16.5 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 12.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM16.5 13.5a.75.75 0 100-1.5.75.75 0 000 1.5z"/>
          <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 017.5 3v1.5h9V3A.75.75 0 0118 3v1.5h.75a3 3 0 013 3v11.25a3 3 0 01-3 3H5.25a3 3 0 01-3-3V7.5a3 3 0 013-3H6V3a.75.75 0 01.75-.75zm13.5 9a1.5 1.5 0 00-1.5-1.5H5.25a1.5 1.5 0 00-1.5 1.5v7.5a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-7.5z" clip-rule="evenodd"/>
        </svg>
      </div>
    </a>

  </div>
</nav>

<script>
// Fix: schedule tab shares the dashboard route — manage active state via sessionStorage
(function() {
  var tabs = document.querySelectorAll('.bot-nav .bot-tab');
  tabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      // Store which tab was clicked
      try { sessionStorage.setItem('org_bot_tab', tab.id || tab.href); } catch(e) {}
      // If schedule tab clicked — remove active from home, add to schedule
      if (tab.id === 'botSchedTab') {
        tabs.forEach(function(t) { t.classList.remove('active'); });
        tab.classList.add('active');
      }
    });
  });

  // On page load: if we're on dashboard and schedule was last clicked, activate schedule
  try {
    var last = sessionStorage.getItem('org_bot_tab');
    if (last && last.indexOf('botSchedTab') !== -1) {
      var sched = document.getElementById('botSchedTab');
      var home  = document.getElementById('botHomeTab');
      if (sched && home) {
        home.classList.remove('active');
        sched.classList.add('active');
      }
    }
  } catch(e) {}

  // Reset storage when going to requests (clear schedule selection)
  var reqTab = document.querySelector('.bot-nav a[href*="requests"]');
  if (reqTab) {
    reqTab.addEventListener('click', function() {
      try { sessionStorage.removeItem('org_bot_tab'); } catch(e) {}
    });
  }
  var homeTab = document.getElementById('botHomeTab');
  if (homeTab) {
    homeTab.addEventListener('click', function() {
      try { sessionStorage.removeItem('org_bot_tab'); } catch(e) {}
    });
  }
})();
</script>
<button class="bot-fab" id="botFab" onclick="openModal('submitModal')" type="button" title="Submit a Request">
  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
  </svg>
  <span>New Request</span>
</button>

{{-- PROFILE / SETTINGS SLIDE-OVER SIDEBAR (matches admin side) --}}
@php
    $orgSettings = \App\Support\UserSettings::for((int) session('organizer_id', 0));
    $orgInitials = strtoupper(substr(session('organizer_name', 'O'), 0, 2));

    $orgPanelUser = null;
    if (session('organizer_id')) {
        try {
            $orgPanelUser = \Illuminate\Support\Facades\DB::table('users')->where('id', (int) session('organizer_id'))->first();
        } catch (\Throwable) {
            $orgPanelUser = null;
        }
    }
    $orgProfilePhone = session('organizer_phone') ?? ($orgPanelUser->phone ?? '');
    $orgProfileOrganization = (string) ($orgPanelUser->organization ?? '');
    $orgProfilePosition = (string) ($orgPanelUser->position ?? '');
    $orgHasPassword = $orgPanelUser === null || ($orgPanelUser->password_set_at ?? null) !== null;

    // Google-created accounts must finish their details before using the app.
    $orgProfileLocked = $orgPanelUser !== null
        && !empty($orgPanelUser->google_id)
        && (trim((string) ($orgPanelUser->phone ?? '')) === ''
            || trim((string) ($orgPanelUser->organization ?? '')) === ''
            || ($orgPanelUser->password_set_at ?? null) === null);

    $orgOpenTab = 'profile';
    if (trim((string) ($orgPanelUser->phone ?? '')) !== ''
        && trim((string) ($orgPanelUser->organization ?? '')) !== ''
        && ($orgPanelUser->password_set_at ?? null) === null) {
        $orgOpenTab = 'password';
    }
@endphp
<div id="orgProfileOverlay" onclick="closeOrgProfilePanel()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:999;"></div>

<div id="orgProfilePanel"
     style="position:fixed;top:0;right:0;width:min(380px,100vw);height:100vh;height:100dvh;background:#fff;z-index:1000;
            box-shadow:-8px 0 32px rgba(0,0,0,.15);display:flex;flex-direction:column;
            transform:translateX(105%);visibility:hidden;pointer-events:none;
            transition:transform .3s cubic-bezier(.4,0,.2,1), visibility .3s;overflow:hidden;">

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
        @if(!$orgProfileLocked)
        <button type="button" onclick="closeOrgProfilePanel()"
                style="background:rgba(255,255,255,.1);border:none;cursor:pointer;width:30px;height:30px;border-radius:.375rem;color:#fff;font-size:1.1rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            &times;
        </button>
        @endif
    </div>

    @if($orgProfileLocked)
    <div style="background:#FEF3C7;border-bottom:1px solid #FDE68A;padding:.7rem 1.25rem;font-size:.72rem;font-weight:600;color:#92400E;display:flex;gap:.5rem;align-items:flex-start;flex-shrink:0;">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
        <span>Complete your contact number, organization, and password to continue using the portal.</span>
    </div>
    @endif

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
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:600;border:none;cursor:pointer;border-bottom:2px solid transparent;color:#94A3B8;background:#fff;white-space:nowrap;transition:all .15s;{{ $orgProfileLocked ? 'opacity:.4;cursor:not-allowed;' : '' }}">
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

                @php
                    $orgProfilePhone = session('organizer_phone') ?? ($orgPanelUser->phone ?? '');
                    $orgProfileOrganization = (string) ($orgPanelUser->organization ?? '');
                    $orgProfilePosition = (string) ($orgPanelUser->position ?? '');
                    $orgHasPassword = $orgPanelUser === null || ($orgPanelUser->password_set_at ?? null) !== null;
                @endphp
                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Contact Number</label>
                    <input type="text" name="phone" class="fi" value="{{ $orgProfilePhone ?? '' }}"
                           placeholder="09XX-XXX-XXXX"/>
                </div>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Organization / Office</label>
                    <input type="text" name="organization" class="fi" value="{{ $orgProfileOrganization }}"
                           placeholder="e.g. Barangay Council" required/>
                </div>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Position / Designation</label>
                    <input type="text" name="position" class="fi" value="{{ $orgProfilePosition }}"
                           placeholder="e.g. Barangay Captain"/>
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

                @if($orgHasPassword)
                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Current Password</label>
                    <input type="password" name="current_password" class="fi" placeholder="Enter current password" required/>
                </div>
                @else
                <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:.5rem;padding:.7rem 1rem;font-size:.75rem;color:#1E40AF;display:flex;gap:.5rem;margin-bottom:1rem;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                    You signed up with Google, so no password is set yet. Set one below so you can also sign in with your email and password.
                </div>
                @endif

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">{{ $orgHasPassword ? 'New Password' : 'Password' }}</label>
                    <input type="password" name="new_password" id="org_new_password" class="fi" placeholder="{{ $orgHasPassword ? 'Min. 8 characters' : 'Enter password' }}" minlength="{{ \App\Support\SystemSettings::passwordPolicy()['min'] }}" required/>
                </div>

                <div style="margin-bottom:1.25rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">{{ $orgHasPassword ? 'Confirm New Password' : 'Confirm Password' }}</label>
                    <input type="password" name="confirm_password" id="org_confirm_password" class="fi" placeholder="{{ $orgHasPassword ? 'Repeat new password' : 'Repeat password' }}" minlength="{{ \App\Support\SystemSettings::passwordPolicy()['min'] }}" required/>
                </div>

                <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:.5rem;padding:.7rem 1rem;font-size:.75rem;color:#92400E;display:flex;gap:.5rem;margin-bottom:1.25rem;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    Password must be at least 8 characters long.
                </div>

                <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    {{ $orgHasPassword ? 'Update Password' : 'Set Password' }}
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
var ORG_PROFILE_LOCKED = {{ $orgProfileLocked ? 'true' : 'false' }};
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
    var pp = document.getElementById('orgProfilePanel');
    var po = document.getElementById('orgProfileOverlay');
    if (pp) {
        pp.style.visibility = 'visible';
        pp.style.pointerEvents = 'auto';
        pp.style.transform = 'translateX(0)';
    }
    if (po) po.style.display = 'block';
    document.body.style.overflow = 'hidden';
    switchOrgPanelTab(tab || 'profile');
}
function closeOrgProfilePanel() {
    if (ORG_PROFILE_LOCKED) return;
    var pp = document.getElementById('orgProfilePanel');
    var po = document.getElementById('orgProfileOverlay');
    if (pp) {
        pp.style.transform = 'translateX(105%)';
        pp.style.visibility = 'hidden';
        pp.style.pointerEvents = 'none';
    }
    if (po) po.style.display = 'none';
    document.body.style.overflow = '';
}
function switchOrgPanelTab(tab) {
    if (ORG_PROFILE_LOCKED && tab === 'settings') tab = 'profile';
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
    if (tab === 'password') {
        setTimeout(function () {
            var inp = document.getElementById('org_new_password');
            if (inp) inp.focus({ preventScroll: true });
        }, 80);
    }
}
function toggleOrgSetting(btn, inputId) {
    var isOn = btn.classList.contains('on');
    btn.classList.toggle('on', !isOn);
    btn.classList.toggle('off', isOn);
    var inp = document.getElementById(inputId);
    if (inp) inp.value = isOn ? '0' : '1';
}
function openModal(id)  { var el = document.getElementById(id); if (el) el.classList.remove('hidden'); }
function closeModal(id) { var el = document.getElementById(id); if (el) el.classList.add('hidden'); }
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

// ── Real-Time Notification Bell, Page Data Sync & Instant Actions (No Refresh) ──
(function () {
    var SYNC_URL = "{{ route('organizer.live-sync') }}";
    var lastChecksum = null;
    var lastEventKey = null;
    var pendingDomSwap = false;
    var syncBusy = false;

    function escHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function(c) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
        });
    }

    window.showOrgLiveToast = function(msg, type) {
        var existing = document.getElementById('orgLiveToast');
        if (existing) existing.remove();
        var div = document.createElement('div');
        div.id = 'orgLiveToast';
        div.className = 'app-toast ' + (type === 'err' ? 'err' : 'ok');
        div.setAttribute('role', 'status');
        div.innerHTML =
            '<svg style="flex-shrink:0;margin-top:1px;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>' +
            '<span style="flex:1;font-size:.8125rem;font-weight:600;line-height:1.4;">' + escHtml(msg) + '</span>' +
            '<button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;font-size:1.1rem;line-height:1;cursor:pointer;opacity:.7;">&times;</button>';
        document.body.appendChild(div);
        setTimeout(function() {
            if (!div.parentNode) return;
            div.style.transition = 'opacity .3s, transform .3s';
            div.style.opacity = '0';
            div.style.transform = 'translateY(-6px)';
            setTimeout(function() { div.remove(); }, 320);
        }, 4500);
    };

    function isUiBusy() {
        if (document.querySelector('.mback:not(.hidden)')) return true;
        if (document.querySelector('.ndrop.show')) return true;
        var pp = document.getElementById('orgProfilePanel');
        if (pp && pp.style.visibility === 'visible') return true;
        var active = document.activeElement;
        if (active && ['INPUT','TEXTAREA','SELECT'].indexOf(active.tagName) !== -1) {
            var type = (active.type || '').toLowerCase();
            if (type !== 'checkbox' && type !== 'radio' && type !== 'submit' && type !== 'button') return true;
        }
        return false;
    }

    function renderNotifs(data) {
        var cnt = parseInt(data.unread_count || 0, 10);
        var dot = document.getElementById('orgNotifDot');
        var lbl = document.getElementById('orgNotifCountLabel');
        if (dot) dot.style.display = cnt > 0 ? '' : 'none';
        if (lbl) lbl.textContent = cnt + ' recent update' + (cnt === 1 ? '' : 's');

        var list = document.getElementById('orgNotifList');
        if (!list) return;

        var items = data.nav_notifs || [];
        if (items.length === 0) {
            list.innerHTML = '<div class="di" style="padding:.85rem;color:#94A3B8;font-size:.78rem;justify-content:center;">No notifications yet</div>';
            return;
        }

        var html = '';
        items.forEach(function(on) {
            var col = on.status === 'approved' ? '#10B981'
                : (on.status === 'rejected' ? '#EF4444'
                : (on.status === 'review' ? '#3B82F6'
                : (on.status === 'cancelled' ? '#94A3B8' : '#F59E0B')));
            html += '<a href="' + escHtml(on.url) + '" class="di" style="align-items:flex-start;padding:.55rem .75rem;">' +
                '<span style="width:7px;height:7px;border-radius:50%;background:' + col + ';flex-shrink:0;margin-top:5px;"></span>' +
                '<div style="min-width:0;flex:1;">' +
                '<p style="font-size:.75rem;color:#1E293B;line-height:1.35;font-weight:600;overflow-wrap:anywhere;">' + escHtml(on.ref) + ' — ' + escHtml(on.title) + '</p>' +
                '<p style="font-size:.67rem;color:#64748B;margin-top:.1rem;">' + escHtml(on.status_label) + ' &middot; ' + escHtml(on.time_ago) + '</p>' +
                (on.subnote ? '<p style="font-size:.66rem;color:' + escHtml(on.subnote_color) + ';margin-top:.15rem;overflow-wrap:anywhere;">' + escHtml(on.subnote) + '</p>' : '') +
                '</div></a>';
        });
        list.innerHTML = html;
    }

    function swapMainContent(force) {
        if (!force && isUiBusy()) {
            pendingDomSwap = true;
            return Promise.resolve();
        }
        pendingDomSwap = false;

        return fetch(window.location.href, {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'LiveSync' }
        }).then(function(res) {
            if (!res.ok) return null;
            return res.text();
        }).then(function(html) {
            if (!html) return;
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var newMain = doc.querySelector('main');
            var curMain = document.querySelector('main');
            if (!newMain || !curMain) return;

            var scrollY = window.scrollY;
            var cbState = document.getElementById('orgCheckBody')?.style.display;
            var ubState = document.getElementById('orgUpevBody')?.style.display;

            var scripts = Array.prototype.slice.call(newMain.querySelectorAll('script'));
            scripts.forEach(function(s) { s.parentNode.removeChild(s); });

            curMain.innerHTML = newMain.innerHTML;

            scripts.forEach(function(s) {
                if (!s.src && s.textContent.trim()) {
                    try { (0, eval)(s.textContent); } catch (e) {}
                }
            });

            if (cbState !== undefined && document.getElementById('orgCheckBody')) {
                document.getElementById('orgCheckBody').style.display = cbState;
            }
            if (ubState !== undefined && document.getElementById('orgUpevBody')) {
                document.getElementById('orgUpevBody').style.display = ubState;
            }

            window.scrollTo(0, scrollY);
        }).catch(function(){});
    }

    window.pollOrgLiveSync = function(forceSwap) {
        if (syncBusy) return Promise.resolve();
        syncBusy = true;

        return fetch(SYNC_URL, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function(res) {
            if (!res.ok) return null;
            return res.json();
        }).then(function(data) {
            if (!data || !data.authenticated) return;

            renderNotifs(data);

            if (data.latest_event && data.latest_event.key) {
                if (lastEventKey !== null && lastEventKey !== data.latest_event.key && !forceSwap) {
                    var ev = data.latest_event;
                    var statusText = ev.status === 'review' ? 'For Review' : (ev.status.charAt(0).toUpperCase() + ev.status.slice(1));
                    window.showOrgLiveToast('Update: ' + ev.ref + ' (' + ev.event + ') is now ' + statusText, ev.status === 'rejected' ? 'err' : 'ok');
                    if (window.mgsoPwaPush && typeof window.mgsoPwaPush.showLocalNotification === 'function') {
                        window.mgsoPwaPush.showLocalNotification(
                            'Event Request ' + statusText,
                            ev.ref + ' (' + ev.event + ') is now ' + statusText + '.',
                            @json(route('organizer.requests.index', [], false)) + '?q=' + encodeURIComponent(ev.ref || ''),
                            ev.id ? ('req-' + ev.id + '-' + ev.status) : ('org-ev-' + ev.key)
                        );
                    }
                }
                lastEventKey = data.latest_event.key;
            }

            if (lastChecksum !== null && data.checksum !== lastChecksum) {
                lastChecksum = data.checksum;
                return swapMainContent(!!forceSwap);
            }
            if (lastChecksum === null) {
                lastChecksum = data.checksum;
                if (forceSwap) return swapMainContent(true);
            }
        }).catch(function(){}).finally(function() {
            syncBusy = false;
        });
    };

    // Intercept Submit, Cancel, and Reschedule forms for instant zero-refresh updates
    document.addEventListener('submit', function(e) {
        if (e.defaultPrevented) return;
        var form = e.target;
        if (!form || !form.action) return;
        var cleanUrl = form.action.split('?')[0];
        var isLiveAction = /\/portal\/requests(\/\d+\/(cancel|reschedule|archive|restore))?$/.test(cleanUrl) && form.method.toUpperCase() === 'POST';
        if (!isLiveAction) return;

        e.preventDefault();
        var submitBtn = form.querySelector('button[type="submit"]');
        var origHtml = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '.65';
        }

        fetch(form.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
        }).then(function(res) {
            return res.json().then(function(body) { return { ok: res.ok, body: body }; });
        }).then(function(result) {
            if (result.ok && result.body && result.body.ok !== false) {
                document.querySelectorAll('.mback').forEach(function(m) { m.classList.add('hidden'); });
                if (form.id === 'submitFormPane' && typeof form.reset === 'function') form.reset();
                window.showOrgLiveToast(result.body.message || 'Done!', 'ok');
                lastChecksum = '__force__';
                return window.pollOrgLiveSync(true);
            } else {
                var errMsg = (result.body && (result.body.message || (result.body.errors && Object.values(result.body.errors)[0][0]))) || 'Request could not be processed.';
                window.showOrgLiveToast(errMsg, 'err');
            }
        }).catch(function() {
            form.submit();
        }).finally(function() {
            if (submitBtn && submitBtn.parentNode) {
                submitBtn.disabled = false;
                submitBtn.style.opacity = '';
                submitBtn.innerHTML = origHtml;
            }
        });
    });

    document.addEventListener('click', function() {
        if (pendingDomSwap && !isUiBusy()) swapMainContent(false);
    });
    document.addEventListener('focusout', function() {
        setTimeout(function() {
            if (pendingDomSwap && !isUiBusy()) swapMainContent(false);
        }, 200);
    });

    document.addEventListener('DOMContentLoaded', function() {
        window.pollOrgLiveSync(false);
        setInterval(function() {
            if (!document.hidden) window.pollOrgLiveSync(false);
        }, 4000);
    });
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) window.pollOrgLiveSync(false);
    });

    // ── App-Shell Navigation with Skeleton Loading (Topnav & Bottom Nav stay fixed) ──
    var orgNavAbort = null;

    function renderOrgSkeleton() {
        var main = document.querySelector('main');
        if (!main) return;
        main.innerHTML =
            '<div class="sk-wrap" aria-busy="true" aria-label="Loading content">' +
                '<div class="sk-head">' +
                    '<div>' +
                        '<div class="sk-bone" style="width:185px;height:22px;margin-bottom:8px;"></div>' +
                        '<div class="sk-bone" style="width:240px;height:13px;"></div>' +
                    '</div>' +
                    '<div class="sk-bone" style="width:118px;height:36px;border-radius:.75rem;"></div>' +
                '</div>' +
                '<div class="sk-stats">' +
                    '<div class="sk-stat-card"><div class="sk-bone" style="width:55%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:42%;height:26px;"></div></div>' +
                    '<div class="sk-stat-card"><div class="sk-bone" style="width:60%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:38%;height:26px;"></div></div>' +
                    '<div class="sk-stat-card"><div class="sk-bone" style="width:50%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:45%;height:26px;"></div></div>' +
                    '<div class="sk-stat-card"><div class="sk-bone" style="width:58%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:40%;height:26px;"></div></div>' +
                '</div>' +
                '<div class="sk-card">' +
                    '<div style="display:flex;gap:.625rem;margin-bottom:1rem;">' +
                        '<div class="sk-bone" style="flex:1;height:38px;border-radius:.75rem;"></div>' +
                        '<div class="sk-bone" style="width:125px;height:38px;border-radius:.75rem;"></div>' +
                    '</div>' +
                    '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:48%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:30%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
                    '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:56%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:36%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
                    '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:42%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:28%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
                    '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:52%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:24%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
                    '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:46%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:32%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
                '</div>' +
            '</div>';
    }

    function updateOrgActiveNav(targetUrl) {
        var path;
        try { path = new URL(targetUrl, window.location.origin).pathname; } catch (e) { return; }

        var section = 'dashboard';
        if (path.indexOf('/portal/requests') === 0) section = 'requests';
        else if (path.indexOf('/portal/schedule') === 0) section = 'schedule';

        document.querySelectorAll('.topnav .nlink').forEach(function(el) {
            var href = el.getAttribute('href') || '';
            var isReqBtn = !href && el.getAttribute('onclick') && el.getAttribute('onclick').indexOf('reqDrop') !== -1;
            if (isReqBtn) {
                el.classList.toggle('active', section === 'requests');
            } else if (href) {
                var hp = new URL(href, window.location.origin).pathname;
                el.classList.toggle('active',
                    (section === 'dashboard' && hp === '/portal') ||
                    (section === 'schedule' && hp.indexOf('/portal/schedule') === 0)
                );
            }
        });

        document.querySelectorAll('.bot-nav .bot-tab').forEach(function(el) {
            var href = el.getAttribute('href') || '';
            if (!href) return;
            var hp = new URL(href, window.location.origin).pathname;
            var active = (section === 'dashboard' && hp === '/portal')
                || (section === 'requests' && hp.indexOf('/portal/requests') === 0)
                || (section === 'schedule' && hp.indexOf('/portal/schedule') === 0);
            el.classList.toggle('active', active);
        });
    }

    function appOrgNavigate(href, pushHistory) {
        ['reqDrop','profDrop','orgNotifDrop'].forEach(function(d) {
            document.getElementById(d)?.classList.remove('show');
        });
        if (typeof closeOrgProfilePanel === 'function') closeOrgProfilePanel();

        if (orgNavAbort) {
            try { orgNavAbort.abort(); } catch (e) {}
        }
        orgNavAbort = typeof AbortController !== 'undefined' ? new AbortController() : null;

        updateOrgActiveNav(href);
        renderOrgSkeleton();
        window.scrollTo(0, 0);

        var delay = new Promise(function(resolve) { setTimeout(resolve, 190); });
        var req = fetch(href, {
            credentials: 'same-origin',
            signal: orgNavAbort ? orgNavAbort.signal : undefined,
            headers: { 'X-Requested-With': 'AppNav' }
        }).then(function(res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.text().then(function(html) { return { html: html, url: res.url || href }; });
        });

        Promise.all([req, delay]).then(function(results) {
            var payload = results[0];
            var doc = new DOMParser().parseFromString(payload.html, 'text/html');
            var newMain = doc.querySelector('main');
            var curMain = document.querySelector('main');
            if (!newMain || !curMain) {
                window.location.href = href;
                return;
            }

            if (doc.title) document.title = doc.title;
            if (pushHistory) {
                try { history.pushState({ appNav: true }, '', payload.url); } catch (e) {}
            }
            updateOrgActiveNav(payload.url);

            var scripts = Array.prototype.slice.call(newMain.querySelectorAll('script'));
            scripts.forEach(function(s) { s.parentNode.removeChild(s); });
            curMain.innerHTML = newMain.innerHTML;
            scripts.forEach(function(s) {
                if (!s.src && s.textContent.trim()) {
                    try { (0, eval)(s.textContent); } catch (e) {}
                }
            });

            window.pollOrgLiveSync(false);
        }).catch(function(err) {
            if (err && err.name === 'AbortError') return;
            window.location.href = href;
        });
    }

    document.addEventListener('click', function(e) {
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
        var a = e.target.closest('a[href]');
        if (!a) return;
        if (a.target === '_blank' || a.hasAttribute('download')) return;
        var rawHref = a.getAttribute('href') || '';
        if (!rawHref || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0) return;

        var url;
        try { url = new URL(a.href, window.location.origin); } catch (ex) { return; }
        if (url.origin !== window.location.origin) return;
        if (url.pathname.indexOf('/portal') !== 0) return;

        e.preventDefault();
        appOrgNavigate(url.href, true);
    });

    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (!form || !form.action || (form.method || 'GET').toUpperCase() !== 'GET') return;
        var url;
        try { url = new URL(form.action, window.location.origin); } catch (ex) { return; }
        if (url.origin !== window.location.origin || url.pathname.indexOf('/portal') !== 0) return;

        e.preventDefault();
        var params = new URLSearchParams(new FormData(form));
        var qs = params.toString();
        appOrgNavigate(url.pathname + (qs ? '?' + qs : ''), true);
    });

    window.addEventListener('popstate', function() {
        if (window.location.pathname.indexOf('/portal') === 0) {
            appOrgNavigate(window.location.href, false);
        }
    });

    function syncOrgThemeIcons() {
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        document.querySelectorAll('.org-ico-moon').forEach(function(el) { el.style.display = isDark ? 'none' : ''; });
        document.querySelectorAll('.org-ico-sun').forEach(function(el) { el.style.display = isDark ? '' : 'none'; });
    }
    window.toggleOrgTheme = function() {
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        var next = isDark ? 'light' : 'dark';
        if (next === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
        else document.documentElement.removeAttribute('data-theme');
        try { localStorage.setItem('mgso_theme', next); } catch (e) {}
        syncOrgThemeIcons();
    };
    syncOrgThemeIcons();
})();
</script>
@if($orgProfileLocked)
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof openOrgProfilePanel === 'function') {
        openOrgProfilePanel({!! $orgOpenTab === 'password' ? "'password'" : "'profile'" !!});
    }
});
</script>
@endif
<script>
document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || form.tagName !== 'FORM') return;
    if (!/\/logout\/?$/.test(form.getAttribute('action') || '')) return;
    var btn = form.querySelector('button[type="submit"]');
    if (!btn || btn.dataset.loggingOut === '1') return;
    btn.dataset.loggingOut = '1';
    btn.disabled = true;
    btn.classList.add('is-logging-out');
    btn.innerHTML = '<span class="logout-spinner" aria-hidden="true"></span><span>Logging out\u2026</span>';
});
</script>
@include('partials.pwa-scripts', ['pwaRole' => 'organizer'])
</body>
</html>
