{{-- Navigation — floating pill --}}
<div class="fixed top-0 left-0 right-0 z-50 flex justify-center px-4 pt-4">
    <header class="w-full bg-white/90" style="max-width:1100px;border-radius:1rem;box-shadow:0 8px 32px rgba(0,0,0,0.12);backdrop-filter:blur(12px);border:1.5px solid rgba(0,0,0,0.12);">
        <div class="flex items-center justify-between h-16 px-5 gap-6">
            <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="MGSO-GymSched Logo" class="w-10 h-10 object-contain rounded-full" />
                <div class="leading-tight">
                    <div class="text-sm font-extrabold text-gray-900 tracking-tight leading-none">MGSO-GymSched</div>
                    <div class="text-[0.62rem] text-gray-400 mt-0.5 uppercase tracking-widest font-medium">Official System</div>
                </div>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-7" aria-label="Primary">
                <a href="{{ url('/') }}"              class="nav-link active">Home</a>
                <a href="{{ url('/#schedule') }}"     class="nav-link">Schedule</a>
                <a href="{{ url('/#how-it-works') }}" class="nav-link">How It Works</a>
                <a href="{{ url('/#about') }}"        class="nav-link">About</a>
            </nav>

            {{-- Login --}}
            <div class="hidden md:flex gap-2 flex-shrink-0">
                <button onclick="openAuthModal('login')" class="btn-navy text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                    </svg>
                    Login
                </button>
            </div>

            {{-- Hamburger --}}
            <button id="mob-btn" class="md:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100 transition-colors" aria-label="Menu">
                <svg id="ico-open"  class="w-5 h-5"        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                <svg id="ico-close" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Mobile drawer --}}
        <div id="mob-menu" class="hidden md:hidden border-t border-gray-100">
            <div class="px-5 py-3 flex flex-col gap-0.5">
                <a href="{{ url('/') }}"              class="block px-3 py-2.5 text-sm font-medium text-gray-900 rounded-md bg-gray-50">Home</a>
                <a href="{{ url('/#schedule') }}"     class="block px-3 py-2.5 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900">Schedule</a>
                <a href="{{ url('/#how-it-works') }}" class="block px-3 py-2.5 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900">How It Works</a>
                <a href="{{ url('/#about') }}"        class="block px-3 py-2.5 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900">About</a>
                <div class="mt-2 pt-2 border-t border-gray-100 flex gap-2">
                    <button onclick="openAuthModal('register')" class="btn-outline-navy flex-1 justify-center text-sm">Register</button>
                    <button onclick="openAuthModal('login')"    class="btn-navy flex-1 justify-center text-sm">Login</button>
                </div>
            </div>
        </div>
    </header>
</div>
