{{-- Hero Section --}}
<section id="home" class="relative overflow-hidden hero-section" style="display:flex;flex-direction:column;">

    {{-- Background photo with gradient overlay --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover object-center"/>
        {{-- White gradient diagonal: solid left, fades to low opacity right --}}
        <div class="absolute inset-0" style="background:linear-gradient(115deg,
            rgba(255,255,255,1.00) 0%,
            rgba(255,255,255,0.98) 25%,
            rgba(255,255,255,0.92) 38%,
            rgba(255,255,255,0.78) 48%,
            rgba(255,255,255,0.45) 58%,
            rgba(255,255,255,0.15) 72%,
            rgba(255,255,255,0.03) 85%,
            transparent 100%
        );"></div>
    </div>

    {{-- Hero body --}}
    <div class="relative z-10 flex-1 flex items-center w-full hero-body" style="max-width:1200px;margin:0 auto;padding:7rem 1.5rem 3rem;">
        <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- ── LEFT: Text ── --}}
            <div>
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 mb-7"
                     style="background:rgba(27,58,107,0.06);border-color:rgba(27,58,107,0.15);">
                    <span class="w-2 h-2 rounded-full bg-green-500 flex-shrink-0"></span>
                    <span class="text-xs font-semibold uppercase" style="color:#1B3A6B;letter-spacing:0.12em;">
                        MGSO-GymSched — Official Portal
                    </span>
                </div>

                {{-- Headline --}}
                <h1 class="font-extrabold leading-tight mb-5" style="font-size:clamp(2.2rem,5vw,3.6rem);letter-spacing:-0.025em;">
                    <span style="color:#0f2240;">Plan, Request,<br>and Manage </span>
                    <span style="color:#C6922A;">Gymnasium<br>Events</span>
                    <span style="color:#0f2240;"> with Ease.</span>
                </h1>

                {{-- Sub-text --}}
                <p class="leading-relaxed mb-9" style="font-size:0.9375rem;max-width:460px;color:#4B5563;">
                    The official online platform for submitting event requests, checking schedules, and monitoring request status for Mena G. Valencia Gymnasium.
                </p>

                {{-- CTAs --}}
                <div class="flex flex-wrap gap-3 mb-10">
                    <a href="{{ route('organizer.login') }}"
                       class="inline-flex items-center gap-2 font-bold text-sm uppercase tracking-wider px-6 py-3 rounded-lg transition-all"
                       style="background:#C6922A;color:#fff;border:2px solid #C6922A;letter-spacing:0.07em;box-shadow:0 4px 14px rgba(198,146,42,0.35);"
                       onmouseover="this.style.background='#a97920';this.style.borderColor='#a97920'"
                       onmouseout="this.style.background='#C6922A';this.style.borderColor='#C6922A'">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Submit a Request
                    </a>
                    <a href="#schedule"
                       class="inline-flex items-center gap-2 font-bold text-sm uppercase tracking-wider px-6 py-3 rounded-lg transition-all"
                       style="background:#fff;color:#0f2240;border:2px solid rgba(15,34,64,0.25);letter-spacing:0.07em;box-shadow:0 2px 8px rgba(0,0,0,0.06);"
                       onmouseover="this.style.background='#f8fafc'"
                       onmouseout="this.style.background='#fff'">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                        </svg>
                        View Schedule
                    </a>
                </div>

                {{-- Trust indicators --}}
                <div class="flex flex-wrap gap-5">
                    @foreach([
                        ['Official MGSO Platform','M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
                        ['Real-Time Tracking','M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['Online Submissions','M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75'],
                    ] as $t)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color:#C6922A;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $t[1] }}"/>
                        </svg>
                        <span class="text-xs font-medium" style="color:#6B7280;">{{ $t[0] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ── RIGHT: Empty space — bg.jpg shows through naturally ── --}}
            <div class="hidden lg:block"></div>
        </div>
    </div>

    {{-- Stats strip --}}
    <div class="relative z-10 w-full" style="background:rgba(255,255,255,0.85);border-top:1px solid rgba(0,0,0,0.07);backdrop-filter:blur(8px);">
        <div class="container-lg">
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y md:divide-y-0 divide-gray-200">
                @php
                    $heroStats = [
                        [isset($stats['total_requests']) && $stats['total_requests'] > 0 ? $stats['total_requests'] : '—', 'Total Requests'],
                        [isset($stats['approved'])       && $stats['approved']       > 0 ? $stats['approved']       : '—', 'Approved Events'],
                        [isset($stats['pending'])        && $stats['pending']        > 0 ? $stats['pending']        : '—', 'Pending Review'],
                        [isset($stats['scheduled'])      && $stats['scheduled']      > 0 ? $stats['scheduled']      : '—', 'On the Schedule'],
                    ];
                @endphp
                @foreach($heroStats as $s)
                <div class="flex flex-col items-center justify-center py-5 px-4">
                    <span class="text-2xl font-extrabold" style="color:#C6922A;">{{ $s[0] }}</span>
                    <span class="uppercase font-semibold text-center mt-1" style="font-size:0.65rem;letter-spacing:0.1em;color:#6B7280;">{{ $s[1] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</section>

{{-- ═══════════════════ UNIFIED AUTH MODAL ═══════════════════ --}}
<div id="authModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.6);">
    <div class="bg-white rounded-2xl w-full overflow-hidden" style="max-width:440px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 64px rgba(0,0,0,0.25);">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between px-6 pt-5 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden" style="background:#0f2240;">
                    <img src="{{ asset('images/logo.png') }}" alt="MGSO Logo" class="w-full h-full object-contain" />
                </div>
                <div>
                    <p class="text-sm font-extrabold text-gray-900 leading-none">MGSO-GymSched</p>
                    <p class="text-xs text-gray-400 mt-0.5">Official Portal</p>
                </div>
            </div>
            <button onclick="closeAuthModal()"
                    class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 hover:bg-gray-200 transition-colors font-bold text-lg leading-none">&times;</button>
        </div>

        {{-- Tabs --}}
        <div class="px-6 pb-0">
            <div class="flex border-b border-gray-200">
                <button id="tab-login" onclick="switchAuthTab('login')"
                        class="flex-1 py-2.5 text-sm border-b-2 transition-colors"
                        style="font-weight:700;border-bottom-color:#0f2240;color:#0f2240;">
                    Sign In
                </button>
                <button id="tab-register" onclick="switchAuthTab('register')"
                        class="flex-1 py-2.5 text-sm border-b-2 transition-colors"
                        style="font-weight:600;border-bottom-color:transparent;color:#94A3B8;">
                    Create Account
                </button>
            </div>
        </div>

        {{-- ── LOGIN PANEL ── --}}
        <div id="panel-login">
            <form method="POST" action="{{ route('organizer.login.submit') }}" class="px-6 py-5">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address</label>
                    <div class="flex items-center gap-2 border border-gray-200 rounded-lg px-3 py-2.5 focus-within:border-gray-900 transition-all">
                        <svg class="w-4 h-4 text-gray-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        <input type="email" name="email" placeholder="your@email.com" required
                               class="flex-1 text-sm text-gray-700 outline-none bg-transparent placeholder-gray-300"/>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-semibold text-gray-600">Password</label>
                        <a href="#" class="text-xs font-semibold" style="color:#C6922A;">Forgot password?</a>
                    </div>
                    <div class="flex items-center gap-2 border border-gray-200 rounded-lg px-3 py-2.5 focus-within:border-gray-900 transition-all">
                        <svg class="w-4 h-4 text-gray-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        <input type="password" name="password" placeholder="••••••••" required
                               class="flex-1 text-sm text-gray-700 outline-none bg-transparent placeholder-gray-300"/>
                    </div>
                </div>
                <div class="flex items-center gap-2 mb-5">
                    <input type="checkbox" id="remember" name="remember" class="rounded" style="accent-color:#0f2240;"/>
                    <label for="remember" class="text-xs text-gray-500">Keep me signed in</label>
                </div>
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-3 rounded-lg font-bold text-sm text-white transition-all"
                        style="background:#0f2240;"
                        onmouseover="this.style.background='#0a1a30'"
                        onmouseout="this.style.background='#0f2240'">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                    Sign In
                </button>
                <p class="text-center text-xs text-gray-400 mt-4">
                    Don't have an account?
                    <button type="button" onclick="switchAuthTab('register')" class="font-semibold bg-transparent border-none cursor-pointer" style="color:#C6922A;">Create one here</button>
                </p>
            </form>
        </div>

        {{-- ── REGISTER PANEL ── --}}
        <div id="panel-register" class="hidden">
            <form method="POST" action="{{ route('organizer.register') }}" class="px-6 py-5">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">First Name <span class="text-red-400">*</span></label>
                        <input type="text" name="first_name" placeholder="Juan" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-gray-900 transition-all placeholder-gray-300"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Last Name <span class="text-red-400">*</span></label>
                        <input type="text" name="last_name" placeholder="dela Cruz" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-gray-900 transition-all placeholder-gray-300"/>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address <span class="text-red-400">*</span></label>
                    <div class="flex items-center gap-2 border border-gray-200 rounded-lg px-3 py-2.5 focus-within:border-gray-900 transition-all">
                        <svg class="w-4 h-4 text-gray-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        <input type="email" name="email" placeholder="your@email.com" required
                               class="flex-1 text-sm text-gray-700 outline-none bg-transparent placeholder-gray-300"/>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contact Number</label>
                    <input type="text" name="phone" placeholder="09XX-XXX-XXXX"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-gray-900 transition-all placeholder-gray-300"/>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Organization / Office <span class="text-red-400">*</span></label>
                    <input type="text" name="organization" placeholder="e.g. Barangay Council, DILG Office" required
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-gray-900 transition-all placeholder-gray-300"/>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password" placeholder="Min. 8 characters" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-gray-900 transition-all placeholder-gray-300"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Confirm <span class="text-red-400">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="Repeat password" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-gray-900 transition-all placeholder-gray-300"/>
                    </div>
                </div>
                <div class="flex items-start gap-2 mb-5">
                    <input type="checkbox" id="terms" name="terms" class="mt-0.5 rounded flex-shrink-0" style="accent-color:#0f2240;" required/>
                    <label for="terms" class="text-xs text-gray-500 leading-relaxed">
                        I agree to the <a href="#" class="font-semibold" style="color:#C6922A;">Terms and Conditions</a> and understand that requests are subject to MGSO review and approval.
                    </label>
                </div>
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-3 rounded-lg font-bold text-sm text-white transition-all"
                        style="background:#C6922A;"
                        onmouseover="this.style.background='#a97920'"
                        onmouseout="this.style.background='#C6922A'">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                    Create Account
                </button>
                <p class="text-center text-xs text-gray-400 mt-4">
                    Already have an account?
                    <button type="button" onclick="switchAuthTab('login')" class="font-semibold bg-transparent border-none cursor-pointer" style="color:#0f2240;">Sign in here</button>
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
    tl.style.borderBottomColor = isLogin ? '#0f2240' : 'transparent';
    tl.style.color             = isLogin ? '#0f2240' : '#94A3B8';
    tl.style.fontWeight        = isLogin ? '700'     : '600';
    tr.style.borderBottomColor = !isLogin ? '#C6922A'     : 'transparent';
    tr.style.color             = !isLogin ? '#C6922A'     : '#94A3B8';
    tr.style.fontWeight        = !isLogin ? '700'         : '600';
}
document.getElementById('authModal').addEventListener('click', function(e) {
    if (e.target === this) closeAuthModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAuthModal();
});
</script>
