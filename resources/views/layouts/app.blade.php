<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="MGSO-GymSched — Gymnasium Event Request and Scheduling Management System for Mena G. Valencia Gymnasium." />
    <title>@yield('title', 'MGSO-GymSched') — Mena G. Valencia Gymnasium</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet" />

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
        * { box-sizing: border-box; margin:0; padding:0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; background: #fff; color: #1a1a2e; -webkit-font-smoothing: antialiased; }

        /* ─── Typography ─── */
        .label-tag       { font-size: 0.72rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #C6922A; }
        .section-title   { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; color: #111827; line-height: 1.15; letter-spacing: -0.02em; }
        .section-desc    { font-size: 0.9375rem; color: #6B7280; line-height: 1.7; }

        /* ─── Layout ─── */
        .container-lg    { max-width: 1160px; margin: 0 auto; padding: 0 1.5rem; }
        .section-gap     { padding-top: 5.5rem; padding-bottom: 5.5rem; }

        /* ─── Buttons ─── */
        .btn-navy   { display:inline-flex; align-items:center; gap:0.45rem; background:#1B3A6B; color:#fff; font-size:0.875rem; font-weight:600; padding:0.6rem 1.4rem; border-radius:0.375rem; border:1.5px solid #1B3A6B; text-decoration:none; transition:background .15s; white-space:nowrap; }
        .btn-navy:hover   { background:#122a52; }
        .btn-gold   { display:inline-flex; align-items:center; gap:0.45rem; background:#C6922A; color:#fff; font-size:0.875rem; font-weight:600; padding:0.6rem 1.4rem; border-radius:0.375rem; border:1.5px solid #C6922A; text-decoration:none; transition:background .15s; white-space:nowrap; }
        .btn-gold:hover   { background:#a97920; }
        .btn-outline-navy { display:inline-flex; align-items:center; gap:0.45rem; background:transparent; color:#1B3A6B; font-size:0.875rem; font-weight:600; padding:0.6rem 1.4rem; border-radius:0.375rem; border:1.5px solid #1B3A6B; text-decoration:none; transition:background .15s,color .15s; white-space:nowrap; }
        .btn-outline-navy:hover { background:#1B3A6B; color:#fff; }

        /* ─── Nav ─── */
        .nav-link { font-size:0.875rem; font-weight:500; color:#374151; text-decoration:none; padding-bottom:2px; border-bottom:2px solid transparent; transition:color .12s,border-color .12s; }
        .nav-link:hover, .nav-link.active { color:#1B3A6B; border-bottom-color:#C6922A; }

        /* ─── Cards ─── */
        .prog-card  { background:#fff; border:1px solid #E5E7EB; border-radius:0.75rem; overflow:hidden; transition:box-shadow .2s,transform .2s; }
        .prog-card:hover { box-shadow:0 8px 32px rgba(27,58,107,0.10); transform:translateY(-2px); }
        .feat-card  { background:#F9FAFB; border:1px solid #E5E7EB; border-radius:0.625rem; padding:1.5rem; transition:border-color .15s,box-shadow .15s; }
        .feat-card:hover { border-color:#C6922A; box-shadow:0 4px 16px rgba(198,146,42,0.08); }

        /* ─── Badge/Tag ─── */
        .tag        { display:inline-flex; align-items:center; gap:0.35rem; font-size:0.7rem; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; padding:0.25rem 0.65rem; border-radius:0.25rem; }
        .tag-gold   { background:#FEF3C7; color:#92400E; }
        .tag-blue   { background:#DBEAFE; color:#1E40AF; }
        .tag-green  { background:#D1FAE5; color:#065F46; }
        .tag-gray   { background:#F3F4F6; color:#374151; }

        /* ─── Schedule table ─── */
        .sched-row  { display:grid; grid-template-columns:1fr 1.4fr 2fr auto; gap:0.75rem; align-items:center; padding:0.875rem 1.25rem; border-bottom:1px solid #F3F4F6; font-size:0.84rem; }
        .sched-row:last-child { border-bottom:none; }
        .sched-row:hover { background:#FAFAFA; }
        @media (max-width: 639px) {
            .sched-row { grid-template-columns:1fr 1fr; gap:0.5rem; padding:0.75rem 1rem; }
            .sched-row > div:nth-child(2) { text-align:right; }
            .sched-row > div:nth-child(3) { grid-column:1 / span 2; }
            .sched-row > div:nth-child(4) { grid-column:1 / span 2; }
        }

        /* ─── Step ─── */
        .step-num   { width:2.5rem; height:2.5rem; border-radius:9999px; background:#1B3A6B; color:#fff; font-size:0.9rem; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; }

        /* ─── Divider ─── */
        .gold-line  { width:3rem; height:3px; background:#C6922A; border-radius:2px; }

        /* ─── Img placeholder ─── */
        .img-ph     { background:#F3F4F6; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:0.5rem; color:#9CA3AF; font-size:0.75rem; }

        /* ─── Hero responsive ─── */
        .hero-section { min-height:92vh; }
        @media (max-width: 767px) {
            .hero-section { min-height:auto; }
            .hero-body    { padding:5.5rem 1.25rem 2.5rem !important; }
        }

        /* ─── CTA responsive border-radius ─── */
        .cta-section { border-radius: 2.5rem 2.5rem 0 0; }
        @media (max-width: 639px) {
            .cta-section { border-radius: 1.25rem 1.25rem 0 0; }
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
            #map .absolute.top-4.left-4 { position:static; margin:0 0 0.75rem 0; border-radius:0.5rem; max-width:100% !important; }
            #map .rounded-xl.overflow-hidden.relative { height:300px; }
        }
    </style>
</head>
<body>

@include('partials.nav')

<main>@yield('content')</main>

@include('partials.footer')

<script>
    // Mobile menu toggle
    const btn  = document.getElementById('mob-btn');
    const menu = document.getElementById('mob-menu');
    const ico1 = document.getElementById('ico-open');
    const ico2 = document.getElementById('ico-close');
    if (btn) {
        btn.addEventListener('click', () => {
            const hidden = menu.classList.toggle('hidden');
            ico1.classList.toggle('hidden', !hidden);
            ico2.classList.toggle('hidden',  hidden);
        });
    }
</script>
</body>
</html>
