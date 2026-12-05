{{-- About --}}
<section id="about" class="section-gap bg-[#F8FAFC] border-b border-slate-100">
    <div class="container-lg">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            {{-- Left --}}
            <div class="lg:col-span-6">
                <div class="label-tag mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#1B3A6B]"></span>
                    Background
                </div>
                <h2 class="section-title mb-4">About MGSO-GymSched</h2>
                <div class="gold-line mb-5"></div>
                <p class="section-desc mb-4">
                    MGSO-GymSched is a web-based reservation platform built to support the Municipal General Services Office in coordinating event requests and schedules for {{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}.
                </p>
                <p class="section-desc mb-8">
                    Event organizers can submit and track bookings online, while authorized MGSO staff review requests, verify availability, and keep public schedules accurate in real time.
                </p>

                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @php
                    $points = [
                        ['Managed by MGSO','Requests are reviewed by authorized municipal personnel.'],
                        ['Dedicated Facility Portal','Centralized scheduling for Mena G. Valencia Gymnasium.'],
                        ['Transparent Online Tracking','Monitor approvals, reschedules, and notices anytime.'],
                        ['Government & Community','Open to barangay councils, agencies, and local groups.'],
                    ];
                    @endphp
                    @foreach($points as $p)
                    <li class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-start gap-3 shadow-xs">
                        <div class="w-7 h-7 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">{{ $p[0] }}</p>
                            <p class="text-[0.72rem] text-slate-500 mt-0.5 leading-relaxed">{{ $p[1] }}</p>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Right --}}
            <div class="lg:col-span-6 space-y-5">
                {{-- Facility showcase card --}}
                <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/90 shadow-sm">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('images/bg.jpg') }}"
                             alt="{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}"
                             class="w-full h-full object-cover" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/20 to-transparent"></div>
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[0.68rem] font-bold uppercase tracking-wider text-white bg-slate-950/60 backdrop-blur-md border border-white/15">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                Municipal Facility
                            </span>
                        </div>
                        <div class="absolute bottom-4 left-5 right-5 flex items-end justify-between gap-3">
                            <div>
                                <p class="text-base font-extrabold text-white leading-tight">{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</p>
                                <p class="text-xs text-slate-200/90 mt-0.5">{{ $settings['office_name'] ?? 'Municipal General Services Office (MGSO)' }}</p>
                            </div>
                            <span class="tag tag-blue flex-shrink-0 bg-white/90 text-[#1B3A6B]">Web-Based</span>
                        </div>
                    </div>

                    <div class="px-5 py-4 bg-white">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="rounded-xl bg-slate-50 border border-slate-100 px-3.5 py-2.5">
                                <p class="text-[0.65rem] text-slate-400 uppercase tracking-wider font-bold mb-0.5">Facility</p>
                                <p class="text-xs font-bold text-slate-800">{{ $settings['facility_name'] ?? 'Mena G. Valencia Gym' }}</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-100 px-3.5 py-2.5">
                                <p class="text-[0.65rem] text-slate-400 uppercase tracking-wider font-bold mb-0.5">Managing Office</p>
                                <p class="text-xs font-bold text-slate-800">{{ $settings['office_name'] ?? 'MGSO' }}</p>
                            </div>
                        </div>
                        @if(!empty($settings['office_address']))
                        <div class="mt-3 rounded-xl bg-slate-50 border border-slate-100 px-3.5 py-2.5">
                            <p class="text-[0.65rem] text-slate-400 uppercase tracking-wider font-bold mb-0.5">Address</p>
                            <p class="text-xs font-bold text-slate-800">{{ $settings['office_address'] }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Who can use card --}}
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs">
                    <h4 class="text-sm font-extrabold text-slate-900 mb-3">Who Can Use This System?</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach([
                            'Event organizers seeking gymnasium use',
                            'Barangay councils and community groups',
                            'Government agencies and municipal offices',
                            'Authorized MGSO administrative personnel',
                        ] as $item)
                        <div class="flex items-center gap-2 text-xs text-slate-600 font-medium">
                            <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span>{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        {{-- Map — full width below the two columns --}}
        <div id="map" class="mt-16">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-5">
                <div>
                    <div class="label-tag mb-2">Location</div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Find the Gymnasium</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $settings['office_address'] ?? 'Municipal Hall, Naujan, Oriental Mindoro' }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-2.5 text-xs font-medium text-slate-600">
                    @if(!empty($settings['office_phone']))
                    <span class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-full px-3 py-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        {{ $settings['office_phone'] }}
                    </span>
                    @endif
                    @if(!empty($settings['office_hours']))
                    <span class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-full px-3 py-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $settings['office_hours'] }}
                    </span>
                    @endif
                </div>
            </div>

            {{-- Map embed card --}}
            <div class="rounded-2xl overflow-hidden border border-slate-200 relative shadow-sm" style="height:400px;">

                {{-- Floating info pin --}}
                <div class="absolute top-4 left-4 z-10 bg-white/95 backdrop-blur-md rounded-2xl px-4 py-3.5 flex items-start gap-3 border border-slate-200/80 shadow-lg" style="max-width:min(280px, calc(100% - 2rem));">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5" style="background:linear-gradient(135deg,#0f2240,#1B3A6B);">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-slate-900 leading-tight">{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</p>
                        <p class="text-[0.7rem] text-slate-500 mt-0.5 leading-snug">{{ $settings['office_address'] ?? 'Municipal Hall, Naujan, Oriental Mindoro' }}</p>
                        <a href="https://maps.google.com/?q=Naujan+Municipal+Hall+Oriental+Mindoro+Philippines"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 text-[0.7rem] font-bold mt-2 transition-colors hover:underline"
                           style="color:#C6922A;">
                            Open in Google Maps
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        </a>
                    </div>
                </div>

                <iframe
                    title="Mena G. Valencia Gymnasium Location"
                    width="100%"
                    height="100%"
                    style="border:0; display:block;"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3879.0!2d121.3049!3d13.3253!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd27b1f0a9c99d%3A0x5e2e6e9c0a9d1c2b!2sNaujan%2C%20Oriental%20Mindoro!5e0!3m2!1sen!2sph!4v1700000000000!5m2!1sen!2sph">
                </iframe>
            </div>
        </div>

    </div>
</section>
