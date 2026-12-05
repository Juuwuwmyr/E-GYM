<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="MGSO-GymSched — Gymnasium Event Request and Scheduling Management System for Mena G. Valencia Gymnasium." />
    <title>@yield('title', 'MGSO-GymSched') — Mena G. Valencia Gymnasium</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter','ui-sans-serif','system-ui','sans-serif'] },
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; margin:0; padding:0; -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; background: #F8FAFC; color: #0F172A; -webkit-font-smoothing: antialiased; overflow-x: clip; font-variant-numeric: tabular-nums; }

        /* ─── Typography ─── */
        .label-tag       { display:inline-flex; align-items:center; gap:.4rem; font-size:0.7rem; font-weight:700; letter-spacing:0.11em; text-transform:uppercase; color:#B47B16; background:rgba(198,146,42,0.1); padding:0.28rem 0.7rem; border-radius:999px; }
        .section-title   { font-size:clamp(1.65rem, 3vw, 2.35rem); font-weight:800; color:#0F2240; line-height:1.15; letter-spacing:-0.025em; }
        .section-desc    { font-size:0.95rem; color:#64748B; line-height:1.7; }

        /* ─── Layout ─── */
        .container-lg    { max-width: 1180px; margin: 0 auto; padding: 0 1.5rem; }
        .section-gap     { padding-top: 5.5rem; padding-bottom: 5.5rem; }

        /* ─── Buttons ─── */
        .btn-navy   { display:inline-flex; align-items:center; justify-content:center; gap:0.45rem; background:linear-gradient(135deg,#0f2240 0%,#1a3768 100%); color:#fff; font-size:0.875rem; font-weight:600; padding:0.65rem 1.35rem; border-radius:0.75rem; border:1px solid rgba(15,34,64,0.1); text-decoration:none; transition:transform .15s,box-shadow .15s,filter .15s; white-space:nowrap; box-shadow:0 4px 14px rgba(15,34,64,0.18); cursor:pointer; }
        .btn-navy:hover   { filter:brightness(1.08); transform:translateY(-1px); }
        .btn-navy:active  { transform:scale(0.98); }
        .btn-gold   { display:inline-flex; align-items:center; justify-content:center; gap:0.45rem; background:linear-gradient(135deg,#D4A038 0%,#b48120 100%); color:#fff; font-size:0.875rem; font-weight:700; padding:0.65rem 1.35rem; border-radius:0.75rem; border:none; text-decoration:none; transition:transform .15s,box-shadow .15s,filter .15s; white-space:nowrap; box-shadow:0 6px 18px rgba(198,146,42,0.32); cursor:pointer; }
        .btn-gold:hover   { filter:brightness(1.06); transform:translateY(-1px); }
        .btn-gold:active  { transform:scale(0.98); }
        .btn-outline-navy { display:inline-flex; align-items:center; justify-content:center; gap:0.45rem; background:#fff; color:#0f2240; font-size:0.875rem; font-weight:600; padding:0.62rem 1.3rem; border-radius:0.75rem; border:1.5px solid rgba(15,34,64,0.16); text-decoration:none; transition:background .15s,border-color .15s,transform .15s; white-space:nowrap; cursor:pointer; }
        .btn-outline-navy:hover { background:#F1F5F9; border-color:rgba(15,34,64,0.3); }

        /* ─── Nav ─── */
        .nav-link { font-size:0.84rem; font-weight:600; color:#475569; text-decoration:none; padding:0.42rem 0.78rem; border-radius:0.55rem; transition:color .15s,background .15s; }
        .nav-link:hover { color:#0f2240; background:rgba(15,34,64,0.06); }
        .nav-link.active { color:#0f2240; background:rgba(15,34,64,0.08); }

        /* ─── Cards ─── */
        .prog-card, .feat-card { background:#fff; border:1px solid rgba(15,34,64,0.08); border-radius:1rem; padding:1.5rem; box-shadow:0 1px 3px rgba(15,34,64,0.04), 0 8px 24px rgba(15,34,64,0.03); transition:border-color .2s,box-shadow .2s,transform .2s; }
        .feat-card:hover { border-color:rgba(198,146,42,0.45); box-shadow:0 12px 32px rgba(15,34,64,0.08); transform:translateY(-2px); }

        /* ─── Badge/Tag ─── */
        .tag        { display:inline-flex; align-items:center; gap:0.35rem; font-size:0.68rem; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; padding:0.24rem 0.65rem; border-radius:999px; }
        .tag-gold   { background:#FEF3C7; color:#92400E; }
        .tag-blue   { background:#DBEAFE; color:#1E40AF; }
        .tag-green  { background:#D1FAE5; color:#065F46; }
        .tag-gray   { background:#F1F5F9; color:#475569; }

        /* ─── Schedule list row ─── */
        .sched-row  { display:grid; grid-template-columns:1fr 1.35fr 2fr auto; gap:0.75rem; align-items:center; padding:0.95rem 1.25rem; border-bottom:1px solid #F1F5F9; font-size:0.84rem; transition:background .12s; }
        .sched-row:last-child { border-bottom:none; }
        .sched-row:hover { background:#F8FAFC; }
        @media (max-width: 639px) {
            .sched-head { display: none !important; }
            .sched-row { grid-template-columns: minmax(0, 1fr) auto; gap: 0.45rem 0.75rem; padding: 0.9rem 1rem; align-items: start; }
            .sched-row > div:nth-child(2) { text-align:right; font-size:0.72rem; }
            .sched-row > div:nth-child(3) { grid-column:1 / span 2; min-width:0; }
            .sched-row > div:nth-child(4) { grid-column:1 / span 2; margin-top:0.1rem; }
        }

        /* ─── Step ─── */
        .step-num   { width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg,#0f2240 0%,#1a3768 100%); color:#fff; font-size:0.85rem; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 4px 12px rgba(15,34,64,0.18); }

        /* ─── Divider ─── */
        .gold-line  { width:3rem; height:3.5px; background:linear-gradient(90deg,#C6922A,#F59E0B); border-radius:999px; }

        /* ─── Section scroll offset for floating nav ─── */
        section[id], div[id="map"] { scroll-margin-top: 90px; }

        /* ─── Hero responsive ─── */
        .hero-section { min-height: 88vh; }
        @media (max-width: 767px) {
            .hero-section { min-height: auto; }
            .hero-body    { padding: 6rem 1rem 2.5rem !important; }
        }

        /* ─── Section gap tighter on mobile ─── */
        @media (max-width: 639px) {
            .section-gap { padding-top: 3.5rem; padding-bottom: 3.5rem; }
            .container-lg { padding: 0 1rem; }
        }

        /* ─── About grid on mobile ─── */
        @media (max-width: 639px) {
            #about .grid.grid-cols-2 { grid-template-columns: 1fr; }
        }

        /* ─── Map info pin on small screens ─── */
        @media (max-width: 479px) {
            #map .absolute.top-4.left-4 { position:static; margin:0; border-radius:0; border-bottom:1px solid #E2E8F0; max-width:100% !important; box-shadow:none !important; }
            #map .rounded-2xl.overflow-hidden.relative { height:auto !important; }
            #map iframe { height:260px; }
        }
    </style>
</head>
<body>

@include('partials.nav')

<main>@yield('content')</main>

@include('partials.footer')

<script>
    const btn  = document.getElementById('mob-btn');
    const menu = document.getElementById('mob-menu');
    const ico1 = document.getElementById('ico-open');
    const ico2 = document.getElementById('ico-close');
    if (btn && menu) {
        btn.addEventListener('click', () => {
            const hidden = menu.classList.toggle('hidden');
            ico1.classList.toggle('hidden', !hidden);
            ico2.classList.toggle('hidden',  hidden);
        });
        menu.querySelectorAll('a, button').forEach(el => {
            el.addEventListener('click', () => {
                menu.classList.add('hidden');
                ico1.classList.remove('hidden');
                ico2.classList.add('hidden');
            });
        });
    }
</script>
</body>
</html>
