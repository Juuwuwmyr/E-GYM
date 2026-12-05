{{-- Footer --}}
<footer style="background:#091426; color:#fff;">
    <div class="container-lg py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Brand --}}
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden bg-[#1B3A6B] ring-1 ring-white/15">
                        <img src="{{ asset('images/logo.png') }}" alt="MGSO Logo" class="w-full h-full object-contain" />
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-white leading-tight tracking-tight">MGSO-GymSched</p>
                        <p class="text-[0.65rem] text-amber-300/80 uppercase tracking-widest font-semibold">Official Scheduling System</p>
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed mb-6 max-w-md">
                    The official event request and scheduling management platform for {{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}, operated by the {{ $settings['office_name'] ?? 'Municipal General Services Office' }}.
                </p>
                <div class="space-y-2 text-xs text-slate-400">
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>
                        <span>{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                        <span>{{ $settings['office_name'] ?? 'Municipal General Services Office (MGSO)' }}</span>
                    </p>
                    @if(!empty($settings['office_address']))
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        <span>{{ $settings['office_address'] }}</span>
                    </p>
                    @endif
                    @if(!empty($settings['office_phone']))
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        <span>{{ $settings['office_phone'] }}</span>
                    </p>
                    @endif
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        <span>{{ $settings['office_email'] ?? 'mgso@municipality.gov.ph' }}</span>
                    </p>
                    @if(!empty($settings['office_hours']))
                    <p class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $settings['office_hours'] }}</span>
                    </p>
                    @endif
                </div>
            </div>

            {{-- Nav --}}
            <div>
                <h4 class="text-[0.68rem] font-bold uppercase tracking-widest text-slate-400 mb-4">Navigation</h4>
                <ul class="space-y-2.5">
                    @foreach([
                        ['Home', '/'],
                        ['Gymnasium Schedule','/#schedule'],
                        ['How It Works','/#how-it-works'],
                        ['System Features','/#features'],
                        ['About the System','/#about'],
                        ['Find Us','/#map'],
                    ] as $link)
                    <li>
                        <a href="{{ url($link[1]) }}" class="text-sm text-slate-300/80 hover:text-white transition-colors">{{ $link[0] }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- System --}}
            <div>
                <h4 class="text-[0.68rem] font-bold uppercase tracking-widest text-slate-400 mb-4">Portals</h4>
                <ul class="space-y-2.5">
                    <li>
                        <a href="{{ route('organizer.login') }}"
                           onclick="if(typeof openAuthModal==='function'){event.preventDefault();openAuthModal('login');}"
                           class="text-sm text-slate-300/80 hover:text-white transition-colors">Organizer Sign In</a>
                    </li>
                    <li>
                        <a href="{{ route('organizer.login') }}"
                           onclick="if(typeof openAuthModal==='function'){event.preventDefault();openAuthModal('register');}"
                           class="text-sm text-slate-300/80 hover:text-white transition-colors">Create Organizer Account</a>
                    </li>
                    <li>
                        <a href="{{ url('/#schedule') }}" class="text-sm text-slate-300/80 hover:text-white transition-colors">View Live Schedule</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.login') }}" class="text-sm text-slate-300/80 hover:text-white transition-colors">MGSO Admin Portal</a>
                    </li>
                </ul>
                <div class="mt-6">
                    <button type="button" onclick="openAuthModal('login')" class="btn-gold text-xs py-2.5 px-4">
                        Submit a Request
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-white/10">
        <div class="container-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p class="text-[0.72rem] text-slate-400 text-center sm:text-left">
                &copy; {{ date('Y') }} MGSO-GymSched — {{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}. {{ $settings['office_name'] ?? 'Municipal General Services Office' }}. All rights reserved.
            </p>
            <p class="text-[0.68rem] text-slate-500">For official municipal &amp; community scheduling.</p>
        </div>
    </div>
</footer>
