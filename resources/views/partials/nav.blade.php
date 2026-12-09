{{-- Navigation — modern floating glass pill --}}
<div class="fixed top-0 left-0 right-0 z-50 flex justify-center px-3 sm:px-4 pt-3 sm:pt-4">
    <header class="w-full pub-nav-header" style="max-width:1180px;border-radius:1rem;background:rgba(255,255,255,0.88);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);box-shadow:0 8px 30px rgba(15,34,64,0.10);border:1px solid rgba(15,34,64,0.08);">
        <div class="flex items-center justify-between h-15 py-2.5 px-3.5 sm:px-5 gap-3 sm:gap-5">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 no-underline flex-shrink-0">
                <div class="w-9 h-9 rounded-xl bg-slate-900/5 border border-amber-500/40 p-0.5 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('images/logo.png') }}" alt="MGSO-GymSched Logo" class="w-full h-full object-contain rounded-lg" />
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-extrabold text-slate-900 tracking-tight leading-none">MGSO-GymSched</div>
                    <div class="text-[0.6rem] text-slate-400 mt-0.5 uppercase tracking-widest font-semibold">Mena G. Valencia Gym</div>
                </div>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-1" aria-label="Primary">
                <a href="{{ url('/#home') }}"         class="nav-link">Home</a>
                <a href="{{ url('/#schedule') }}"     class="nav-link">Schedule</a>
                <a href="{{ url('/#how-it-works') }}" class="nav-link">How It Works</a>
                <a href="{{ url('/#features') }}"     class="nav-link">Features</a>
                <a href="{{ url('/#about') }}"        class="nav-link">About</a>
            </nav>

            {{-- Actions --}}
            <div class="hidden md:flex items-center gap-2 flex-shrink-0">
                <button type="button" data-pwa-install-trigger data-pwa-display="inline-flex" style="display:none;" class="btn-outline-navy text-xs py-2 px-3 border-amber-400/70 text-amber-700 hover:bg-amber-50" title="Install MGSO-GymSched App">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Install App
                </button>
                <button type="button" onclick="toggleSiteTheme()" class="theme-toggle-btn p-2 rounded-xl border border-slate-200/80 text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer" title="Toggle Light / Dark Mode" aria-label="Toggle Light / Dark Mode">
                    <svg class="w-4 h-4 theme-ico-moon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                    <svg class="w-4 h-4 theme-ico-sun hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </button>
                <button type="button" onclick="openAuthModal('register')" class="btn-outline-navy text-xs py-2 px-3.5">
                    Register
                </button>
                <button type="button" onclick="openAuthModal('login')" class="btn-navy text-xs py-2 px-4">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                    </svg>
                    Sign In
                </button>
            </div>

            {{-- Mobile Hamburger (theme toggle lives inside the drawer) --}}
            <div class="md:hidden flex items-center gap-1.5">
                <button type="button" onclick="toggleSiteTheme()" class="mob-theme-quick theme-toggle-btn p-2 rounded-xl border border-slate-200/80 text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer" title="Toggle Light / Dark Mode" aria-label="Toggle Light / Dark Mode">
                    <svg class="w-4 h-4 theme-ico-moon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                    <svg class="w-4 h-4 theme-ico-sun hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </button>
                <button id="mob-btn" type="button" class="p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" aria-label="Menu">
                    <svg id="ico-open"  class="w-5 h-5"        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                    <svg id="ico-close" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile drawer --}}
        <div id="mob-menu" class="hidden md:hidden border-t border-slate-100">
            <div class="px-4 py-3 flex flex-col gap-1">
                <a href="{{ url('/#home') }}"         class="block px-3 py-2.5 text-sm font-semibold text-slate-800 rounded-xl hover:bg-slate-50">Home</a>
                <a href="{{ url('/#schedule') }}"     class="block px-3 py-2.5 text-sm font-medium text-slate-600 rounded-xl hover:bg-slate-50 hover:text-slate-900">Schedule</a>
                <a href="{{ url('/#how-it-works') }}" class="block px-3 py-2.5 text-sm font-medium text-slate-600 rounded-xl hover:bg-slate-50 hover:text-slate-900">How It Works</a>
                <a href="{{ url('/#features') }}"     class="block px-3 py-2.5 text-sm font-medium text-slate-600 rounded-xl hover:bg-slate-50 hover:text-slate-900">Features</a>
                <a href="{{ url('/#about') }}"        class="block px-3 py-2.5 text-sm font-medium text-slate-600 rounded-xl hover:bg-slate-50 hover:text-slate-900">About</a>
                <button type="button" onclick="toggleSiteTheme()" class="w-full flex items-center justify-between px-3 py-2.5 text-sm font-medium text-slate-600 rounded-xl hover:bg-slate-50 hover:text-slate-900">
                    <span>Light / Dark Mode</span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 theme-ico-moon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                        <svg class="w-4 h-4 theme-ico-sun hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                    </span>
                </button>
                <div class="mt-2 pt-2.5 border-t border-slate-100 flex flex-col gap-2">
                    <div class="flex gap-2">
                        <button type="button" onclick="openAuthModal('register')" class="btn-outline-navy flex-1 text-xs py-2.5">Register</button>
                        <button type="button" onclick="openAuthModal('login')"    class="btn-navy flex-1 text-xs py-2.5">Sign In</button>
                    </div>
                    <button type="button" data-pwa-install-trigger data-pwa-display="flex" style="display:none;" class="btn-gold w-full text-xs py-2.5 items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                        Install App on Phone
                    </button>
                </div>
            </div>
        </div>
    </header>
</div>
