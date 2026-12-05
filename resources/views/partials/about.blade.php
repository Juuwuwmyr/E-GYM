{{-- About --}}
<section id="about" class="section-gap bg-gray-50 border-b border-gray-100">
    <div class="container-lg">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

            {{-- Left --}}
            <div>
                <div class="label-tag mb-2">Background</div>
                <h2 class="section-title mb-4">About MGSO-GymSched</h2>
                <div class="gold-line mb-5"></div>
                <p class="section-desc mb-4">
                    MGSO-GymSched is a web-based application designed to support the Municipal General Services Office in managing event requests and schedules for Mena G. Valencia Gymnasium.
                </p>
                <p class="section-desc mb-8">
                    The system provides an organized platform for event organizers to submit and monitor requests while enabling authorized MGSO personnel to review applications, manage schedules, and maintain event records.
                </p>

                <ul class="space-y-3">
                    @php
                    $points = [
                        ['Managed by the Municipal General Services Office','Requests are reviewed by authorized MGSO personnel.'],
                        ['Dedicated to Mena G. Valencia Gymnasium','Covers scheduling for this municipal gymnasium facility.'],
                        ['Transparent Online Process','Submit and track requests at any time through the web platform.'],
                        ['For Government and Community Use','Open to barangay councils, agencies, and community groups.'],
                    ];
                    @endphp
                    @foreach($points as $p)
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $p[0] }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $p[1] }}</p>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Right --}}
            <div class="space-y-4">
                {{-- System info card --}}
                <div class="rounded-xl overflow-hidden border border-gray-200" style="box-shadow:0 4px 20px rgba(27,58,107,0.08);">
                    <div class="img-ph w-full" style="height:200px; background:#EEF2F7;">
                        <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                        </svg>
                        <span class="text-xs text-gray-300">Facility Photo</span>
                    </div>
                    <div class="bg-white px-5 py-4 border-t border-gray-100">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $settings['office_name'] ?? 'Municipal General Services Office (MGSO)' }}</p>
                            </div>
                            <span class="tag tag-blue flex-shrink-0">Web-Based</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 pt-3 border-t border-gray-100">
                            <div>
                                <p class="text-[0.65rem] text-gray-400 uppercase tracking-wide font-semibold mb-0.5">Facility</p>
                                <p class="text-xs font-semibold text-gray-700">{{ $settings['facility_name'] ?? 'Mena G. Valencia Gym' }}</p>
                            </div>
                            <div>
                                <p class="text-[0.65rem] text-gray-400 uppercase tracking-wide font-semibold mb-0.5">Office</p>
                                <p class="text-xs font-semibold text-gray-700">{{ $settings['office_name'] ?? 'MGSO' }}</p>
                            </div>
                        </div>
                        @if(!empty($settings['office_address']))
                        <div class="pt-3 border-t border-gray-100 mt-3">
                            <p class="text-[0.65rem] text-gray-400 uppercase tracking-wide font-semibold mb-0.5">Address</p>
                            <p class="text-xs font-semibold text-gray-700">{{ $settings['office_address'] }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Who can use card --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h4 class="text-sm font-bold text-gray-800 mb-3">Who Can Use This System?</h4>
                    <ul class="space-y-2">
                        @foreach([
                            'Event organizers seeking gymnasium use',
                            'Barangay councils and community groups',
                            'Government agencies and municipal offices',
                            'Authorized MGSO administrative personnel',
                        ] as $item)
                        <li class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="w-3.5 h-3.5 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>

        {{-- ── Map — full width below the two columns ── --}}
        <div id="map" class="mt-14">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-5">
                <div>
                    <div class="label-tag mb-1">Location</div>
                    <h3 class="text-xl font-bold text-gray-900" style="letter-spacing:-0.01em;">Find the Gymnasium</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $settings['office_address'] ?? 'Municipal Hall, Naujan, Oriental Mindoro' }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 text-xs text-gray-500">
                    @if(!empty($settings['office_phone']))
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        {{ $settings['office_phone'] }}
                    </span>
                    @endif
                    @if(!empty($settings['office_hours']))
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $settings['office_hours'] }}
                    </span>
                    @endif
                </div>
            </div>

            {{-- Map embed card --}}
            <div class="rounded-xl overflow-hidden border border-gray-200 relative" style="height:400px; box-shadow:0 4px 20px rgba(27,58,107,0.08);">

                {{-- Floating info pin --}}
                <div class="absolute top-4 left-4 z-10 bg-white rounded-lg px-4 py-3 flex items-start gap-3" style="max-width:min(260px, calc(100% - 2rem)); box-shadow:0 4px 16px rgba(0,0,0,0.13);">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" style="background:#1B3A6B;">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-900 leading-tight">{{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</p>
                        <p class="text-[0.68rem] text-gray-500 mt-0.5 leading-snug">{{ $settings['office_address'] ?? 'Municipal Hall, Naujan, Oriental Mindoro' }}</p>
                        <a href="https://maps.google.com/?q=Naujan+Municipal+Hall+Oriental+Mindoro+Philippines"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 text-[0.68rem] font-semibold mt-1.5 transition-colors"
                           style="color:#C6922A;">
                            Open in Google Maps
                            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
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
