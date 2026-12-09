{{-- Separated Floating Phone Preview Section --}}
<section id="mobile-preview" class="section-gap bg-[#F8FAFC] border-b border-slate-100 overflow-hidden">
    <div class="container-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            {{-- Left Copy --}}
            <div class="lg:col-span-6">
                <div class="label-tag mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Pocket-Ready Schedule
                </div>
                <h2 class="section-title mb-4">
                    Live Gymnasium Availability, Built Like a Mobile App
                </h2>
                <div class="gold-line mb-5"></div>
                <p class="section-desc mb-6 max-w-lg">
                    Browse upcoming approved and reserved events from any device before you submit a booking request—with instant conflict checks and status notifications.
                </p>

                <div class="space-y-3.5 mb-8">
                    @foreach([
                        ['Real-Time Feed', 'See confirmed schedules updated automatically whenever MGSO approves, moves, or cancels an event.'],
                        ['Zero Double Bookings', 'Time conflicts are flagged immediately when you pick your preferred event date and slot.'],
                        ['Quick Organizer Access', 'Sign in or create an organizer account in seconds right from your phone or desktop.'],
                    ] as $highlight)
                    <div class="flex items-start gap-3 bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                        <div class="w-7 h-7 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900">{{ $highlight[0] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $highlight[1] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="button" onclick="openAuthModal('login')" class="btn-navy text-sm cta-mobile-full">
                        Open Organizer Portal
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                    <a href="#schedule" class="btn-outline-navy text-sm cta-mobile-full">
                        Jump to Full Calendar
                    </a>
                </div>
            </div>

            {{-- Right Separated Floating Phone Frame --}}
            <div class="lg:col-span-6 flex justify-center">
                <div class="relative w-full max-w-[308px] py-4 px-2">

                    {{-- Ambient glow contained cleanly behind phone --}}
                    <div class="pointer-events-none absolute top-4 -left-8 w-48 h-48 rounded-full bg-amber-400/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute bottom-4 -right-8 w-52 h-52 rounded-full bg-blue-500/15 blur-3xl"></div>

                    {{-- Phone Hardware Frame --}}
                    <div class="relative z-10 rounded-[3rem] p-[11px] bg-gradient-to-b from-slate-800 via-slate-900 to-slate-950 ring-1 ring-slate-900/20"
                         style="box-shadow:0 30px 70px -15px rgba(15,34,64,0.34), 0 10px 25px -10px rgba(15,34,64,0.2);">

                        {{-- Screen Glass (tall realistic smartphone aspect ratio) --}}
                        <div class="bg-[#F8FAFC] rounded-[2.35rem] overflow-hidden flex flex-col min-h-[560px]">

                            {{-- Phone Status Bar + Dynamic Island --}}
                            <div class="bg-white px-5 pt-3.5 pb-2.5 flex items-center justify-between">
                                <span class="text-[0.68rem] font-bold text-slate-900 tracking-tight">9:41</span>
                                <div class="w-20 h-5 rounded-full bg-slate-950 flex items-center justify-end pr-2">
                                    <span class="w-2 h-2 rounded-full bg-slate-800 ring-1 ring-slate-700"></span>
                                </div>
                                <div class="flex items-center gap-1 text-slate-800">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M2 18h2v-4H2v4zm4 0h2v-7H6v7zm4 0h2V8h-2v10zm4 0h2V5h-2v13zm4 0h2V2h-2v16z"/></svg>
                                    <div class="w-5 h-2.5 rounded-[3px] border border-slate-800 p-[1px] flex items-center">
                                        <div class="w-full h-full bg-slate-900 rounded-[1.5px]"></div>
                                    </div>
                                </div>
                            </div>

                            {{-- App Header inside Phone --}}
                            <div class="bg-white px-4 pt-2 pb-3.5 border-b border-slate-100">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#0f2240;">
                                            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-extrabold text-slate-900 truncate">Upcoming Schedule</p>
                                            <p class="text-[0.68rem] text-slate-400">{{ now()->format('F Y') }}</p>
                                        </div>
                                    </div>
                                    <span class="tag tag-green flex-shrink-0">Live</span>
                                </div>

                                {{-- Mini Quick Metrics Strip --}}
                                <div class="grid grid-cols-3 gap-1.5">
                                    <div class="rounded-xl bg-slate-50 border border-slate-100 px-2 py-1.5 text-center">
                                        <p class="text-xs font-extrabold text-slate-900 leading-none">{{ $stats['scheduled'] ?? count($schedules ?? []) }}</p>
                                        <p class="text-[0.58rem] font-semibold text-slate-400 uppercase mt-1">Booked</p>
                                    </div>
                                    <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 px-2 py-1.5 text-center">
                                        <p class="text-xs font-extrabold text-emerald-700 leading-none">{{ $stats['approved'] ?? 0 }}</p>
                                        <p class="text-[0.58rem] font-semibold text-emerald-600 uppercase mt-1">Approved</p>
                                    </div>
                                    <div class="rounded-xl bg-amber-50/70 border border-amber-100 px-2 py-1.5 text-center">
                                        <p class="text-xs font-extrabold text-amber-700 leading-none">{{ $stats['pending'] ?? 0 }}</p>
                                        <p class="text-[0.58rem] font-semibold text-amber-600 uppercase mt-1">Pending</p>
                                    </div>
                                </div>
                            </div>

                            {{-- App Feed Body --}}
                            <div class="p-3.5 space-y-2.5 flex-1 flex flex-col justify-between">
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between px-0.5">
                                        <span class="text-[0.65rem] font-bold uppercase tracking-wider text-slate-400">Next Activities</span>
                                        <a href="#schedule" class="text-[0.65rem] font-bold text-[#1B3A6B] hover:underline">See all &rarr;</a>
                                    </div>

                                    @forelse(array_slice($schedules ?? [], 0, 4) as $preview)
                                    <div class="flex items-start gap-2.5 p-2.5 rounded-2xl bg-white border border-slate-200/75 shadow-xs">
                                        <div class="min-w-[44px] text-center py-1.5 px-1 rounded-xl bg-slate-50 border border-slate-200/70 flex-shrink-0">
                                            <div class="text-[0.7rem] font-extrabold text-slate-900 leading-none">{{ $preview['date'] }}</div>
                                            <div class="text-[0.56rem] font-semibold text-slate-400 uppercase mt-0.5">{{ $preview['day'] }}</div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-1.5">
                                                <div class="text-xs font-bold text-slate-900 truncate">{{ $preview['title'] }}</div>
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[0.56rem] font-bold uppercase flex-shrink-0 {{ $preview['status']==='approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                                    {{ ucfirst($preview['status']) }}
                                                </span>
                                            </div>
                                            <div class="text-[0.66rem] text-slate-500 mt-1">{{ $preview['time'] }}</div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="py-12 px-4 text-center rounded-2xl bg-white border border-slate-200/75">
                                        <p class="text-xs font-bold text-slate-600">No upcoming events booked yet.</p>
                                        <p class="text-[0.68rem] text-slate-400 mt-1">All upcoming slots are currently open.</p>
                                    </div>
                                    @endforelse
                                </div>

                                {{-- Primary Mobile App CTA Card inside Feed --}}
                                <div class="rounded-2xl p-3 text-white mt-2" style="background:linear-gradient(135deg,#0f2240,#1B3A6B);">
                                    <p class="text-[0.72rem] font-bold leading-snug">Need a gymnasium slot?</p>
                                    <p class="text-[0.64rem] text-slate-300 mt-0.5">Book online &amp; track MGSO approval.</p>
                                    <button type="button" onclick="openAuthModal('login')" class="mt-2.5 w-full py-2 rounded-xl text-[0.7rem] font-bold text-white cursor-pointer border-none" style="background:linear-gradient(135deg,#D4A038,#b48120);">
                                        Request Event Date
                                    </button>
                                </div>
                            </div>

                            {{-- Phone App Bottom Tab Bar + Home Indicator --}}
                            <div class="bg-white px-5 pt-2.5 pb-2 border-t border-slate-100">
                                <div class="flex items-center justify-around mb-2.5">
                                    <a href="#schedule" class="flex flex-col items-center gap-0.5 text-[#0f2240]">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25"/></svg>
                                        <span class="text-[0.58rem] font-bold">Schedule</span>
                                    </a>
                                    <button type="button" onclick="openAuthModal('login')" class="flex flex-col items-center gap-0.5 text-slate-400 hover:text-slate-700 bg-transparent border-none cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        <span class="text-[0.58rem] font-semibold">Request</span>
                                    </button>
                                    <button type="button" onclick="openAuthModal('register')" class="flex flex-col items-center gap-0.5 text-slate-400 hover:text-slate-700 bg-transparent border-none cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0"/></svg>
                                        <span class="text-[0.58rem] font-semibold">Account</span>
                                    </button>
                                </div>
                                <div class="w-24 h-1 rounded-full bg-slate-300 mx-auto"></div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
