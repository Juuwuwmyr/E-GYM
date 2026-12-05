{{-- Hero Section --}}
<section id="home" class="relative overflow-hidden hero-section flex flex-col">

    {{-- Background photo with responsive contrast overlay --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg.jpg') }}" alt="Mena G. Valencia Gymnasium" class="absolute inset-0 w-full h-full object-cover object-center"/>
        <div class="absolute inset-0 md:hidden hero-scrim-mob" style="background:linear-gradient(180deg, rgba(248,250,252,0.95) 0%, rgba(248,250,252,0.90) 65%, rgba(248,250,252,0.96) 100%);"></div>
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
                    with Ease.
                </h1>

                <p class="leading-relaxed mb-8 text-slate-600" style="font-size:1rem;max-width:540px;">
                    The official online scheduling platform for <strong>{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</strong>. Check live availability, avoid conflicts, and monitor approvals in real time.
                </p>

                <div class="flex flex-wrap gap-3 mb-9">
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
                </div>

                <div class="flex flex-wrap gap-x-6 gap-y-2.5">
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
            <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-slate-200/70">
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
<div id="authModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(15,23,42,0.58);backdrop-filter:blur(4px);">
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
                        style="font-weight:700;background:#fff;color:#0f2240;box-shadow:0 2px 6px rgba(15,34,64,0.08);">
                    Sign In
                </button>
                <button type="button" id="tab-register" onclick="switchAuthTab('register')"
                        class="flex-1 py-2 text-xs rounded-lg transition-all"
                        style="font-weight:600;background:transparent;color:#64748B;">
                    Create Account
                </button>
            </div>
        </div>

        {{-- ── LOGIN PANEL ── --}}
        <div id="panel-login">
            <form method="POST" action="{{ route('organizer.login.submit') }}" class="px-6 py-5 auth-loading-form">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address</label>
                    <input type="email" name="email" placeholder="your@email.com" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                </div>
                <div class="flex items-center gap-2 mb-5">
                    <input type="checkbox" id="remember" name="remember" class="rounded" style="accent-color:#0f2240;"/>
                    <label for="remember" class="text-xs text-slate-500">Keep me signed in</label>
                </div>
                <button type="submit" class="btn-navy w-full py-3 text-sm auth-submit-btn" data-loading-text="Signing in…">
                    <span class="auth-btn-label">Sign In to Portal</span>
                    <span class="auth-btn-spin hidden items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Signing in…</span>
                    </span>
                </button>
                <p class="text-center text-xs text-slate-400 mt-4">
                    MGSO Staff or Admin?
                    <a href="{{ route('admin.login') }}" class="font-semibold text-amber-600 hover:text-amber-700">Admin Login &rarr;</a>
                </p>
            </form>
        </div>

        {{-- ── REGISTER PANEL ── --}}
        <div id="panel-register" class="hidden">
            <form method="POST" action="{{ route('organizer.register') }}" class="px-6 py-5 auth-loading-form">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">First Name <span class="text-red-400">*</span></label>
                        <input type="text" name="first_name" placeholder="Juan" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Last Name <span class="text-red-400">*</span></label>
                        <input type="text" name="last_name" placeholder="dela Cruz" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address <span class="text-red-400">*</span></label>
                    <input type="email" name="email" placeholder="your@email.com" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Contact Number</label>
                    <input type="text" name="phone" placeholder="09XX-XXX-XXXX"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Organization / Office <span class="text-red-400">*</span></label>
                    <input type="text" name="organization" placeholder="e.g. Barangay Council, DILG Office" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password" placeholder="Min. 8 chars" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirm <span class="text-red-400">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="Repeat password" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 outline-none focus:bg-white focus:border-slate-900 transition-all placeholder-slate-400"/>
                    </div>
                </div>
                <div class="flex items-start gap-2 mb-5">
                    <input type="checkbox" id="terms" name="terms" class="mt-0.5 rounded flex-shrink-0" style="accent-color:#0f2240;" required/>
                    <label for="terms" class="text-xs text-slate-500 leading-relaxed">
                        I understand that event requests are subject to MGSO schedule verification and approval.
                    </label>
                </div>
                <button type="submit" class="btn-gold w-full py-3 text-sm auth-submit-btn" data-loading-text="Creating account…">
                    <span class="auth-btn-label">Create Organizer Account</span>
                    <span class="auth-btn-spin hidden items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Creating account…</span>
                    </span>
                </button>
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
document.querySelectorAll('.auth-loading-form').forEach(function(form) {
    form.addEventListener('submit', function() {
        var btn = form.querySelector('.auth-submit-btn');
        if (!btn) return;
        var lbl = btn.querySelector('.auth-btn-label');
        var spn = btn.querySelector('.auth-btn-spin');
        btn.disabled = true;
        btn.style.opacity = '0.85';
        btn.style.cursor = 'wait';
        if (lbl) lbl.classList.add('hidden');
        if (spn) { spn.classList.remove('hidden'); spn.classList.add('inline-flex'); }
    });
});
window.addEventListener('pageshow', function() {
    document.querySelectorAll('.auth-submit-btn').forEach(function(btn) {
        btn.disabled = false;
        btn.style.opacity = '';
        btn.style.cursor = '';
        var lbl = btn.querySelector('.auth-btn-label');
        var spn = btn.querySelector('.auth-btn-spin');
        if (lbl) lbl.classList.remove('hidden');
        if (spn) { spn.classList.add('hidden'); spn.classList.remove('inline-flex'); }
    });
});
</script>
