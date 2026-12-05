{{-- Footer --}}
<footer style="background:#111827; color:#fff;">
    <div class="container-lg py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Brand --}}
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden" style="background:#1B3A6B;">
                        <img src="{{ asset('images/logo.png') }}" alt="MGSO Logo" class="w-full h-full object-contain" />
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-white leading-tight">MGSO-GymSched</p>
                        <p class="text-[0.65rem] text-gray-500 uppercase tracking-widest font-medium">Official System</p>
                    </div>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed mb-5 max-w-sm">
                    The official event request and scheduling management system for {{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}, operated by the {{ $settings['office_name'] ?? 'Municipal General Services Office' }}.
                </p>
                <div class="space-y-1.5 text-sm text-gray-500">
                    <p>🏛 {{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}</p>
                    <p>🏢 {{ $settings['office_name'] ?? 'Municipal General Services Office (MGSO)' }}</p>
                    @if(!empty($settings['office_address']))
                        <p>📍 {{ $settings['office_address'] }}</p>
                    @endif
                    @if(!empty($settings['office_phone']))
                        <p>📞 {{ $settings['office_phone'] }}</p>
                    @endif
                    <p>📧 {{ $settings['office_email'] ?? 'mgso@municipality.gov.ph' }}</p>
                    @if(!empty($settings['office_hours']))
                        <p>🕐 {{ $settings['office_hours'] }}</p>
                    @endif
                </div>
            </div>

            {{-- Nav --}}
            <div>
                <h4 class="text-[0.68rem] font-bold uppercase tracking-widest text-gray-500 mb-4" style="letter-spacing:0.1em;">Navigation</h4>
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
                        <a href="{{ url($link[1]) }}" class="text-sm text-gray-400 hover:text-white transition-colors">{{ $link[0] }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- System --}}
            <div>
                <h4 class="text-[0.68rem] font-bold uppercase tracking-widest text-gray-500 mb-4" style="letter-spacing:0.1em;">System</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ url('/login') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Login</a></li>
                    <li><a href="{{ url('/login') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Submit a Request</a></li>
                    <li><a href="{{ route('admin.schedule.index') }}" class="text-sm text-gray-400 hover:text-white transition-colors">View Full Schedule</a></li>
                </ul>
                <div class="mt-6">
                    <a href="{{ url('/login') }}" class="btn-gold text-xs py-2 px-4">Login to System</a>
                </div>
            </div>

        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t" style="border-color:rgba(255,255,255,0.07);">
        <div class="container-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p class="text-[0.72rem] text-gray-600 text-center sm:text-left">
                &copy; {{ date('Y') }} MGSO-GymSched — {{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}. {{ $settings['office_name'] ?? 'Municipal General Services Office' }}. All rights reserved.
            </p>
            <p class="text-[0.68rem] text-gray-700">For official government use only.</p>
        </div>
    </div>
</footer>
