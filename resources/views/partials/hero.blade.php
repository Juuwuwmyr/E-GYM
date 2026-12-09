{{-- Hero Section --}}
<style>
    .or-divider { display:flex; align-items:center; gap:.75rem; margin:1.15rem 0 .85rem; }
    .or-divider:before, .or-divider:after { content:""; flex:1; height:1px; background:#E2E8F0; }
    .or-divider span { font-size:.66rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:#94A3B8; white-space:nowrap; }
    .btn-google { width:100%; display:flex; align-items:center; justify-content:center; gap:.6rem; background:#fff; border:1.5px solid #E2E8F0; border-radius:.75rem; padding:.72rem; font-size:.85rem; font-weight:600; color:#374151; text-decoration:none; transition:background .15s,border-color .15s; }
    .btn-google:hover { background:#F8FAFC; border-color:#CBD5E1; }
    html[data-theme="dark"] .or-divider:before, html[data-theme="dark"] .or-divider:after { background:#353535; }
    html[data-theme="dark"] .or-divider span { color:#9E9E9E; }
    html[data-theme="dark"] .btn-google { background:#161616; border-color:#353535; color:#ECECEC; }
    html[data-theme="dark"] .btn-google:hover { background:#222; border-color:#444; }
    /* Mobile-only cleanup — desktop layout untouched */
    .mob-trust { display: none; }
    @media (max-width: 767px) {
        .hero-body { padding: 5.25rem 1.15rem 2.25rem !important; text-align: center !important; }
        .hero-body > div { margin: 0 auto; }
        .hero-badge { margin: 0 auto 1rem !important; padding: 0.3rem 0.7rem !important; }
        .hero-badge-text { font-size: 0.58rem !important; letter-spacing: 0.08em !important; }
        .hero-h1 { font-size: 1.7rem !important; line-height: 1.26 !important; letter-spacing: -0.02em !important; margin-bottom: 0.9rem !important; }
        .hero-h1 span { white-space: normal !important; }
        .hero-body p { font-size: 1rem !important; line-height: 1.62 !important; margin-bottom: 1.4rem !important; max-width: 100% !important; }
        .hero-ctas { display: grid !important; grid-template-columns: 1fr; gap: 0.6rem !important; margin-bottom: 1rem !important; }
        .hero-ctas > .btn-gold, .hero-ctas > .btn-outline-navy { width: 100% !important; min-height: 48px !important; padding: 0.82rem 1rem !important; font-size: 0.95rem !important; }
        .hero-ctas [data-pwa-install-trigger] { display: none !important; }
        .hero-features { display: grid !important; grid-template-columns: 1fr; gap: 0.55rem !important; justify-items: center !important; text-align: left !important; }
        .hero-features span { font-size: 0.85rem !important; }
        .hero-stats-bar .container-lg { padding: 0 !important; }
        .hero-stats-grid > div { border: 0 !important; padding: 0.95rem 0.5rem !important; }
        .hero-stats-grid > div:nth-child(odd) { border-right: 1px solid rgba(15,34,64,0.07) !important; }
        .hero-stats-grid > div:nth-child(n+3) { border-top: 1px solid rgba(15,34,64,0.07) !important; }
        .hero-stat-num { font-size: 1.45rem !important; }
        .hero-stats-grid span.uppercase { font-size: 0.58rem !important; letter-spacing: 0.08em !important; }

        /* Social proof under the hero CTA */
        .mob-trust { display: flex; flex-direction: column; align-items: center; gap: .4rem; margin: 0 0 1.5rem; }
        .mob-trust-stars { color: #D4A038; font-size: 1rem; letter-spacing: .18em; line-height: 1; }
        .mob-trust p { font-size: 1rem !important; font-weight: 600; color: #475569; margin: 0 !important; line-height: 1.45 !important; }
        .mob-trust-badge { font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #B47B16; background: rgba(198,146,42,.12); border: 1px solid rgba(198,146,42,.28); padding: .22rem .65rem; border-radius: 999px; }
        html[data-theme="dark"] .mob-trust p { color: #C9C9C9; }
        html[data-theme="dark"] .mob-trust-badge { color: #FBBF24; background: rgba(245,158,11,.14); border-color: rgba(245,158,11,.28); }
    }
</style>
<section id="home" class="relative overflow-hidden hero-section flex flex-col">

    {{-- Background photo with responsive contrast overlay --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg.jpg') }}" alt="Mena G. Valencia Gymnasium" class="absolute inset-0 w-full h-full object-cover object-center"/>
        <div class="absolute inset-0 md:hidden hero-scrim-mob" style="background:linear-gradient(180deg, rgba(248,250,252,0.97) 0%, rgba(248,250,252,0.92) 60%, rgba(248,250,252,0.97) 100%);"></div>
        <div class="hidden md:block absolute inset-0 hero-scrim-desk" style="background:linear-gradient(110deg,
            rgba(248,250,252,0.99) 0%,
            rgba(248,250,252,0.96) 36%,
            rgba(248,250,252,0.82) 56%,
            rgba(15,34,64,0.38) 100%
        );"></div>
    </div>

    {{-- Hero body --}}
    <div class="relative z-10 flex-1 flex items-center w-full hero-body" style="max-width:1180px;margin:0 auto;padding:7.5rem 1.5rem 4rem;">
        <div class="w-full max-w-2xl">

            {{-- ── Copy & CTAs ── --}}
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 mb-6 hero-badge"
                     style="background:rgba(15,34,64,0.05);border-color:rgba(15,34,64,0.12);">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                    <span class="text-[0.68rem] font-bold uppercase tracking-widest hero-badge-text" style="color:#0f2240;">
                        MGSO-GymSched &middot; Official Booking Portal
                    </span>
                </div>

                <h1 class="font-extrabold leading-[1.08] mb-5 hero-h1" style="font-size:clamp(2.1rem,4.8vw,3.6rem);letter-spacing:-0.03em;color:#0f2240;">
                    Plan, Book, and Track
                    <span style="background:linear-gradient(135deg,#C6922A 0%,#eab308 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                        Gymnasium Events
                    </span>
                    <span>with Ease.</span>
                </h1>

                <p class="leading-relaxed mb-8 text-slate-600" style="font-size:1rem;max-width:540px;">
                    The official online scheduling platform for <strong>{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</strong>. Check live availability, avoid conflicts, and monitor approvals in real time.
                </p>

                <div class="hero-ctas flex flex-wrap gap-3 mb-9">
                    <button type="button" onclick="openAuthModal('login')" class="btn-gold px-6 py-3 text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Submit a Request
                    </button>
                    <a href="#schedule" class="btn-outline-navy px-6 py-3 text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                        </svg>
                        Check Schedule
                    </a>
                    <button type="button" data-pwa-install-trigger data-pwa-display="inline-flex" style="display:none;" class="btn-navy px-5 py-3 text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                        Install App
                    </button>
                </div>

                {{-- Mobile-only social proof --}}
                <div class="mob-trust" aria-label="Trust signals">
                    <div class="mob-trust-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p>Trusted by barangay councils, agencies &amp; local groups</p>
                    <span class="mob-trust-badge">Official MGSO Booking Portal</span>
                </div>

                <div class="hero-features flex flex-wrap gap-x-6 gap-y-2.5">
                    @foreach([
                        ['Official MGSO Platform','M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
                        ['Conflict Detection','M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z'],
                        ['Printable Event Pass','M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ] as $t)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $t[1] }}"/>
                        </svg>
                        <span class="text-xs font-semibold text-slate-600">{{ $t[0] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    {{-- Stats strip --}}
    <div class="relative z-10 w-full hero-stats-bar" style="background:rgba(255,255,255,0.88);border-top:1px solid rgba(15,34,64,0.08);backdrop-filter:blur(10px);">
        <div class="container-lg">
            <div class="hero-stats-grid grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-slate-200/70">
                @php
                    $heroStats = [
                        [isset($stats['total_requests']) && $stats['total_requests'] > 0 ? $stats['total_requests'] : '0', 'Total Requests'],
                        [isset($stats['approved'])       && $stats['approved']       > 0 ? $stats['approved']       : '0', 'Approved Events'],
                        [isset($stats['pending'])        && $stats['pending']        > 0 ? $stats['pending']        : '0', 'Pending Review'],
                        [isset($stats['scheduled'])      && $stats['scheduled']      > 0 ? $stats['scheduled']      : '0', 'On the Schedule'],
                    ];
                @endphp
                @foreach($heroStats as $s)
                <div class="flex flex-col items-center justify-center py-5 px-4">
                    <span class="text-2xl font-extrabold hero-stat-num" style="color:#0f2240;">{{ $s[0] }}</span>
                    <span class="uppercase font-bold text-center mt-1 text-[0.65rem] tracking-widest text-slate-400">{{ $s[1] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</section>

{{-- ═══════════════════ UNIFIED AUTH MODAL ═══════════════════ --}}
@php
    $authErrorFields = ['email', 'password', 'password_confirmation', 'first_name', 'last_name', 'organization', 'phone', 'position', 'terms'];
    $modalHasError = in_array(old('_auth_form'), ['login', 'register'], true)
        || in_array(session('auth_tab'), ['login', 'register'], true)
        || $errors->hasAny($authErrorFields);
    $activeModalTab = (session('auth_tab') === 'register' || old('_auth_form') === 'register' || $errors->hasAny(['first_name', 'last_name', 'organization', 'password_confirmation', 'phone', 'position', 'terms'])) ? 'register' : 'login';
@endphp
<div id="authModal" class="{{ $modalHasError ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(15,23,42,0.58);backdrop-filter:blur(4px);">
    <div class="bg-white rounded-3xl w-full overflow-hidden border border-slate-200/70" style="max-width:440px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 64px rgba(15,23,42,0.28);">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between px-6 pt-5 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden p-0.5" style="background:#0f2240;">
                    <img src="{{ asset('images/logo.png') }}" alt="MGSO Logo" class="w-full h-full object-contain rounded-lg" />
                </div>
                <div>
                    <p class="text-sm font-extrabold text-slate-900 leading-none">MGSO-GymSched</p>
                    <p class="text-[0.68rem] text-slate-400 mt-0.5 font-medium">Organizer Account</p>
                </div>
            </div>
            <button type="button" onclick="closeAuthModal()"
                    class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-colors font-bold text-lg leading-none">&times;</button>
        </div>

        {{-- Segmented Tabs --}}
        <div class="px-6 pb-1">
            <div class="flex bg-slate-100 rounded-xl p-1 gap-1">
                <button type="button" id="tab-login" onclick="switchAuthTab('login')"
                        class="flex-1 py-2 text-xs rounded-lg transition-all"
                        style="font-weight:{{ $activeModalTab === 'login' ? '700' : '600' }};background:{{ $activeModalTab === 'login' ? '#fff' : 'transparent' }};color:{{ $activeModalTab === 'login' ? '#0f2240' : '#64748B' }};box-shadow:{{ $activeModalTab === 'login' ? '0 2px 6px rgba(15,34,64,0.08)' : 'none' }};">
                    Sign In
                </button>
                <button type="button" id="tab-register" onclick="switchAuthTab('register')"
                        class="flex-1 py-2 text-xs rounded-lg transition-all"
                        style="font-weight:{{ $activeModalTab === 'register' ? '700' : '600' }};background:{{ $activeModalTab === 'register' ? '#fff' : 'transparent' }};color:{{ $activeModalTab === 'register' ? '#0f2240' : '#64748B' }};box-shadow:{{ $activeModalTab === 'register' ? '0 2px 6px rgba(15,34,64,0.08)' : 'none' }};">
                    Create Account
                </button>
            </div>
        </div>

        {{-- Server Error Summary inside Modal --}}
        @if(session('error'))
        <div class="mx-6 mt-3 bg-red-50 border border-red-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-red-700">
            {{ session('error') }}
        </div>
        @endif
        @if($errors->any())
        <div class="mx-6 mt-3 bg-red-50 border border-red-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-red-700">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- ── LOGIN PANEL ── --}}
        <div id="panel-login" class="{{ $activeModalTab === 'register' ? 'hidden' : '' }}">
            <form method="POST" action="{{ route('organizer.login.submit') }}" class="px-6 py-5 auth-loading-form" data-auth-validate="login" novalidate>
                @csrf
                <input type="hidden" name="_auth_form" value="login"/>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address</label>
                    <input type="email" name="email" placeholder="your@email.com" required autocomplete="email"
                           value="{{ $activeModalTab === 'login' ? old('email') : '' }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'login' && $errors->has('email') ? 'auth-input-invalid' : '' }}"/>
                    <p class="auth-field-error {{ $activeModalTab === 'login' && $errors->has('email') ? 'is-visible' : '' }}" data-error-for="email">@if($activeModalTab === 'login' && $errors->has('email')){{ $errors->first('email') }}@endif</p>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password</label>
                    <div class="auth-pwd-wrap">
                        <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'login' && $errors->has('password') ? 'auth-input-invalid' : '' }}"/>
                        <button type="button" class="auth-eye-btn" data-auth-toggle-pwd title="Show/hide password" aria-label="Show or hide password">
                            <svg data-eye-open width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg data-eye-close class="hidden" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                    <p class="auth-field-error {{ $activeModalTab === 'login' && $errors->has('password') ? 'is-visible' : '' }}" data-error-for="password">@if($activeModalTab === 'login' && $errors->has('password')){{ $errors->first('password') }}@endif</p>
                </div>
                <div class="flex items-center gap-2 mb-5">
                    <input type="checkbox" id="remember" name="remember" class="rounded" style="accent-color:#0f2240;" {{ $activeModalTab === 'login' && old('remember') ? 'checked' : '' }}/>
                    <label for="remember" class="text-xs text-slate-500">Keep me signed in</label>
                </div>
                <button type="submit" data-auth-submit class="btn-navy w-full py-3 text-sm auth-submit-btn" data-loading-text="Signing in…">
                    <span data-auth-btn-label>Sign In to Portal</span>
                    <span data-auth-btn-spin class="hidden items-center justify-center gap-2" style="display:none;">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Signing in…</span>
                    </span>
                </button>
                @include('partials.google-auth')
                <p class="text-center text-xs text-slate-400 mt-4">
                    MGSO Staff or Admin?
                    <a href="{{ route('admin.login') }}" class="font-semibold text-amber-600 hover:text-amber-700">Admin Login &rarr;</a>
                </p>
            </form>
        </div>

        {{-- ── REGISTER PANEL ── --}}
        <div id="panel-register" class="{{ $activeModalTab === 'register' ? '' : 'hidden' }}">
            <form method="POST" action="{{ route('organizer.register') }}" class="px-6 py-5 auth-loading-form" data-auth-validate="register" novalidate>
                @csrf
                <input type="hidden" name="_auth_form" value="register"/>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">First Name <span class="text-red-400">*</span></label>
                        <input type="text" name="first_name" placeholder="Juan" required autocomplete="given-name"
                               value="{{ $activeModalTab === 'register' ? old('first_name') : '' }}"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'register' && $errors->has('first_name') ? 'auth-input-invalid' : '' }}"/>
                        <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('first_name') ? 'is-visible' : '' }}" data-error-for="first_name">@if($activeModalTab === 'register' && $errors->has('first_name')){{ $errors->first('first_name') }}@endif</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Last Name <span class="text-red-400">*</span></label>
                        <input type="text" name="last_name" placeholder="dela Cruz" required autocomplete="family-name"
                               value="{{ $activeModalTab === 'register' ? old('last_name') : '' }}"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'register' && $errors->has('last_name') ? 'auth-input-invalid' : '' }}"/>
                        <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('last_name') ? 'is-visible' : '' }}" data-error-for="last_name">@if($activeModalTab === 'register' && $errors->has('last_name')){{ $errors->first('last_name') }}@endif</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address <span class="text-red-400">*</span></label>
                    <input type="email" name="email" placeholder="your@email.com" required autocomplete="email"
                           value="{{ $activeModalTab === 'register' ? old('email') : '' }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'register' && $errors->has('email') ? 'auth-input-invalid' : '' }}"/>
                    <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('email') ? 'is-visible' : '' }}" data-error-for="email">@if($activeModalTab === 'register' && $errors->has('email')){{ $errors->first('email') }}@endif</p>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Contact Number</label>
                    <input type="text" name="phone" placeholder="09XX-XXX-XXXX" autocomplete="tel"
                           value="{{ $activeModalTab === 'register' ? old('phone') : '' }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'register' && $errors->has('phone') ? 'auth-input-invalid' : '' }}"/>
                    <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('phone') ? 'is-visible' : '' }}" data-error-for="phone">@if($activeModalTab === 'register' && $errors->has('phone')){{ $errors->first('phone') }}@endif</p>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Organization / Office <span class="text-red-400">*</span></label>
                    <input type="text" name="organization" placeholder="e.g. Barangay Council, DILG Office" required autocomplete="organization"
                           value="{{ $activeModalTab === 'register' ? old('organization') : '' }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'register' && $errors->has('organization') ? 'auth-input-invalid' : '' }}"/>
                    <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('organization') ? 'is-visible' : '' }}" data-error-for="organization">@if($activeModalTab === 'register' && $errors->has('organization')){{ $errors->first('organization') }}@endif</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password <span class="text-red-400">*</span></label>
                        <div class="auth-pwd-wrap">
                            <input type="password" name="password" placeholder="Min. 8 chars" required autocomplete="new-password"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'register' && $errors->has('password') ? 'auth-input-invalid' : '' }}"/>
                            <button type="button" class="auth-eye-btn" data-auth-toggle-pwd title="Show/hide password" aria-label="Show or hide password">
                                <svg data-eye-open width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg data-eye-close class="hidden" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('password') ? 'is-visible' : '' }}" data-error-for="password">@if($activeModalTab === 'register' && $errors->has('password')){{ $errors->first('password') }}@endif</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirm <span class="text-red-400">*</span></label>
                        <div class="auth-pwd-wrap">
                            <input type="password" name="password_confirmation" placeholder="Repeat password" required autocomplete="new-password"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400 {{ $activeModalTab === 'register' && $errors->has('password_confirmation') ? 'auth-input-invalid' : '' }}"/>
                            <button type="button" class="auth-eye-btn" data-auth-toggle-pwd title="Show/hide password" aria-label="Show or hide password">
                                <svg data-eye-open width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg data-eye-close class="hidden" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        <p class="auth-match-hint" data-pwd-match></p>
                        <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('password_confirmation') ? 'is-visible' : '' }}" data-error-for="password_confirmation">@if($activeModalTab === 'register' && $errors->has('password_confirmation')){{ $errors->first('password_confirmation') }}@endif</p>
                    </div>
                </div>
                <div class="auth-pwd-rules mb-3" data-pwd-rules>
                    <span class="auth-rule-chip" data-rule="len">8+ chars</span>
                    <span class="auth-rule-chip" data-rule="upper">Uppercase</span>
                    <span class="auth-rule-chip" data-rule="lower">Lowercase</span>
                    <span class="auth-rule-chip" data-rule="num">Number</span>
                </div>
                <div class="mb-5">
                    <div class="flex items-start gap-2">
                        <input type="checkbox" id="terms" name="terms" value="1" class="mt-0.5 rounded flex-shrink-0" style="accent-color:#0f2240;" {{ $activeModalTab === 'register' && old('terms') ? 'checked' : '' }} required/>
                        <label for="terms" class="text-xs text-slate-500 leading-relaxed">
                            I understand that event requests are subject to MGSO schedule verification and approval.
                        </label>
                    </div>
                    <p class="auth-field-error {{ $activeModalTab === 'register' && $errors->has('terms') ? 'is-visible' : '' }}" data-error-for="terms">@if($activeModalTab === 'register' && $errors->has('terms')){{ $errors->first('terms') }}@endif</p>
                </div>
                <button type="submit" data-auth-submit class="btn-gold w-full py-3 text-sm auth-submit-btn" data-loading-text="Creating account…">
                    <span data-auth-btn-label>Create Organizer Account</span>
                    <span data-auth-btn-spin class="hidden items-center justify-center gap-2" style="display:none;">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Creating account…</span>
                    </span>
                </button>
                @include('partials.google-auth')
                <p class="text-center text-xs text-slate-400 mt-4">
                    Already have an account?
                    <button type="button" onclick="switchAuthTab('login')" class="font-semibold bg-transparent border-none cursor-pointer text-slate-900">Sign in here</button>
                </p>
            </form>
        </div>

    </div>
