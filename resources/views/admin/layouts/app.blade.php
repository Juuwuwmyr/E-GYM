<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title','Admin') — MGSO-GymSched</title>
@include('partials.pwa-head')
<script>
(function(){try{if(localStorage.getItem('mgso_theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com"></script>
<style>
/* Clean Modern Design - User Friendly */
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent;}
html{scroll-behavior:smooth;overflow-x:clip;max-width:100%;}
main{overflow-x:clip;max-width:100%;}
body{font-family:'Inter',system-ui,-apple-system,sans-serif;background:linear-gradient(180deg,#F8FAFC 0%,#F1F5F9 100%);min-height:100vh;color:#1E293B;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;overflow-x:clip;overscroll-behavior-y:contain;font-variant-numeric:tabular-nums;line-height:1.6;}

/* TOP NAV BAR - Clean Header */
.topnav{height:68px;background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);display:flex;align-items:center;padding:0 2rem;gap:1.5rem;position:sticky;top:0;z-index:50;box-shadow:0 4px 24px rgba(15,23,42,.12);border-bottom:1px solid rgba(255,255,255,.08);}
.brand{display:flex;align-items:center;gap:.875rem;text-decoration:none;flex-shrink:0;padding:.5rem .25rem;border-radius:.75rem;transition:background .15s;}
.brand:hover{background:rgba(255,255,255,.05);}
.brand-ico{width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,rgba(251,191,36,.18) 0%,rgba(217,119,6,.12) 100%);border:2px solid rgba(251,191,36,.65);display:flex;align-items:center;justify-content:center;overflow:hidden;transition:all .2s;box-shadow:0 2px 8px rgba(251,191,36,.15);}
.brand:hover .brand-ico{transform:scale(1.05);border-color:rgba(251,191,36,.85);}
.brand-name{font-size:1rem;font-weight:800;color:#fff;line-height:1.2;letter-spacing:-.02em;}
.brand-sub{font-size:.65rem;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.1em;font-weight:700;margin-top:3px;}
.nav-links{display:flex;align-items:center;gap:.5rem;flex:1;padding-left:1rem;}
.nlink{display:flex;align-items:center;gap:.5rem;padding:.6rem 1.1rem;border-radius:.75rem;font-size:.84rem;font-weight:600;color:rgba(255,255,255,.72);text-decoration:none;cursor:pointer;border:none;background:transparent;transition:all .18s;white-space:nowrap;}
.nlink:hover{background:rgba(255,255,255,.1);color:#fff;transform:translateY(-1px);}
.nlink.active{background:rgba(255,255,255,.14);color:#fff;box-shadow:0 2px 8px rgba(0,0,0,.12),inset 0 0 0 1px rgba(255,255,255,.12);}
.nlink.active svg{color:#FBBF24;}
.nlink svg{width:18px;height:18px;flex-shrink:0;transition:all .15s;}
.nbadge{font-size:.62rem;font-weight:800;background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);color:#fff;border-radius:999px;padding:.15rem .5rem;margin-left:.25rem;min-width:20px;text-align:center;box-shadow:0 2px 6px rgba(239,68,68,.35);}

/* DROPDOWN - Clean Menus */
.nd{position:relative;}
.ndrop{position:absolute;top:calc(100% + 12px);left:50%;transform:translateX(-50%);min-width:230px;background:#fff;border:1px solid #E2E8F0;border-radius:1rem;box-shadow:0 20px 48px rgba(15,23,42,.16),0 8px 16px rgba(15,23,42,.08);padding:.6rem;z-index:60;display:none;}
.ndrop.show{display:block;animation:adminPop .2s cubic-bezier(.4,0,.2,1);}
@keyframes adminPop{from{opacity:0;transform:translateY(-8px) translateX(-50%)}to{opacity:1;transform:translateY(0) translateX(-50%)}}
.di{display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:.625rem;font-size:.84rem;font-weight:500;color:#374151;text-decoration:none;transition:all .15s;}
.di:hover{background:#F1F5F9;color:#0f172a;transform:translateX(2px);}
.di svg{width:16px;height:16px;color:#9CA3AF;flex-shrink:0;transition:color .15s;}
.di:hover svg{color:#6366F1;}
.dsep{height:1px;background:linear-gradient(90deg,transparent,#E2E8F0,transparent);margin:.5rem .75rem;}
.dot{width:9px;height:9px;border-radius:50%;display:inline-block;flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,.15);}

/* NAV RIGHT - User Actions */
.nav-right{display:flex;align-items:center;gap:.7rem;margin-left:auto;}
.icobtn{width:40px;height:40px;border-radius:.75rem;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.06);cursor:pointer;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.78);transition:all .18s;position:relative;text-decoration:none;}
.icobtn:hover{background:rgba(255,255,255,.15);color:#fff;transform:translateY(-1px);}
.icobtn svg{width:19px;height:19px;}
.rdot{position:absolute;top:6px;right:6px;width:9px;height:9px;background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);border-radius:50%;border:2px solid #0f172a;animation:dotPulse 2s ease-in-out infinite;}
@keyframes dotPulse{0%,100%{transform:scale(1);}50%{transform:scale(1.15);}}
.ppill{display:flex;align-items:center;gap:.7rem;padding:.4rem .85rem .4rem .45rem;border-radius:999px;background:rgba(255,255,255,.1);cursor:pointer;border:1px solid rgba(255,255,255,.1);transition:all .18s;}
.ppill:hover{background:rgba(255,255,255,.16);transform:translateY(-1px);}
.ava{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#FBBF24 0%,#D97706 100%);color:#fff;font-size:.72rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 8px rgba(251,191,36,.35);}
.pname{font-size:.82rem;font-weight:600;color:#fff;line-height:1.25;}
.prole{font-size:.65rem;color:rgba(255,255,255,.55);font-weight:500;margin-top:1px;}

/* PAGE LAYOUT - Spacious & Clean */
.pgbody{padding:2rem 2.25rem 2.5rem;max-width:1440px;margin:0 auto;}
.pgtitle{font-size:1.65rem;font-weight:800;color:#0f172a;letter-spacing:-.03em;line-height:1.25;}
.pgsub{font-size:.9rem;color:#64748B;margin-top:.4rem;font-weight:450;line-height:1.5;}

/* CARDS - Clean & Modern */
.card{background:#fff;border:1px solid #E2E8F0;border-radius:1.125rem;box-shadow:0 1px 3px rgba(15,23,42,.04),0 6px 16px rgba(15,23,42,.03);overflow:hidden;transition:box-shadow .2s;}
.card:hover{box-shadow:0 4px 12px rgba(15,23,42,.06),0 12px 32px rgba(15,23,42,.05);}
.ch{padding:1.25rem 1.65rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;gap:1.25rem;flex-wrap:wrap;background:linear-gradient(180deg,#FAFBFC 0%,#fff 100%);}
.ct{font-size:1.05rem;font-weight:700;color:#0f172a;letter-spacing:-.015em;}
.cs{font-size:.8rem;color:#94A3B8;margin-top:.25rem;font-weight:450;}
.cb{padding:1.65rem;}

/* STAT CARDS - Clear Data */
.sc{background:#fff;border:1px solid #E2E8F0;border-radius:1.125rem;padding:1.5rem;box-shadow:0 2px 6px rgba(15,23,42,.04);transition:all .22s cubic-bezier(.4,0,.2,1);position:relative;overflow:hidden;}
.sc::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#3B82F6,#8B5CF6);opacity:0;transition:opacity .2s;}
.sc:hover{box-shadow:0 8px 28px rgba(15,23,42,.1);border-color:#CBD5E1;transform:translateY(-3px);}
.sc:hover::before{opacity:1;}

/* TABLES - Clear Data Display */
.tbl{width:100%;border-collapse:collapse;}
.tbl thead th{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.09em;color:#64748B;padding:1rem 1.25rem;background:linear-gradient(180deg,#F8FAFC 0%,#F1F5F9 100%);border-bottom:2px solid #E2E8F0;text-align:left;white-space:nowrap;}
.tbl tbody td{padding:1.1rem 1.25rem;font-size:.84rem;border-bottom:1px solid #F1F5F9;color:#374151;vertical-align:middle;line-height:1.5;}
.tbl tbody tr{transition:all .15s;}
.tbl tbody tr:hover td{background:#F8FAFC;}
.tbl tbody tr:last-child td{border-bottom:none;}

/* BADGES - Clear Status Labels */
.bdg{display:inline-flex;align-items:center;gap:.35rem;font-size:.7rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:.35rem .8rem;border-radius:999px;box-shadow:0 1px 3px rgba(0,0,0,.08);}
.bp{background:linear-gradient(135deg,#FEF3C7 0%,#FDE68A 100%);color:#92400E;border:1px solid rgba(245,158,11,.2);}
.br{background:linear-gradient(135deg,#DBEAFE 0%,#BFDBFE 100%);color:#1E40AF;border:1px solid rgba(59,130,246,.2);}
.ba{background:linear-gradient(135deg,#D1FAE5 0%,#A7F3D0 100%);color:#065F46;border:1px solid rgba(16,185,129,.2);}
.brej{background:linear-gradient(135deg,#FEE2E2 0%,#FECACA 100%);color:#991B1B;border:1px solid rgba(239,68,68,.2);}
.bc2{background:linear-gradient(135deg,#F1F5F9 0%,#E2E8F0 100%);color:#475569;border:1px solid rgba(100,116,139,.15);}
.bi{background:linear-gradient(135deg,#E0F2FE 0%,#BAE6FD 100%);color:#0369A1;border:1px solid rgba(14,165,233,.2);}

/* BUTTONS - Clean Actions */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;font-size:.84rem;font-weight:600;padding:.7rem 1.25rem;border-radius:.75rem;border:none;cursor:pointer;text-decoration:none;transition:all .18s cubic-bezier(.4,0,.2,1);white-space:nowrap;font-family:'Inter',sans-serif;}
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
.btn-red{background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);color:#fff;box-shadow:0 2px 8px rgba(239,68,68,.25);}
.btn-red:hover{box-shadow:0 4px 16px rgba(239,68,68,.35);transform:translateY(-1px);}
.btn-ghost{background:#F1F5F9;color:#374151;border:1px solid #E2E8F0;box-shadow:0 1px 3px rgba(0,0,0,.04);}
.btn-ghost:hover{background:#E2E8F0;border-color:#CBD5E1;}
.btn-outline{background:#fff;color:#374151;border:1.5px solid #E2E8F0;}
.btn-outline:hover{background:#F8FAFC;border-color:#CBD5E1;}

/* FORM - Easy Inputs */
.fl{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.5rem;letter-spacing:-.01em;}
.fi{width:100%;border:1.5px solid #E2E8F0;border-radius:.75rem;padding:.75rem 1rem;font-size:.9rem;color:#1E293B;outline:none;font-family:'Inter',sans-serif;transition:all .18s;background:#FAFBFC;}
.fi:hover{border-color:#CBD5E1;background:#fff;}
.fi:focus{border-color:#3B82F6;box-shadow:0 0 0 4px rgba(59,130,246,.12);background:#fff;}
.fi::placeholder{color:#9CA3AF;}
.fs{width:100%;border:1.5px solid #E2E8F0;border-radius:.75rem;padding:.75rem 1rem;font-size:.9rem;color:#1E293B;outline:none;background:#FAFBFC;font-family:'Inter',sans-serif;transition:all .18s;cursor:pointer;}
.fs:hover{border-color:#CBD5E1;}
.fs:focus{border-color:#3B82F6;box-shadow:0 0 0 4px rgba(59,130,246,.12);}
textarea.fi{resize:vertical;min-height:110px;line-height:1.6;}

/* TOGGLE - Clear On/Off */
.tsw{width:46px;height:26px;border-radius:999px;cursor:pointer;position:relative;border:none;flex-shrink:0;transition:all .22s;}
.tsw.on{background:linear-gradient(135deg,#10B981 0%,#059669 100%);box-shadow:0 2px 8px rgba(16,185,129,.3);}
.tsw.off{background:#CBD5E1;}
.tdot{position:absolute;top:3px;width:20px;height:20px;border-radius:50%;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,.2);transition:left .22s cubic-bezier(.4,0,.2,1);}
.tsw.on .tdot{left:23px;}
.tsw.off .tdot{left:3px;}

/* MODAL - Clean Dialogs */
.mback{position:fixed;inset:0;background:rgba(15,23,42,.6);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);z-index:250;display:flex;align-items:center;justify-content:center;padding:1.5rem;animation:fadeIn .2s;}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.mbox{background:#fff;border-radius:1.5rem;width:100%;max-width:640px;max-height:90vh;max-height:90dvh;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 32px 80px rgba(15,23,42,.25),0 8px 24px rgba(15,23,42,.1);animation:modalSlide .25s cubic-bezier(.4,0,.2,1);}
@keyframes modalSlide{from{opacity:0;transform:scale(.95) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}
.mhead{padding:1.35rem 1.85rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;background:linear-gradient(180deg,#FAFBFC 0%,#fff 100%);}
.mbox > form{display:flex;flex-direction:column;flex:1;min-height:0;overflow:hidden;}
.mbody{padding:1.85rem;overflow-y:auto;flex:1;min-height:0;-webkit-overflow-scrolling:touch;}
.mfoot{padding:1.1rem 1.85rem;border-top:1px solid #F1F5F9;display:flex;flex-wrap:wrap;justify-content:flex-end;gap:.7rem;flex-shrink:0;background:#FAFBFC;}

/* TOAST - Clear Feedback */
.app-toast{
  position:fixed;top:84px;right:1.75rem;z-index:900;
  max-width:420px;width:calc(100% - 3.5rem);
  border-radius:1.125rem;padding:1rem 1.25rem;
  display:flex;align-items:flex-start;gap:.85rem;
  box-shadow:0 20px 48px rgba(15,23,42,.2),0 6px 16px rgba(15,23,42,.08);
  animation:adminToastIn .28s cubic-bezier(.4,0,.2,1);
}
.app-toast.ok{background:linear-gradient(135deg,#ECFDF5 0%,#D1FAE5 100%);border:1px solid #A7F3D0;color:#065F46;}
.app-toast.err{background:linear-gradient(135deg,#FEF2F2 0%,#FEE2E2 100%);border:1px solid #FECACA;color:#991B1B;}
@keyframes adminToastIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}

/* ALERTS - Clear Messages */
.alert{padding:1rem 1.25rem;border-radius:.875rem;font-size:.85rem;font-weight:500;margin-bottom:1.5rem;display:flex;align-items:flex-start;gap:.75rem;line-height:1.5;}
.alert svg{flex-shrink:0;margin-top:1px;}
.al-ok{background:linear-gradient(135deg,#D1FAE5 0%,#A7F3D0 100%);color:#065F46;border:1px solid #6EE7B7;}
.al-err{background:linear-gradient(135deg,#FEE2E2 0%,#FECACA 100%);color:#991B1B;border:1px solid #FCA5A5;}
.al-warn{background:linear-gradient(135deg,#FEF3C7 0%,#FDE68A 100%);color:#92400E;border:1px solid #FCD34D;}

/* TABS - Clean Navigation */
.tbbar{display:flex;gap:.35rem;background:#F1F5F9;border-radius:.875rem;padding:.35rem;}
.tbbtn{padding:.6rem 1.15rem;border-radius:.625rem;font-size:.8rem;font-weight:600;color:#64748B;cursor:pointer;border:none;background:transparent;transition:all .18s;}
.tbbtn:hover{color:#374151;}
.tbbtn.active{background:#fff;color:#0f172a;box-shadow:0 2px 8px rgba(15,23,42,.08);}

/* SEARCH - Easy Find */
.sbox{display:flex;align-items:center;gap:.7rem;background:#FAFBFC;border:1.5px solid #E2E8F0;border-radius:.75rem;padding:.65rem 1rem;transition:all .18s;min-width:220px;}
.sbox:hover{border-color:#CBD5E1;}
.sbox:focus-within{border-color:#3B82F6;background:#fff;box-shadow:0 0 0 4px rgba(59,130,246,.1);}
.sbox input{background:transparent;border:none;outline:none;font-size:.85rem;color:#374151;width:100%;font-family:'Inter',sans-serif;}
.sbox input::placeholder{color:#9CA3AF;}
.sbox svg{width:17px;height:17px;color:#94A3B8;flex-shrink:0;transition:color .15s;}
.sbox:focus-within svg{color:#3B82F6;}

.hidden{display:none!important;}

/* ═══════════════════════════════════════════
   BOTTOM NAV BAR  (mobile-only, ≤860px)
   ═══════════════════════════════════════════ */
.bot-nav{
  display:none;
  position:fixed;bottom:1rem;left:50%;transform:translateX(-50%);z-index:200;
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
  display:flex;align-items:center;justify-content:space-around;
  height:58px;padding:0 .5rem;
}
.bot-tab{
  flex:0 0 auto;display:flex;align-items:center;justify-content:center;
  text-decoration:none;border:none;background:transparent;cursor:pointer;
  font-family:'Inter',sans-serif;padding:.35rem;
  position:relative;transition:color .15s;border-radius:999px;
}
.bot-tab-pill{
  display:flex;align-items:center;justify-content:center;
  width:44px;height:44px;border-radius:.875rem;transition:background .2s;
  position:relative;
}
.bot-tab svg{width:22px;height:22px;color:#94A3B8;transition:color .15s;}
.bot-tab.active .bot-tab-pill{background:rgba(15,34,64,.1);}
.bot-tab.active svg{color:#0f2240;}
/* red badge on requests tab */
.bot-badge{
  position:absolute;top:-2px;right:4px;
  background:#EF4444;color:#fff;
  font-size:.5rem;font-weight:800;
  border-radius:999px;padding:.05rem .32rem;min-width:14px;text-align:center;
  border:1.5px solid #fff;
}

/* ═══════════════════════════════════════════
   MORE SHEET  (slides up from bottom)
   ═══════════════════════════════════════════ */
.more-sheet-backdrop{
  display:none;position:fixed;inset:0;z-index:300;background:rgba(0,0,0,.4);
}
.more-sheet-backdrop.open{display:block;}
.more-sheet{
  position:absolute;bottom:0;left:0;right:0;
  background:#fff;border-radius:1.25rem 1.25rem 0 0;
  padding-bottom:env(safe-area-inset-bottom);
  animation:slideUp .22s ease;
}
@keyframes slideUp{from{transform:translateY(100%)}to{transform:translateY(0)}}
.more-sheet-handle{width:36px;height:4px;background:#E2E8F0;border-radius:2px;margin:10px auto 4px;}
.more-sheet-title{font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;padding:.5rem 1.25rem .75rem;}
.more-item{display:flex;align-items:center;gap:.875rem;padding:.85rem 1.25rem;text-decoration:none;border:none;background:transparent;cursor:pointer;width:100%;font-family:'Inter',sans-serif;transition:background .12s;}
.more-item:active{background:#F8FAFC;}
.more-item-ico{width:36px;height:36px;border-radius:.625rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.more-item-label{font-size:.875rem;font-weight:600;color:#1E293B;line-height:1;}
.more-item-sub{font-size:.72rem;color:#94A3B8;margin-top:.1rem;}
.more-item svg{width:17px;height:17px;}
.more-sep{height:1px;background:#F1F5F9;margin:.25rem 1.25rem;}

/* ── Responsive breakpoints ── */
@media(max-width:860px){
  .nav-links,.nav-right .nav-sep{display:none;}
  .pname,.prole{display:none;}
  .ppill{padding:.2rem .4rem .2rem .22rem;gap:.3rem;}
  .ava{width:28px;height:28px;font-size:.66rem;}
  .pgbody{padding:1rem .875rem 7rem;max-width:100%;overflow-x:clip;}
  .bot-nav{display:block;}
  .topnav{padding:0 .75rem;gap:.5rem;height:56px;justify-content:space-between;}
  .brand{gap:.5rem;min-width:0;padding:.25rem 0;}
  .brand-ico{width:34px;height:34px;border-radius:9px;flex-shrink:0;}
  .brand-name{font-size:.88rem;white-space:nowrap;}
  .brand-sub{font-size:.55rem;letter-spacing:.06em;}
  .nav-right{gap:.38rem;flex-shrink:0;}
  .icobtn{width:34px;height:34px;border-radius:.6rem;}
  .icobtn svg{width:17px;height:17px;}
  #ndrop2,#pdrop{position:fixed;top:62px;right:.75rem;left:auto;transform:none;z-index:220;max-width:calc(100vw - 1.5rem);animation:none;}
  .app-toast{top:64px;right:.75rem;left:.75rem;width:auto;max-width:none;}
}
@media(max-width:360px){
  .topnav{padding:0 .6rem;}
  .brand-name{font-size:.8rem;}
}

/* stat cards: 2-col on small */
@media(max-width:700px){
  .admin-stat-grid{grid-template-columns:repeat(2,1fr)!important;}
}
@media(max-width:380px){
  .admin-stat-grid{grid-template-columns:1fr!important;}
}

/* dashboard / schedule main grids: stack */
@media(max-width:900px){
  .admin-main-grid{grid-template-columns:1fr!important;}
  .admin-sched-grid{grid-template-columns:1fr!important;}
}

/* calendar cells compact on mobile */
@media(max-width:500px){
  .cal-cell{min-height:46px!important;padding:.2rem!important;}
}

/* modals as native bottom sheets on phones (≤767px only) */
@media(max-width:767px){
  .mback{align-items:flex-end;padding:0;}
  .mbox{max-width:100%!important;border-radius:1.25rem 1.25rem 0 0;max-height:90vh;max-height:90dvh;position:relative;animation:sheetUp .26s cubic-bezier(.32,.72,0,1);}
  .mbox::before{content:'';display:block;width:38px;height:4px;background:#E2E8F0;border-radius:999px;margin:8px auto 0;flex-shrink:0;}
  .mbody{padding:1rem;}
  .mhead{padding:.75rem 1rem .875rem;}
  .mfoot{padding:.875rem 1rem calc(.875rem + env(safe-area-inset-bottom));flex-wrap:wrap;gap:.5rem;}
  .mfoot .btn{flex:1 1 auto;min-width:0;justify-content:center;}
  .mfoot-form{flex:1;display:flex;}
  .mfoot-form .btn{width:100%;}
}
@keyframes sheetUp{from{opacity:.55;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}

/* breadbar */
@media(max-width:600px){
  .breadbar-date{display:none;}
  .breadbar{padding:.55rem 1rem;}
}

/* page headers */
@media(max-width:600px){
  .pgheader{flex-direction:column!important;align-items:flex-start!important;}
  .pgheader .btn{align-self:stretch;justify-content:center;}
}

/* filter bars */
@media(max-width:600px){
  .filterbar{flex-direction:column!important;align-items:stretch!important;}
  .filterbar .sbox{min-width:0!important;}
}

/* status tab rows: horizontal scroll */
@media(max-width:600px){
  .statustabs{overflow-x:auto;flex-wrap:nowrap!important;padding-bottom:.25rem;-webkit-overflow-scrolling:touch;}
  .statustabs a,.statustabs button{white-space:nowrap;flex-shrink:0;}
}

/* logs header buttons */
@media(max-width:500px){
  .logs-header-btns{flex-direction:column!important;width:100%;}
  .logs-header-btns .btn,.logs-header-btns form,.logs-header-btns form button{width:100%;justify-content:center;}
}

/* settings tab bar: scroll */
@media(max-width:600px){
  .tbbar{width:100%!important;overflow-x:auto;flex-wrap:nowrap;}
  .tbbtn{white-space:nowrap;flex-shrink:0;}
}

/* profile panel full-width on mobile */
@media(max-width:420px){
  #profilePanel{width:100%!important;}
}

/* ═══════════════════════════════════════════════
   MOBILE TABLE → CARD  (≤ 768px)
   Each <tr> becomes a white card with a label
   pulled from data-label on each <td>.
   ═══════════════════════════════════════════════ */
@media(max-width:768px){

  /* hide the desktop thead */
  .tbl thead { display:none; }

  /* unwrap the table so rows stack */
  .tbl,
  .tbl tbody { display:block; width:100%; }

  /* each row = a card */
  .tbl tbody tr {
    display:block;
    background:#fff;
    border:1px solid #E2E8F0;
    border-radius:.75rem;
    margin:.625rem 0;
    padding:.875rem 1rem;
    box-shadow:0 1px 6px rgba(0,0,0,.05);
    position:relative;
  }
  .tbl tbody tr:hover { background:#FAFBFF; }

  /* hide the per-row bottom border that the desktop table uses */
  .tbl tbody td { border-bottom:none !important; }

  /* each cell = a label+value row */
  .tbl tbody td {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:.5rem;
    padding:.35rem 0;
    font-size:.8125rem;
    color:#374151;
    vertical-align:top;
  }

  /* the label pulled from data-label */
  .tbl tbody td::before {
    content: attr(data-label);
    font-size:.68rem;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.06em;
    color:#94A3B8;
    flex-shrink:0;
    min-width:90px;
    padding-top:.1rem;
  }

  /* right-align the value side */
  .tbl tbody td > * { text-align:right; }
  .tbl tbody td > div { text-align:right; }

  /* hide the checkbox column entirely on mobile */
  .tbl tbody td:first-child:has(input[type=checkbox]),
  .tbl thead th:first-child { display:none; }

  /* action buttons: full-width row at bottom */
  .tbl tbody td:last-child {
    padding-top:.6rem;
    margin-top:.35rem;
    border-top:1px solid #F1F5F9;
    justify-content:flex-end;
  }
  .tbl tbody td:last-child::before { display:none; }
  .tbl tbody td:last-child > div { justify-content:flex-end; }

  /* stat cards: 2-col grid on tablet, 1-col on phone */
  .admin-stat-grid { grid-template-columns:repeat(2,1fr)!important; }
}

@media(max-width:420px){
  .admin-stat-grid { grid-template-columns:1fr!important; }
  .tbl tbody td::before { min-width:80px; }
}

/* ═══════════════════════════════════════════
   NATIVE-APP MOBILE UX (≤767px ONLY)
   Desktop (min-width:768px) is untouched.
   ═══════════════════════════════════════════ */
@media(max-width:767px){
  /* No sideways page scroll */
  .pgbody,.admin-page,.sched-page,.acc-page{overflow-x:clip;max-width:100%;}

  /* Keep fixed bottom nav clear of page content */
  .pgbody,.admin-page,.sched-page,.acc-page{padding-bottom:calc(8.75rem + env(safe-area-inset-bottom))!important;}

  /* No accidental text selection / callouts on controls */
  button,
  .btn,.bot-tab,.icobtn,.ppill,.nav-cta,.tbbtn,
  .qa-btn,.admin-stat,.more-item,.cal-day,
  .statustabs a,.statustabs button{
    -webkit-user-select:none;user-select:none;-webkit-tap-highlight-color:transparent;
  }

  /* Instant tap feedback */
  button,
  .btn,.bot-tab,.icobtn,.ppill,.nav-cta,.tbbtn,
  .qa-btn,.admin-stat,.more-item,.cal-day,.statustabs a,.statustabs button{
    transition-duration:.1s!important;
  }
  .btn:active,.qa-btn:active,.admin-stat:active,.more-item:active,
  .cal-day:active,.statustabs a:active,.statustabs button:active{
    transform:scale(.95)!important;opacity:.92;
  }
  .bot-tab:active .bot-tab-pill{background:rgba(15,23,42,.14);}
  .mhead-close:active,.app-toast button:active{opacity:.6;}

  /* Swipeable filter rows (no wrap, smooth momentum) */
  .statustabs,.tbbar,.cal-legend{
    flex-wrap:nowrap!important;
    overflow-x:auto;overflow-y:hidden;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;
  }
  .statustabs::-webkit-scrollbar,.tbbar::-webkit-scrollbar,.cal-legend::-webkit-scrollbar{display:none;}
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
  padding: 1.35rem 1.5rem 2.5rem;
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
html[data-theme="dark"] .req-toolbar { background:#181818 !important; }
html[data-theme="dark"] .card,
html[data-theme="dark"] .tbl-card,
html[data-theme="dark"] .mob-req-card,
html[data-theme="dark"] .acc-card,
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
html[data-theme="dark"] .sk-row,
html[data-theme="dark"] .mob-req-actions { border-color:#2E2E2E !important; background:#212121; }
html[data-theme="dark"] .ct,
html[data-theme="dark"] .mob-req-title,
html[data-theme="dark"] .acc-card-name,
html[data-theme="dark"] .upev-title { color:#F2F2F2 !important; }
html[data-theme="dark"] .cs,
html[data-theme="dark"] .mob-req-purpose,
html[data-theme="dark"] .mob-req-meta-lbl,
html[data-theme="dark"] .acc-card-email,
html[data-theme="dark"] .upev-time { color:#9E9E9E !important; }
html[data-theme="dark"] .mob-req-meta,
html[data-theme="dark"] .pagi-row { background:#272727 !important; border-color:#2F2F2F !important; }
html[data-theme="dark"] .mob-req-meta-val { color:#ECECEC !important; }
html[data-theme="dark"] .tbl th { background:#272727 !important; color:#A0A0A0 !important; border-bottom-color:#303030 !important; }
html[data-theme="dark"] .tbl td { color:#D6D6D6 !important; border-bottom-color:#2C2C2C !important; }
html[data-theme="dark"] .tbl tbody tr { background:#212121; }
html[data-theme="dark"] .tbl tbody tr:hover { background:#292929 !important; }
html[data-theme="dark"] .di { color:#E4E4E4 !important; }
html[data-theme="dark"] .di:hover { background:#2D2D2D !important; color:#fff !important; }
html[data-theme="dark"] .fi,
html[data-theme="dark"] .sbox2,
html[data-theme="dark"] .sbox2 input,
html[data-theme="dark"] input.fi,
html[data-theme="dark"] select.fi,
html[data-theme="dark"] textarea.fi,
html[data-theme="dark"] select[name="status"],
html[data-theme="dark"] select[name="role"] {
  background:#161616 !important;
  border-color:#353535 !important;
  color:#F2F2F2 !important;
}
html[data-theme="dark"] .fl { color:#D4D4D4 !important; }
html[data-theme="dark"] .btn-ghost { background:#2C2C2C !important; border-color:#3D3D3D !important; color:#E8E8E8 !important; }
html[data-theme="dark"] .btn-ghost:hover { background:#363636 !important; }
html[data-theme="dark"] .btn-navy { background:#0E70C0 !important; border-color:#0E70C0 !important; color:#fff !important; }
html[data-theme="dark"] .btn-navy:hover { background:#1580D8 !important; }
html[data-theme="dark"] .btn-navy * { color:#fff !important; }
html[data-theme="dark"] .tsw.on { background:#0E70C0 !important; }
html[data-theme="dark"] .tsw.off { background:#3A3A3A !important; }
html[data-theme="dark"] .bot-nav { background:rgba(28,28,28,.96) !important; border-color:#2F2F2F !important; box-shadow:0 8px 32px rgba(0,0,0,.4), 0 2px 8px rgba(0,0,0,.2) !important; } }
html[data-theme="dark"] .bot-tab { color:#9E9E9E !important; }
html[data-theme="dark"] .bot-tab.active { color:#FFFFFF !important; }
html[data-theme="dark"] .bot-tab.active .bot-tab-pill { background:rgba(255,255,255,.10) !important; }
html[data-theme="dark"] #moreSheet,
html[data-theme="dark"] #profilePanel { background:#1F1F1F !important; color:#ECECEC !important; border-color:#2F2F2F !important; }
html[data-theme="dark"] #profilePanel > div:first-child { background:#181818 !important; border-bottom:1px solid #2E2E2E; }
html[data-theme="dark"] #profilePanel button[id^="ptab-"] { background:#1F1F1F !important; }
html[data-theme="dark"] .sk-bone { background:linear-gradient(90deg,#262626 25%,#323232 50%,#262626 75%) !important; background-size:200% 100% !important; }
html[data-theme="dark"] .cal-header { background:#272727 !important; border-bottom-color:#303030 !important; }
html[data-theme="dark"] .cal-month { color:#F5F5F5 !important; }
html[data-theme="dark"] .cal-day { background:#212121 !important; border-color:#2E2E2E !important; color:#E4E4E4 !important; }
html[data-theme="dark"] .cal-day:hover { background:#2A2A2A !important; }
html[data-theme="dark"] .cal-day-hdr { background:#272727 !important; color:#9E9E9E !important; }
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

/* ── Calendar cell fixes ── */
html[data-theme="dark"] .cal-cell { background:#212121 !important; border-color:#2E2E2E !important; }
html[data-theme="dark"] .cal-cell:hover { background:#2A2A2A !important; border-color:#C6922A !important; }
html[data-theme="dark"] .cal-cell.today { background:#1A1A1A !important; border-color:#C6922A !important; }
html[data-theme="dark"] .cal-cell.past { background:#1C1C1C !important; }
html[data-theme="dark"] .cal-cell-num { color:#E0E0E0 !important; }
html[data-theme="dark"] .cal-cell.today .cal-cell-num { background:#C6922A !important; color:#fff !important; }
html[data-theme="dark"] .cal-cell.past .cal-cell-num { color:#555 !important; }
html[data-theme="dark"] .cal-day-headers,
html[data-theme="dark"] .cal-grid-wrap { background:#212121 !important; border-color:#2E2E2E !important; }
html[data-theme="dark"] .cal-legend { background:#212121 !important; border-top-color:#2E2E2E !important; }
html[data-theme="dark"] .cal-more { color:#9E9E9E !important; }

/* ── Stat cards (inline style overrides) ── */
html[data-theme="dark"] [style*="background:#fff;border:1px solid #E2E8F0"] { background:#212121 !important; border-color:#2F2F2F !important; }
html[data-theme="dark"] [style*="border:1px solid #E2E8F0;border-radius:.75rem"] { background:#212121 !important; border-color:#2F2F2F !important; }
html[data-theme="dark"] [style*="border:1px solid #E2E8F0;border-radius:.875rem"] { background:#212121 !important; border-color:#2F2F2F !important; }

/* ── Search & filter bars ── */
html[data-theme="dark"] [style*="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.5rem"] { background:#1A1A1A !important; border-color:#353535 !important; }
html[data-theme="dark"] [style*="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.875rem"] { background:#1A1A1A !important; border-color:#353535 !important; }
html[data-theme="dark"] [style*="background:#F8FAFC;border:1px solid #E2E8F0;padding:.45rem .75rem"] { background:#1A1A1A !important; border-color:#353535 !important; }

/* ── Table rows & borders ── */
html[data-theme="dark"] [style*="border-top:1px solid #F8FAFC"] { border-top-color:#2C2C2C !important; }
html[data-theme="dark"] [style*="border-bottom:1px solid #F8FAFC"] { border-bottom-color:#2C2C2C !important; }
html[data-theme="dark"] [style*="border-top:1px solid #F1F5F9"] { border-top-color:#2C2C2C !important; }
html[data-theme="dark"] [style*="border-bottom:1px solid #F1F5F9"] { border-bottom-color:#2C2C2C !important; }
html[data-theme="dark"] [style*="background:#F8FAFC"] { background:#272727 !important; }
html[data-theme="dark"] [style*="background:#FAFAFA"] { background:#252525 !important; }
html[data-theme="dark"] [style*="background:#FAFBFC"] { background:#252525 !important; }

/* ── Text color overrides ── */
html[data-theme="dark"] [style*="color:#94A3B8"] { color:#707070 !important; }
html[data-theme="dark"] [style*="color:#64748B"] { color:#888 !important; }
html[data-theme="dark"] [style*="color:#6B7280"] { color:#888 !important; }
html[data-theme="dark"] [style*="color:#1E293B"] { color:#E8E8E8 !important; }
html[data-theme="dark"] [style*="color:#374151"] { color:#D0D0D0 !important; }

/* ── Accounts page ── */
html[data-theme="dark"] .acc-table-wrap,
html[data-theme="dark"] .acc-search { background:#212121 !important; border-color:#2F2F2F !important; }
html[data-theme="dark"] .acc-table thead { background:#272727 !important; }
html[data-theme="dark"] .acc-table thead th { color:#9E9E9E !important; border-bottom-color:#303030 !important; }
html[data-theme="dark"] .acc-table tbody tr:hover { background:#292929 !important; }
html[data-theme="dark"] .acc-table tbody td { color:#D6D6D6 !important; border-bottom-color:#2C2C2C !important; }
html[data-theme="dark"] .acc-avatar { box-shadow:0 2px 8px rgba(0,0,0,.4) !important; }
html[data-theme="dark"] .role-admin { background:#1E2D4A !important; }
html[data-theme="dark"] .role-staff  { background:#0D2B1E !important; }

/* ── Schedule page panels ── */
html[data-theme="dark"] .sched-toolbar { background:#181818 !important; }
html[data-theme="dark"] .sched-grid { background:#181818 !important; }
html[data-theme="dark"] [style*="background:#EEF2FF"] { background:#1E2040 !important; }
html[data-theme="dark"] [style*="background:#EDE9FE"] { background:#1E1A2E !important; }
html[data-theme="dark"] [style*="background:#D1FAE5"] { background:#0C2018 !important; }
html[data-theme="dark"] [style*="background:#FEE2E2"] { background:#2C1010 !important; }
html[data-theme="dark"] [style*="background:#FEF3C7"] { background:#2A1E00 !important; }
html[data-theme="dark"] [style*="background:#F0FDF4"] { background:#0D2016 !important; }
html[data-theme="dark"] [style*="background:#EFF6FF"] { background:#0D1E30 !important; }

/* ── Breadcrumb bar ── */
html[data-theme="dark"] .breadbar { background:#1F1F1F !important; border-bottom-color:#2E2E2E !important; }
html[data-theme="dark"] .bc a,
html[data-theme="dark"] .bcsep { color:#707070 !important; }
html[data-theme="dark"] .bccur { color:#E8E8E8 !important; }

/* ── Flash banners ── */
html[data-theme="dark"] [style*="background:#D1FAE5;border-bottom"] { background:#0C2018 !important; border-color:#1A4030 !important; }
html[data-theme="dark"] [style*="background:#FEE2E2;border-bottom"] { background:#2C1010 !important; border-color:#4A1A1A !important; }

/* ── pgbody text ── */
html[data-theme="dark"] .pgbody { background:#181818; }
html[data-theme="dark"] .pgtitle { color:#F5F5F5 !important; }
html[data-theme="dark"] .pgsub { color:#9E9E9E !important; }
</style>
</head>
<body>

<!-- TOP NAV -->
<nav class="topnav">
  <!-- Brand -->
  <a href="{{ route('admin.dashboard') }}" class="brand">
    <div class="brand-ico">
      <img src="{{ asset('images/logo.png') }}" alt="MGSO Logo" style="width:100%;height:100%;object-fit:contain;"/>
    </div>
    <div>
      <div class="brand-name">MGSO-GymSched</div>
      <div class="brand-sub">Admin Panel</div>
    </div>
  </a>

  <!-- Nav links -->
  <div class="nav-links">

    <a href="{{ route('admin.dashboard') }}" class="nlink {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
      Dashboard
    </a>

    <div class="nd">
      <button class="nlink {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}" onclick="toggleDrop('rdrop')">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        Requests
        @php $pendingCount = \Illuminate\Support\Facades\DB::table('event_requests')->whereNull('deleted_at')->whereIn('status',['pending','review'])->count(); @endphp
        <span class="nbadge" id="adminNavReqBadge" style="{{ $pendingCount > 0 ? '' : 'display:none;' }}">{{ $pendingCount }}</span>
        <svg width="9" height="9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
      </button>
      <div class="ndrop" id="rdrop">
        <a href="{{ route('admin.requests.index') }}" class="di">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
          All Requests
        </a>
        <a href="{{ route('admin.requests.index') }}?status=pending" class="di"><span class="dot" style="background:#F59E0B;"></span> Pending Review</a>
        <a href="{{ route('admin.requests.index') }}?status=approved" class="di"><span class="dot" style="background:#10B981;"></span> Approved</a>
        <a href="{{ route('admin.requests.index') }}?status=rejected" class="di"><span class="dot" style="background:#EF4444;"></span> Rejected</a>
        <a href="{{ route('admin.requests.index') }}?status=cancelled" class="di"><span class="dot" style="background:#94A3B8;"></span> Cancelled</a>
        <a href="{{ route('admin.requests.index') }}?status=rescheduled" class="di"><span class="dot" style="background:#F59E0B;"></span> Rescheduled</a>
        <div class="dsep"></div>
        <a href="{{ route('admin.requests.index') }}?status=archived" class="di"><span class="dot" style="background:#64748B;"></span> Archived</a>
      </div>
    </div>

    <a href="{{ route('admin.schedule.index') }}" class="nlink {{ request()->routeIs('admin.schedule.*') ? 'active' : '' }}">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
      Schedule
    </a>

    @if(session('admin_role') === 'admin')
    <a href="{{ route('admin.accounts.index') }}" class="nlink {{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      Accounts
    </a>
    @endif

    <a href="{{ route('admin.reports.index') }}" class="nlink {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
      Reports
    </a>

  </div>

  <!-- Right -->
  <div class="nav-right">

    <!-- Light / Dark Theme Toggle -->
    <button type="button" data-pwa-install-trigger data-pwa-display="inline-flex" class="pwa-nav-install-btn" title="Install MGSO-GymSched App" aria-label="Install App">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
      <span class="pwa-install-lbl">Install App</span>
    </button>

    <button type="button" class="icobtn" onclick="toggleAdminTheme()" title="Toggle Light / Dark Mode" aria-label="Toggle Light / Dark Mode">
      <svg class="admin-ico-moon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
      <svg class="admin-ico-sun" style="display:none;color:#FBBF24;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
    </button>

    <!-- Notifications -->
    <div class="nd" style="position:relative;">
      <button class="icobtn" onclick="toggleDrop('ndrop2')" title="Notifications">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
        <span class="rdot" id="adminNotifDot" style="{{ $pendingCount > 0 ? '' : 'display:none;' }}"></span>
      </button>
      <div class="ndrop" id="ndrop2" style="min-width:300px;right:0;left:auto;transform:none;">
        <div style="padding:.5rem .75rem .4rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
          <span style="font-size:.8rem;font-weight:700;color:#1E293B;">Notifications</span>
          <span id="adminNotifPendingBadge" style="font-size:.68rem;color:#94A3B8;">{{ $pendingCount }} pending</span>
        </div>
        @php
          // Recent pending/review requests as notifications
          $navNotifs = \Illuminate\Support\Facades\DB::table('event_requests as r')
            ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
            ->whereNull('r.deleted_at')
            ->whereIn('r.status', ['pending', 'review'])
            ->orderByDesc('r.created_at')
            ->limit(5)
            ->select('r.reference_number', 'r.event_name', 'r.status', 'r.created_at', 'u.name as org')
            ->get();
          // Recent organizer actions & decisions (approved, rejected, cancelled, rescheduled)
          $navRecent = \Illuminate\Support\Facades\DB::table('event_requests as r')
            ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
            ->whereNull('r.deleted_at')
            ->whereIn('r.status', ['approved', 'rejected', 'cancelled', 'rescheduled'])
            ->orderByDesc('r.updated_at')
            ->limit(5)
            ->select('r.reference_number', 'r.event_name', 'r.status', 'r.updated_at', 'r.cancellation_reason', 'u.name as org')
            ->get();
        @endphp

        <div id="adminNotifList">
        @forelse($navNotifs as $n)
        <a href="{{ route('admin.requests.index') }}?status={{ $n->status }}" class="di" style="align-items:flex-start;padding:.55rem .75rem;text-decoration:none;">
          <span style="width:7px;height:7px;border-radius:50%;background:#F59E0B;flex-shrink:0;margin-top:4px;"></span>
          <div style="margin-left:.5rem;">
            <p style="font-size:.75rem;color:#374151;line-height:1.4;font-weight:500;">
              {{ $n->reference_number }} — {{ \Illuminate\Support\Str::limit($n->event_name, 35) }}
            </p>
            <p style="font-size:.67rem;color:#94A3B8;margin-top:.1rem;">
              {{ ucfirst($n->status) }} · {{ $n->org ?? '—' }} · {{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}
            </p>
          </div>
        </a>
        @empty
        <div class="di" style="padding:.75rem;color:#94A3B8;font-size:.78rem;justify-content:center;">No pending requests</div>
        @endforelse

        @foreach($navRecent as $n)
        @php
          $dotCol = $n->status === 'approved' ? '#10B981' : (in_array($n->status, ['rejected','cancelled']) ? '#EF4444' : '#F59E0B');
        @endphp
        <a href="{{ route('admin.requests.index') }}?q={{ urlencode($n->reference_number) }}" class="di" style="align-items:flex-start;padding:.55rem .75rem;text-decoration:none;">
          <span style="width:7px;height:7px;border-radius:50%;background:{{ $dotCol }};flex-shrink:0;margin-top:4px;"></span>
          <div style="margin-left:.5rem;min-width:0;">
            <p style="font-size:.75rem;color:#374151;line-height:1.4;font-weight:500;">
              {{ $n->reference_number }} — {{ \Illuminate\Support\Str::limit($n->event_name, 35) }}
            </p>
            <p style="font-size:.67rem;color:#94A3B8;margin-top:.1rem;">
              {{ ucfirst($n->status) }} · {{ $n->org ?? '—' }} · {{ \Carbon\Carbon::parse($n->updated_at)->diffForHumans() }}
            </p>
          </div>
        </a>
        @endforeach
        </div>

        <div style="padding:.45rem .75rem;border-top:1px solid #F1F5F9;text-align:center;">
          <a href="{{ route('admin.requests.index') }}" style="font-size:.75rem;color:#0f2240;font-weight:600;text-decoration:none;">View all requests →</a>
        </div>
      </div>
    </div>

    <div class="nav-sep" style="width:1px;height:22px;background:rgba(255,255,255,.12);"></div>

    <!-- Profile -->
    <div class="nd" style="position:relative;">
      <button class="ppill" onclick="toggleDrop('pdrop')">
        <div class="ava">AD</div>
        <div style="text-align:left;">
          <div class="pname">{{ $authAdmin->name ?? session('admin_name', 'Admin') }}</div>
          <div class="prole">{{ isset($authAdmin) ? ucfirst($authAdmin->role) . ' — MGSO' : 'MGSO Personnel' }}</div>
        </div>
        <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="rgba(255,255,255,.5)" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
      </button>
      <div class="ndrop" id="pdrop" style="right:0;left:auto;transform:none;min-width:180px;">
        <div style="padding:.5rem .75rem;border-bottom:1px solid #F1F5F9;">
          <p style="font-size:.8rem;font-weight:700;color:#1E293B;">{{ $authAdmin->name ?? session('admin_name', 'Admin User') }}</p>
          <p style="font-size:.7rem;color:#94A3B8;">{{ $authAdmin->email ?? session('admin_email', 'admin@mgso.gov.ph') }}</p>
        </div>
        <button type="button" onclick="toggleDrop('pdrop');openProfilePanel('profile');" class="di" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:inherit;">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
          My Profile
        </button>
        <button type="button" onclick="toggleDrop('pdrop');openProfilePanel('settings');" class="di" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:inherit;">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          Settings
        </button>
        <div class="dsep"></div>
        <form method="POST" action="{{ route('admin.logout') }}" style="display:contents;">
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

{{-- ═══════════════════════════════
     BOTTOM NAV BAR  (mobile only)
     ═══════════════════════════════ --}}
@php $pendingCountNav = \Illuminate\Support\Facades\DB::table('event_requests')->whereNull('deleted_at')->whereIn('status',['pending','review'])->count(); @endphp
@php
  $adminActiveTab = match(true) {
      request()->routeIs('admin.dashboard')    => 'dashboard',
      request()->routeIs('admin.requests.*')   => 'requests',
      request()->routeIs('admin.schedule.*')   => 'schedule',
      request()->routeIs('admin.accounts.*')   => 'accounts',
      request()->routeIs('admin.reports.*')    => 'reports',
      default => ''
  };
@endphp
<nav class="bot-nav" aria-label="Bottom navigation">
  <div class="bot-nav-inner">

    {{-- Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
       class="bot-tab {{ $adminActiveTab === 'dashboard' ? 'active' : '' }}"
       title="Dashboard">
      <div class="bot-tab-pill">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M3 5a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 9a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3zm9-9a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2V5zm0 9a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z"/>
        </svg>
      </div>
    </a>

    {{-- Requests --}}
    <a href="{{ route('admin.requests.index') }}"
       class="bot-tab {{ $adminActiveTab === 'requests' ? 'active' : '' }}"
       title="Requests">
      <div class="bot-tab-pill">
        <span class="bot-badge" id="adminBotReqBadge" style="{{ $pendingCountNav > 0 ? '' : 'display:none;' }}">{{ $pendingCountNav > 9 ? '9+' : $pendingCountNav }}</span>
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path fill-rule="evenodd" d="M5.625 1.5H9a3.75 3.75 0 013.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 013.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 01-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875zM9.75 14.25a.75.75 0 000 1.5H15a.75.75 0 000-1.5H9.75zm0-3a.75.75 0 000 1.5H15a.75.75 0 000-1.5H9.75zm0-3a.75.75 0 000 1.5h3a.75.75 0 000-1.5h-3z" clip-rule="evenodd"/>
          <path d="M14.25 5.25a5.23 5.23 0 00-1.279-3.434 9.768 9.768 0 016.963 6.963A5.23 5.23 0 0016.5 7.5h-1.875a.375.375 0 01-.375-.375V5.25z"/>
        </svg>
      </div>
    </a>

    {{-- Schedule --}}
    <a href="{{ route('admin.schedule.index') }}"
       class="bot-tab {{ $adminActiveTab === 'schedule' ? 'active' : '' }}"
       title="Schedule">
      <div class="bot-tab-pill">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M12.75 12.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM7.5 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM8.25 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM9.75 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM10.5 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM12 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12.75 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM14.25 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 17.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM16.5 15.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 12.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM16.5 13.5a.75.75 0 100-1.5.75.75 0 000 1.5z"/>
          <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 017.5 3v1.5h9V3A.75.75 0 0118 3v1.5h.75a3 3 0 013 3v11.25a3 3 0 01-3 3H5.25a3 3 0 01-3-3V7.5a3 3 0 013-3H6V3a.75.75 0 01.75-.75zm13.5 9a1.5 1.5 0 00-1.5-1.5H5.25a1.5 1.5 0 00-1.5 1.5v7.5a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-7.5z" clip-rule="evenodd"/>
        </svg>
      </div>
    </a>

    @if(session('admin_role') === 'admin')
    {{-- Accounts --}}
    <a href="{{ route('admin.accounts.index') }}"
       class="bot-tab {{ $adminActiveTab === 'accounts' ? 'active' : '' }}"
       title="Accounts">
      <div class="bot-tab-pill">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.01.75.75 0 00.42-.643 4.875 4.875 0 00-6.957-4.611 8.586 8.586 0 011.71 5.157v.003z"/>
        </svg>
      </div>
    </a>
    @endif

    {{-- Reports --}}
    <a href="{{ route('admin.reports.index') }}"
       class="bot-tab {{ $adminActiveTab === 'reports' ? 'active' : '' }}"
       title="Reports">
      <div class="bot-tab-pill">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"/>
        </svg>
      </div>
    </a>

  </div>
</nav>
<div id="profileOverlay" onclick="closeProfilePanel()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:999;"></div>

<div id="profilePanel"
     style="position:fixed;top:0;right:0;width:min(380px,100vw);height:100vh;height:100dvh;background:#fff;z-index:1000;
            box-shadow:-8px 0 32px rgba(0,0,0,.15);display:flex;flex-direction:column;
            transform:translateX(105%);visibility:hidden;pointer-events:none;
            transition:transform .3s cubic-bezier(.4,0,.2,1), visibility .3s;overflow:hidden;">

    {{-- Panel header --}}
    <div style="background:#0f2240;padding:1.25rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:.875rem;">
            <div style="width:44px;height:44px;border-radius:50%;background:#C6922A;color:#fff;font-size:1rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                {{ strtoupper(substr(session('admin_name','A'), 0, 2)) }}
            </div>
            <div>
                <div style="font-size:.9rem;font-weight:800;color:#fff;">{{ session('admin_name', 'Admin User') }}</div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.5);margin-top:.1rem;">{{ ucfirst(session('admin_role','admin')) }} — MGSO</div>
            </div>
        </div>
        <button onclick="closeProfilePanel()"
                style="background:rgba(255,255,255,.1);border:none;cursor:pointer;width:30px;height:30px;border-radius:.375rem;color:#fff;font-size:1.1rem;display:flex;align-items:center;justify-content:center;">
            &times;
        </button>
    </div>

    {{-- Tabs --}}
    <div style="display:flex;border-bottom:1px solid #E2E8F0;flex-shrink:0;overflow-x:auto;">
        <button id="ptab-profile" onclick="switchPanelTab('profile')"
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:700;border:none;cursor:pointer;border-bottom:2px solid #0f2240;color:#0f2240;background:#fff;white-space:nowrap;transition:all .15s;">
            Profile
        </button>
        <button id="ptab-password" onclick="switchPanelTab('password')"
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:600;border:none;cursor:pointer;border-bottom:2px solid transparent;color:#94A3B8;background:#fff;white-space:nowrap;transition:all .15s;">
            Password
        </button>
        <button id="ptab-logs" onclick="switchPanelTab('logs')"
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:600;border:none;cursor:pointer;border-bottom:2px solid transparent;color:#94A3B8;background:#fff;white-space:nowrap;transition:all .15s;">
            Logs
        </button>
        <button id="ptab-settings" onclick="switchPanelTab('settings')"
                style="flex:1;padding:.65rem .5rem;font-size:.75rem;font-weight:600;border:none;cursor:pointer;border-bottom:2px solid transparent;color:#94A3B8;background:#fff;white-space:nowrap;transition:all .15s;">
            Settings
        </button>
    </div>

    {{-- Scrollable body --}}
    <div style="flex:1;overflow-y:auto;">

        {{-- Profile Tab --}}
        <div id="ppanel-profile" style="padding:1.5rem;">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                <input type="hidden" name="tab" value="profile_update"/>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Full Name</label>
                    <input name="admin_name" class="fi" value="{{ session('admin_name', $authAdmin->name ?? '') }}"
                           placeholder="Your full name" required/>
                </div>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Email Address</label>
                    <input type="email" name="admin_email" class="fi" value="{{ session('admin_email', $authAdmin->email ?? '') }}"
                           placeholder="your@email.com" required/>
                </div>

                <div style="margin-bottom:1.5rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Role</label>
                    <input class="fi" value="{{ ucfirst(session('admin_role', 'admin')) }} — MGSO" readonly
                           style="background:#F9FAFB;cursor:not-allowed;color:#94A3B8;"/>
                </div>

                <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Save Profile
                </button>
            </form>
        </div>

        {{-- Password Tab --}}
        <div id="ppanel-password" style="padding:1.5rem;display:none;">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                <input type="hidden" name="tab" value="security"/>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Current Password</label>
                    <input type="password" name="current_password" class="fi" placeholder="Enter current password" required/>
                </div>

                <div style="margin-bottom:1rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">New Password</label>
                    <input type="password" name="new_password" class="fi" placeholder="Min. 8 characters" required/>
                </div>

                <div style="margin-bottom:1.5rem;">
                    <label class="fl" style="font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="fi" placeholder="Repeat new password" required/>
                </div>

                <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:.5rem;padding:.7rem 1rem;font-size:.75rem;color:#92400E;display:flex;gap:.5rem;margin-bottom:1.25rem;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    Password must be at least 8 characters. You will be logged out after changing.
                </div>

                <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    Update Password
                </button>
            </form>
        </div>

        {{-- Logs Tab --}}
        <div id="ppanel-logs" style="padding:1.25rem;display:none;">
            <div style="font-size:.8rem;font-weight:700;color:#0f2240;margin-bottom:1rem;">Recent Activity</div>
            @php
                $panelLogs = \Illuminate\Support\Facades\DB::table('activity_logs')
                    ->orderByDesc('created_at')
                    ->limit(15)
                    ->get();
            @endphp
            @forelse($panelLogs as $log)
            <div style="display:flex;gap:.75rem;padding:.6rem 0;border-bottom:1px solid #F1F5F9;align-items:flex-start;">
                <div style="width:7px;height:7px;border-radius:50%;flex-shrink:0;margin-top:5px;background:{{
                    $log->log_type === 'success' ? '#10B981' :
                    ($log->log_type === 'danger'  ? '#EF4444' :
                    ($log->log_type === 'warning' ? '#F59E0B' : '#3B82F6')) }};"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.75rem;font-weight:600;color:#1E293B;">{{ $log->action }}</div>
                    <div style="font-size:.68rem;color:#64748B;margin-top:.1rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $log->description }}</div>
                    <div style="font-size:.63rem;color:#94A3B8;margin-top:.1rem;">
                        {{ $log->actor_name ?? '—' }} · {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:2rem;color:#94A3B8;font-size:.8rem;">No activity logs yet.</div>
            @endforelse
            <div style="margin-top:1rem;">
                <a href="{{ route('admin.logs.index') }}" data-no-appnav onclick="closeProfilePanel()" class="btn btn-ghost" style="width:100%;justify-content:center;font-size:.78rem;">
                    View All Logs →
                </a>
            </div>
        </div>

        {{-- Settings Tab --}}
        <div id="ppanel-settings" style="padding:1.25rem;display:none;">
            @php
                $ds       = \App\Support\SystemSettings::all();
                $lblStyle = 'font-size:.72rem;font-weight:600;color:#374151;display:block;margin-bottom:.25rem;';
            @endphp

            {{-- Category list --}}
            <div id="settings-home">
                <div style="font-size:.8rem;font-weight:700;color:#0f2240;margin-bottom:1rem;">System Settings</div>
                @foreach([
                    ['general',       'General',       '#6366F1', 'Basic system configuration and toggles'],
                    ['office',        'Office Info',   '#10B981', 'Facility name, address, contact details'],
                    ['notifications', 'Notifications', '#F59E0B', 'Email alerts and notification rules'],
                    ['booking',       'Booking Rules', '#3B82F6', 'Advance booking limits and operating hours'],
                    ['security',      'Security',      '#EF4444', 'Session, password policy, login attempts'],
                ] as [$sec, $label, $color, $desc])
                <button type="button" onclick="openSettingsSection('{{ $sec }}')" style="width:100%;display:flex;align-items:center;gap:.75rem;padding:.75rem;border-radius:.5rem;background:#F8FAFC;border:1px solid #E2E8F0;margin-bottom:.5rem;cursor:pointer;font-family:inherit;text-align:left;transition:border-color .15s;"
                   onmouseover="this.style.borderColor='#C6922A'" onmouseout="this.style.borderColor='#E2E8F0'">
                    <div style="width:34px;height:34px;border-radius:.5rem;background:{{ $color }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <div style="width:8px;height:8px;border-radius:50%;background:{{ $color }};"></div>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:.8rem;font-weight:600;color:#1E293B;">{{ $label }}</div>
                        <div style="font-size:.68rem;color:#94A3B8;margin-top:.1rem;">{{ $desc }}</div>
                    </div>
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </button>
                @endforeach

                <a href="{{ route('admin.reports.index') }}" data-no-appnav onclick="closeProfilePanel()" style="display:flex;align-items:center;gap:.75rem;padding:.75rem;border-radius:.5rem;background:#F8FAFC;border:1px solid #E2E8F0;text-decoration:none;margin-bottom:.5rem;transition:border-color .15s;"
                   onmouseover="this.style.borderColor='#C6922A'" onmouseout="this.style.borderColor='#E2E8F0'">
                    <div style="width:34px;height:34px;border-radius:.5rem;background:#8B5CF618;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <div style="width:8px;height:8px;border-radius:50%;background:#8B5CF6;"></div>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:.8rem;font-weight:600;color:#1E293B;">Reports</div>
                        <div style="font-size:.68rem;color:#94A3B8;margin-top:.1rem;">Generate and export event reports</div>
                    </div>
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            {{-- GENERAL --}}
            <div id="settings-sec-general" data-settings-sec style="display:none;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.875rem;">
                    <button type="button" onclick="closeSettingsSection()" style="background:#F1F5F9;border:none;border-radius:.4rem;padding:.3rem .55rem;font-size:.7rem;font-weight:700;color:#475569;cursor:pointer;font-family:inherit;">&larr; Back</button>
                    <div style="font-size:.78rem;font-weight:800;color:#0f2240;">General</div>
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    <input type="hidden" name="tab" value="general"/>
                    <div style="margin-bottom:.65rem;">
                        <label style="{{ $lblStyle }}">System Name</label>
                        <input name="system_name" class="fi" value="{{ $ds['system_name'] }}"/>
                    </div>
                    <div style="margin-bottom:.65rem;">
                        <label style="{{ $lblStyle }}">Timezone</label>
                        <select name="timezone" class="fi">
                            <option {{ $ds['timezone']==='Asia/Manila'?'selected':'' }}>Asia/Manila</option>
                            <option {{ $ds['timezone']==='UTC'?'selected':'' }}>UTC</option>
                        </select>
                    </div>
                    <div style="margin-bottom:.65rem;">
                        <label style="{{ $lblStyle }}">Date Format</label>
                        <select name="date_format" class="fi">
                            @foreach(['MMM DD, YYYY','YYYY-MM-DD','DD/MM/YYYY'] as $df)
                            <option {{ $ds['date_format']===$df?'selected':'' }}>{{ $df }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom:.75rem;">
                        <label style="{{ $lblStyle }}">System Description</label>
                        <textarea name="description" class="fi" rows="3">{{ $ds['description'] }}</textarea>
                    </div>
                    @foreach([
                        ['online_requests','Online Request Submission'],
                        ['public_schedule','Public Schedule Visibility'],
                        ['maintenance','Maintenance Mode'],
                    ] as [$k,$lbl])
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.6rem .75rem;border:1px solid #EEF1F6;border-radius:.5rem;margin-bottom:.5rem;">
                        <div style="font-size:.74rem;font-weight:600;color:#1E293B;min-width:0;">{{ $lbl }}</div>
                        <button type="button" class="tsw {{ ($ds[$k] ?? '0')==='1'?'on':'off' }}" onclick="toggleSwitch(this);this.nextElementSibling.value=this.classList.contains('on')?'1':'0'" style="flex-shrink:0;"><div class="tdot"></div></button>
                        <input type="hidden" name="{{ $k }}" value="{{ ($ds[$k] ?? '0')==='1'?'1':'0' }}"/>
                    </div>
                    @endforeach
                    <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;margin-top:.4rem;">Save General Settings</button>
                </form>
            </div>

            {{-- OFFICE INFO --}}
            <div id="settings-sec-office" data-settings-sec style="display:none;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.875rem;">
                    <button type="button" onclick="closeSettingsSection()" style="background:#F1F5F9;border:none;border-radius:.4rem;padding:.3rem .55rem;font-size:.7rem;font-weight:700;color:#475569;cursor:pointer;font-family:inherit;">&larr; Back</button>
                    <div style="font-size:.78rem;font-weight:800;color:#0f2240;">Office Info</div>
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    <input type="hidden" name="tab" value="office"/>
                    @foreach([
                        ['facility_name','Facility Name','text'],
                        ['office_name','Managing Office','text'],
                        ['office_address','Office Address','text'],
                        ['office_phone','Contact Number','text'],
                        ['office_email','Official Email','email'],
                        ['office_hours','Office Hours','text'],
                    ] as [$k,$lbl,$type])
                    <div style="margin-bottom:.65rem;">
                        <label style="{{ $lblStyle }}">{{ $lbl }}</label>
                        <input name="{{ $k }}" type="{{ $type }}" class="fi" value="{{ $ds[$k] ?? '' }}"/>
                    </div>
                    @endforeach
                    <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;margin-top:.4rem;">Save Office Info</button>
                </form>
            </div>

            {{-- NOTIFICATIONS --}}
            <div id="settings-sec-notifications" data-settings-sec style="display:none;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.875rem;">
                    <button type="button" onclick="closeSettingsSection()" style="background:#F1F5F9;border:none;border-radius:.4rem;padding:.3rem .55rem;font-size:.7rem;font-weight:700;color:#475569;cursor:pointer;font-family:inherit;">&larr; Back</button>
                    <div style="font-size:.78rem;font-weight:800;color:#0f2240;">Notifications</div>
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    <input type="hidden" name="tab" value="notifications"/>
                    <div style="margin-bottom:.65rem;">
                        <label style="{{ $lblStyle }}">Notification Email</label>
                        <input name="notif_email" type="email" class="fi" value="{{ $ds['notif_email'] }}"/>
                    </div>
                    <div style="margin-bottom:.75rem;">
                        <label style="{{ $lblStyle }}">Sender Name</label>
                        <input name="sender_name" class="fi" value="{{ $ds['sender_name'] }}"/>
                    </div>
                    @foreach([
                        ['notif_new_request','New Request Submitted'],
                        ['notif_status_update','Request Status Updated'],
                        ['notif_conflict','Schedule Conflict Detected'],
                        ['notif_daily_summary','Daily Summary Report'],
                        ['notif_reminder','Event Reminder'],
                    ] as [$k,$lbl])
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.6rem .75rem;border:1px solid #EEF1F6;border-radius:.5rem;margin-bottom:.5rem;">
                        <div style="font-size:.74rem;font-weight:600;color:#1E293B;min-width:0;">{{ $lbl }}</div>
                        <button type="button" class="tsw {{ ($ds[$k] ?? '0')==='1'?'on':'off' }}" onclick="toggleSwitch(this);this.nextElementSibling.value=this.classList.contains('on')?'1':'0'" style="flex-shrink:0;"><div class="tdot"></div></button>
                        <input type="hidden" name="{{ $k }}" value="{{ ($ds[$k] ?? '0')==='1'?'1':'0' }}"/>
                    </div>
                    @endforeach
                    <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;margin-top:.4rem;">Save Notifications</button>
                </form>
            </div>

            {{-- BOOKING RULES --}}
            <div id="settings-sec-booking" data-settings-sec style="display:none;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.875rem;">
                    <button type="button" onclick="closeSettingsSection()" style="background:#F1F5F9;border:none;border-radius:.4rem;padding:.3rem .55rem;font-size:.7rem;font-weight:700;color:#475569;cursor:pointer;font-family:inherit;">&larr; Back</button>
                    <div style="font-size:.78rem;font-weight:800;color:#0f2240;">Booking Rules</div>
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    <input type="hidden" name="tab" value="booking"/>
                    @foreach([
                        ['min_advance','Min. Advance Booking (days)'],
                        ['max_advance','Max. Advance Booking (days)'],
                        ['max_duration','Max. Event Duration (hours)'],
                        ['auto_reject_days','Auto-Reject After (days)'],
                        ['operating_start','Operating Hours Start'],
                        ['operating_end','Operating Hours End'],
                    ] as [$k,$lbl])
                    <div style="margin-bottom:.65rem;">
                        <label style="{{ $lblStyle }}">{{ $lbl }}</label>
                        <input name="{{ $k }}" class="fi" value="{{ $ds[$k] ?? '' }}"/>
                    </div>
                    @endforeach
                    <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;margin-top:.4rem;">Save Booking Rules</button>
                </form>
            </div>

            {{-- SECURITY --}}
            <div id="settings-sec-security" data-settings-sec style="display:none;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.875rem;">
                    <button type="button" onclick="closeSettingsSection()" style="background:#F1F5F9;border:none;border-radius:.4rem;padding:.3rem .55rem;font-size:.7rem;font-weight:700;color:#475569;cursor:pointer;font-family:inherit;">&larr; Back</button>
                    <div style="font-size:.78rem;font-weight:800;color:#0f2240;">Security</div>
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    <input type="hidden" name="tab" value="security"/>
                    @foreach([
                        ['session_timeout','Session Timeout (minutes)'],
                        ['max_login_attempts','Max Login Attempts'],
                        ['min_password_length','Minimum Password Length'],
                        ['lockout_duration','Lockout Duration (minutes)'],
                    ] as [$k,$lbl])
                    <div style="margin-bottom:.65rem;">
                        <label style="{{ $lblStyle }}">{{ $lbl }}</label>
                        <input name="{{ $k }}" type="number" class="fi" value="{{ $ds[$k] ?? '' }}"/>
                    </div>
                    @endforeach
                    @foreach([
                        ['require_uppercase','Require Uppercase in Password'],
                        ['require_number','Require Number in Password'],
                        ['log_all_actions','Log All Admin Actions'],
                        ['two_factor','Two-Factor Authentication'],
                    ] as [$k,$lbl])
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.6rem .75rem;border:1px solid #EEF1F6;border-radius:.5rem;margin-bottom:.5rem;">
                        <div style="font-size:.74rem;font-weight:600;color:#1E293B;min-width:0;">{{ $lbl }}</div>
                        <button type="button" class="tsw {{ ($ds[$k] ?? '0')==='1'?'on':'off' }}" onclick="toggleSwitch(this);this.nextElementSibling.value=this.classList.contains('on')?'1':'0'" style="flex-shrink:0;"><div class="tdot"></div></button>
                        <input type="hidden" name="{{ $k }}" value="{{ ($ds[$k] ?? '0')==='1'?'1':'0' }}"/>
                    </div>
                    @endforeach
                    <div style="font-size:.68rem;color:#94A3B8;margin:.4rem 0 .6rem;">To change your login password, use the <strong>Password</strong> tab.</div>
                    <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center;">Save Security Settings</button>
                </form>
            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div style="padding:1rem 1.5rem;border-top:1px solid #E2E8F0;flex-shrink:0;">
        <form method="POST" action="{{ route('admin.logout') }}">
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
<div id="adminAppToast" class="app-toast ok" role="status">
  <svg style="flex-shrink:0;margin-top:1px;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  <span style="flex:1;font-size:.8125rem;font-weight:600;line-height:1.4;">{{ session('success') }}</span>
  <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;font-size:1.1rem;line-height:1;cursor:pointer;opacity:.7;">&times;</button>
</div>
@elseif(session('error') || $errors->any())
<div id="adminAppToast" class="app-toast err" role="alert">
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
function toggleDrop(id){
  const all=['rdrop','sdrop','ndrop2','pdrop'];
  all.forEach(d=>{ if(d!==id) document.getElementById(d)?.classList.remove('show'); });
  document.getElementById(id)?.classList.toggle('show');
}
document.addEventListener('click',function(e){
  if(!e.target.closest('.nd')&&!e.target.closest('.ppill')&&!e.target.closest('.icobtn')){
    ['rdrop','sdrop','ndrop2','pdrop'].forEach(d=>document.getElementById(d)?.classList.remove('show'));
  }
});
function switchTab(group,id){
  document.querySelectorAll('[data-tabgroup="'+group+'"]').forEach(el=>{
    el.classList.toggle('active', el.dataset.tabid===id);
  });
  document.querySelectorAll('[data-tabpanel="'+group+'"]').forEach(el=>{
    el.classList.toggle('hidden', el.dataset.tabid!==id);
  });
}
function toggleSwitch(el){
  el.classList.toggle('on');
  el.classList.toggle('off');
}
function openModal(id){ var el=document.getElementById(id); if(el) el.classList.remove('hidden'); }
function closeModal(id){ var el=document.getElementById(id); if(el) el.classList.add('hidden'); }
document.addEventListener('keydown',function(e){
  if(e.key==='Escape') document.querySelectorAll('.mback').forEach(m=>m.classList.add('hidden'));
});

// Profile slide panel
function openProfilePanel(tab) {
  var pp = document.getElementById('profilePanel');
  var po = document.getElementById('profileOverlay');
  if (pp) {
    pp.style.visibility = 'visible';
    pp.style.pointerEvents = 'auto';
    pp.style.transform = 'translateX(0)';
  }
  if (po) po.style.display = 'block';
  document.body.style.overflow = 'hidden';
  switchPanelTab(tab || 'profile');
  if (tab === 'settings' && typeof closeSettingsSection === 'function') closeSettingsSection();
}
function openSettingsSection(key) {
  var home = document.getElementById('settings-home');
  if (home) home.style.display = 'none';
  document.querySelectorAll('[data-settings-sec]').forEach(function(el) { el.style.display = 'none'; });
  var sec = document.getElementById('settings-sec-' + key);
  if (sec) sec.style.display = 'block';
}
function closeSettingsSection() {
  document.querySelectorAll('[data-settings-sec]').forEach(function(el) { el.style.display = 'none'; });
  var home = document.getElementById('settings-home');
  if (home) home.style.display = 'block';
}
function closeProfilePanel() {
  var pp = document.getElementById('profilePanel');
  var po = document.getElementById('profileOverlay');
  if (pp) {
    pp.style.transform = 'translateX(105%)';
    pp.style.visibility = 'hidden';
    pp.style.pointerEvents = 'none';
  }
  if (po) po.style.display = 'none';
  document.body.style.overflow = '';
}
function switchPanelTab(tab) {
  var tabs = ['profile','password','logs','settings'];
  tabs.forEach(function(t) {
    var btn   = document.getElementById('ptab-' + t);
    var panel = document.getElementById('ppanel-' + t);
    var active = t === tab;
    if(btn) {
      btn.style.borderBottomColor = active ? '#0f2240' : 'transparent';
      btn.style.color             = active ? '#0f2240' : '#94A3B8';
      btn.style.fontWeight        = active ? '700' : '600';
    }
    if(panel) panel.style.display = active ? 'block' : 'none';
  });
}
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeProfilePanel();
});

// More sheet (bottom) — safe guards if element is absent
function openMoreSheet(){
  var ms = document.getElementById('moreSheetBackdrop');
  if (!ms) return;
  ms.classList.add('open');
  document.body.style.overflow='hidden';
}
function closeMoreSheet(){
  var ms = document.getElementById('moreSheetBackdrop');
  if (!ms) return;
  ms.classList.remove('open');
  document.body.style.overflow='';
}
document.addEventListener('keydown',function(e){if(e.key==='Escape')closeMoreSheet();});
document.addEventListener('DOMContentLoaded',function(){
  var toast=document.getElementById('adminAppToast');
  if(toast){
    setTimeout(function(){
      toast.style.transition='opacity .3s, transform .3s';
      toast.style.opacity='0';
      toast.style.transform='translateY(-6px)';
      setTimeout(function(){toast.remove();},320);
    },5000);
  }
});

// ── Real-Time Notification Bell, Page Data Sync & Instant Approvals (No Refresh) ──
(function(){
  var SYNC_URL = "{{ route('admin.live-sync') }}";
  var lastChecksum = null;
  var lastEventKey = null;
  var pendingDomSwap = false;
  var syncBusy = false;

  function escHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function(c) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
    });
  }

  window.showAdminLiveToast = function(msg, type) {
    var existing = document.getElementById('adminLiveToast');
    if (existing) existing.remove();
    var div = document.createElement('div');
    div.id = 'adminLiveToast';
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
    var pp = document.getElementById('profilePanel');
    if (pp && pp.style.visibility === 'visible') return true;
    var active = document.activeElement;
    if (active && ['INPUT','TEXTAREA','SELECT'].indexOf(active.tagName) !== -1) {
      var type = (active.type || '').toLowerCase();
      if (type !== 'checkbox' && type !== 'radio' && type !== 'submit' && type !== 'button') return true;
    }
    return false;
  }

  function renderNotifs(data) {
    var cnt = parseInt(data.pending_count || 0, 10);
    var dot = document.getElementById('adminNotifDot');
    var badge = document.getElementById('adminNavReqBadge');
    var botBadge = document.getElementById('adminBotReqBadge');
    var hdrCount = document.getElementById('adminNotifPendingBadge');

    if (dot) dot.style.display = cnt > 0 ? '' : 'none';
    if (badge) {
      badge.textContent = cnt;
      badge.style.display = cnt > 0 ? '' : 'none';
    }
    if (botBadge) {
      botBadge.textContent = cnt > 9 ? '9+' : cnt;
      botBadge.style.display = cnt > 0 ? '' : 'none';
    }
    if (hdrCount) hdrCount.textContent = cnt + ' pending';

    var list = document.getElementById('adminNotifList');
    if (!list) return;

    var html = '';
    var pending = data.nav_notifs || [];
    if (pending.length === 0) {
      html += '<div class="di" style="padding:.75rem;color:#94A3B8;font-size:.78rem;justify-content:center;">No pending requests</div>';
    } else {
      pending.forEach(function(n) {
        html += '<a href="' + escHtml(n.url) + '" class="di" style="align-items:flex-start;padding:.55rem .75rem;text-decoration:none;">' +
          '<span style="width:7px;height:7px;border-radius:50%;background:#F59E0B;flex-shrink:0;margin-top:4px;"></span>' +
          '<div style="margin-left:.5rem;"><p style="font-size:.75rem;color:#374151;line-height:1.4;font-weight:500;">' +
          escHtml(n.ref) + ' — ' + escHtml(n.title) + '</p>' +
          '<p style="font-size:.67rem;color:#94A3B8;margin-top:.1rem;">' +
          escHtml(n.status.charAt(0).toUpperCase() + n.status.slice(1)) + ' · ' + escHtml(n.org) + ' · ' + escHtml(n.time_ago) +
          '</p></div></a>';
      });
    }

    (data.nav_recent || []).forEach(function(n) {
      var col = n.status === 'approved' ? '#10B981' : (n.status === 'rejected' || n.status === 'cancelled' ? '#EF4444' : '#F59E0B');
      html += '<a href="' + escHtml(n.url) + '" class="di" style="align-items:flex-start;padding:.55rem .75rem;text-decoration:none;">' +
        '<span style="width:7px;height:7px;border-radius:50%;background:' + col + ';flex-shrink:0;margin-top:4px;"></span>' +
        '<div style="margin-left:.5rem;min-width:0;"><p style="font-size:.75rem;color:#374151;line-height:1.4;font-weight:500;">' +
        escHtml(n.ref) + ' — ' + escHtml(n.title) + '</p>' +
        '<p style="font-size:.67rem;color:#94A3B8;margin-top:.1rem;">' +
        escHtml(n.status.charAt(0).toUpperCase() + n.status.slice(1)) + ' · ' + escHtml(n.org) + ' · ' + escHtml(n.time_ago) +
        '</p></div></a>';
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
      var cbState = document.getElementById('conflictBody')?.style.display;
      var ubState = document.getElementById('upevBody')?.style.display;

      var scripts = Array.prototype.slice.call(newMain.querySelectorAll('script'));
      scripts.forEach(function(s) { s.parentNode.removeChild(s); });

      curMain.innerHTML = newMain.innerHTML;

      scripts.forEach(function(s) {
        if (!s.src && s.textContent.trim()) {
          try { (0, eval)(s.textContent); } catch (e) {}
        }
      });

      if (cbState !== undefined && document.getElementById('conflictBody')) {
        document.getElementById('conflictBody').style.display = cbState;
      }
      if (ubState !== undefined && document.getElementById('upevBody')) {
        document.getElementById('upevBody').style.display = ubState;
      }

      window.scrollTo(0, scrollY);
    }).catch(function(){});
  }

  window.pollAdminLiveSync = function(forceSwap) {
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
          var label = ev.status === 'pending' ? 'New Request' : ('Request ' + ev.status.charAt(0).toUpperCase() + ev.status.slice(1));
          window.showAdminLiveToast(label + ': ' + ev.ref + ' (' + ev.event + ')', ev.status === 'rejected' || ev.status === 'cancelled' ? 'err' : 'ok');
          if (window.mgsoPwaPush && typeof window.mgsoPwaPush.showLocalNotification === 'function') {
            window.mgsoPwaPush.showLocalNotification(
              label,
              (ev.org ? ev.org + ' — ' : '') + ev.ref + ' (' + ev.event + ')',
              @json(route('admin.requests.index', [], false)) + '?q=' + encodeURIComponent(ev.ref || ''),
              ev.id ? ('req-' + ev.id + '-' + ev.status) : ('admin-ev-' + ev.key)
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

  // Intercept Approve, Reject, and Schedule actions for instant zero-refresh updates
  document.addEventListener('submit', function(e) {
    if (e.defaultPrevented) return;
    var form = e.target;
    if (!form || !form.action) return;
    var isLiveAction = /\/admin\/(requests\/\d+(\/(approve|reject|archive|restore))?|schedule(\/\d+(\/(archive|restore))?)?)$/.test(form.action.split('?')[0]) && (form.method || '').toUpperCase() === 'POST';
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
      document.querySelectorAll('.mback').forEach(function(m) { m.classList.add('hidden'); });
      if (result.ok && result.body && result.body.ok !== false) {
        window.showAdminLiveToast(result.body.message || 'Action completed successfully.', 'ok');
        lastChecksum = '__force__';
        return window.pollAdminLiveSync(true);
      } else {
        var errMsg = (result.body && (result.body.message || (result.body.errors && Object.values(result.body.errors)[0][0]))) || 'Action failed.';
        window.showAdminLiveToast(errMsg, 'err');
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

  // Flush queued DOM sync as soon as user closes modal/dropdown or blurs field
  document.addEventListener('click', function() {
    if (pendingDomSwap && !isUiBusy()) swapMainContent(false);
  });
  document.addEventListener('focusout', function() {
    setTimeout(function() {
      if (pendingDomSwap && !isUiBusy()) swapMainContent(false);
    }, 200);
  });

  document.addEventListener('DOMContentLoaded', function() {
    window.pollAdminLiveSync(false);
    setInterval(function() {
      if (!document.hidden) window.pollAdminLiveSync(false);
    }, 4000);
  });
  document.addEventListener('visibilitychange', function() {
    if (!document.hidden) window.pollAdminLiveSync(false);
  });

  // ── App-Shell Navigation with Skeleton Loading (Topnav & Bottom Nav stay fixed) ──
  var navAbort = null;

  function renderAdminSkeleton() {
    var main = document.querySelector('main');
    if (!main) return;
    main.innerHTML =
      '<div class="sk-wrap" aria-busy="true" aria-label="Loading content">' +
        '<div class="sk-head">' +
          '<div>' +
            '<div class="sk-bone" style="width:190px;height:22px;margin-bottom:8px;"></div>' +
            '<div class="sk-bone" style="width:260px;height:13px;"></div>' +
          '</div>' +
          '<div class="sk-bone" style="width:118px;height:36px;border-radius:.75rem;"></div>' +
        '</div>' +
        '<div class="sk-stats">' +
          '<div class="sk-stat-card"><div class="sk-bone" style="width:55%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:42%;height:26px;"></div></div>' +
          '<div class="sk-stat-card"><div class="sk-bone" style="width:60%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:38%;height:26px;"></div></div>' +
          '<div class="sk-stat-card"><div class="sk-bone" style="width:50%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:45%;height:26px;"></div></div>' +
          '<div class="sk-stat-card"><div class="sk-bone" style="width:58%;height:11px;margin-bottom:12px;"></div><div class="sk-bone" style="width:40%;height:26px;"></div></div>' +
        '</div>' +
        '<div class="sk-card" style="margin-bottom:1rem;">' +
          '<div style="display:flex;gap:.625rem;margin-bottom:1rem;">' +
            '<div class="sk-bone" style="flex:1;height:38px;border-radius:.75rem;"></div>' +
            '<div class="sk-bone" style="width:130px;height:38px;border-radius:.75rem;"></div>' +
          '</div>' +
          '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:45%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:28%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
          '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:58%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:34%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
          '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:40%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:30%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
          '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:52%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:26%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
          '<div class="sk-row"><div style="flex:1;"><div class="sk-bone" style="width:48%;height:14px;margin-bottom:7px;"></div><div class="sk-bone" style="width:32%;height:11px;"></div></div><div class="sk-bone" style="width:74px;height:24px;border-radius:999px;"></div></div>' +
        '</div>' +
      '</div>';
  }

  function updateAdminActiveNav(targetUrl) {
    var path;
    try { path = new URL(targetUrl, window.location.origin).pathname; } catch (e) { return; }

    var section = 'dashboard';
    if (path.indexOf('/admin/requests') === 0) section = 'requests';
    else if (path.indexOf('/admin/schedule') === 0) section = 'schedule';
    else if (path.indexOf('/admin/accounts') === 0) section = 'accounts';
    else if (path.indexOf('/admin/reports') === 0) section = 'reports';
    else if (path.indexOf('/admin/logs') === 0) section = 'logs';
    else if (path.indexOf('/admin/settings') === 0) section = 'settings';

    document.querySelectorAll('.topnav .nlink').forEach(function(el) {
      var href = el.getAttribute('href') || '';
      var isReqBtn = !href && el.getAttribute('onclick') && el.getAttribute('onclick').indexOf('rdrop') !== -1;
      if (isReqBtn) {
        el.classList.toggle('active', section === 'requests');
      } else if (href) {
        var hp = new URL(href, window.location.origin).pathname;
        el.classList.toggle('active',
          (section === 'dashboard' && hp === '/admin') ||
          (section === 'schedule' && hp.indexOf('/admin/schedule') === 0) ||
          (section === 'accounts' && hp.indexOf('/admin/accounts') === 0) ||
          (section === 'reports' && hp.indexOf('/admin/reports') === 0)
        );
      }
    });

    document.querySelectorAll('.bot-nav .bot-tab').forEach(function(el) {
      var href = el.getAttribute('href') || '';
      if (!href) return;
      var hp = new URL(href, window.location.origin).pathname;
      var active = (section === 'dashboard' && hp === '/admin')
        || (section === 'requests' && hp.indexOf('/admin/requests') === 0)
        || (section === 'schedule' && hp.indexOf('/admin/schedule') === 0)
        || (section === 'accounts' && hp.indexOf('/admin/accounts') === 0)
        || (section === 'reports' && hp.indexOf('/admin/reports') === 0);
      el.classList.toggle('active', active);
    });
  }

  function appAdminNavigate(href, pushHistory) {
    ['rdrop','sdrop','ndrop2','pdrop'].forEach(function(d) {
      document.getElementById(d)?.classList.remove('show');
    });
    if (typeof closeMoreSheet === 'function') closeMoreSheet();
    if (typeof closeProfilePanel === 'function') closeProfilePanel();

    if (navAbort) {
      try { navAbort.abort(); } catch (e) {}
    }
    navAbort = typeof AbortController !== 'undefined' ? new AbortController() : null;

    updateAdminActiveNav(href);
    renderAdminSkeleton();
    window.scrollTo(0, 0);

    var delay = new Promise(function(resolve) { setTimeout(resolve, 190); });
    var req = fetch(href, {
      credentials: 'same-origin',
      signal: navAbort ? navAbort.signal : undefined,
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
      updateAdminActiveNav(payload.url);

      var scripts = Array.prototype.slice.call(newMain.querySelectorAll('script'));
      scripts.forEach(function(s) { s.parentNode.removeChild(s); });
      curMain.innerHTML = newMain.innerHTML;
      scripts.forEach(function(s) {
        if (!s.src && s.textContent.trim()) {
          try { (0, eval)(s.textContent); } catch (e) {}
        }
      });

      window.pollAdminLiveSync(false);
    }).catch(function(err) {
      if (err && err.name === 'AbortError') return;
      window.location.href = href;
    });
  }

  document.addEventListener('click', function(e) {
    if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
    var a = e.target.closest('a[href]');
    if (!a) return;
    if (a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-no-appnav')) return;
    var rawHref = a.getAttribute('href') || '';
    if (!rawHref || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0) return;

    var url;
    try { url = new URL(a.href, window.location.origin); } catch (ex) { return; }
    if (url.origin !== window.location.origin) return;
    if (url.pathname.indexOf('/admin') !== 0) return;
    if (url.pathname.indexOf('/admin/logs/export') === 0 || url.pathname.indexOf('/admin/reports/export') === 0) return;

    e.preventDefault();
    appAdminNavigate(url.href, true);
  });

  document.addEventListener('submit', function(e) {
    var form = e.target;
    if (!form || !form.action || (form.method || 'GET').toUpperCase() !== 'GET') return;
    var url;
    try { url = new URL(form.action, window.location.origin); } catch (ex) { return; }
    if (url.origin !== window.location.origin || url.pathname.indexOf('/admin') !== 0) return;

    e.preventDefault();
    var params = new URLSearchParams(new FormData(form));
    var qs = params.toString();
    appAdminNavigate(url.pathname + (qs ? '?' + qs : ''), true);
  });

  window.addEventListener('popstate', function() {
    if (window.location.pathname.indexOf('/admin') === 0) {
      appAdminNavigate(window.location.href, false);
    }
  });

  function syncAdminThemeIcons() {
    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    document.querySelectorAll('.admin-ico-moon').forEach(function(el) { el.style.display = isDark ? 'none' : ''; });
    document.querySelectorAll('.admin-ico-sun').forEach(function(el) { el.style.display = isDark ? '' : 'none'; });
  }
  window.toggleAdminTheme = function() {
    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    var next = isDark ? 'light' : 'dark';
    if (next === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
    else document.documentElement.removeAttribute('data-theme');
    try { localStorage.setItem('mgso_theme', next); } catch (e) {}
    syncAdminThemeIcons();
  };
  syncAdminThemeIcons();
})();
</script>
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
@include('partials.pwa-scripts', ['pwaRole' => 'admin'])
</body>
</html>