</div>

<script>
function openAuthModal(tab) {
    document.getElementById('authModal').classList.remove('hidden');
    switchAuthTab(tab || 'login');
}
function closeAuthModal() {
    document.getElementById('authModal').classList.add('hidden');
}
function switchAuthTab(tab) {
    var isLogin = tab === 'login';
    document.getElementById('panel-login').classList.toggle('hidden', !isLogin);
    document.getElementById('panel-register').classList.toggle('hidden', isLogin);
    var tl = document.getElementById('tab-login');
    var tr = document.getElementById('tab-register');
    tl.style.background = isLogin ? '#fff' : 'transparent';
    tl.style.color      = isLogin ? '#0f2240' : '#64748B';
    tl.style.fontWeight = isLogin ? '700' : '600';
    tl.style.boxShadow  = isLogin ? '0 2px 6px rgba(15,34,64,0.08)' : 'none';
    tr.style.background = !isLogin ? '#fff' : 'transparent';
    tr.style.color      = !isLogin ? '#0f2240' : '#64748B';
    tr.style.fontWeight = !isLogin ? '700' : '600';
    tr.style.boxShadow  = !isLogin ? '0 2px 6px rgba(15,34,64,0.08)' : 'none';
}
document.getElementById('authModal').addEventListener('click', function(e) {
    if (e.target === this) closeAuthModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAuthModal();
});
// Never show a stale modal when the page is restored from back/forward cache
window.addEventListener('pageshow', function(e) {
    if (e.persisted) closeAuthModal();
});
</script>
@include('partials.auth-client-validation')
