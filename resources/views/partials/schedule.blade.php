{{-- Schedule Section --}}
<section id="schedule" class="section-gap bg-white border-b border-gray-100">
    <div class="container-lg">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <div class="label-tag mb-2">Availability</div>
                <h2 class="section-title">Gymnasium Schedule</h2>
                <div class="gold-line mt-3"></div>
                <p class="section-desc mt-3 max-w-xl">
                    View upcoming scheduled activities and check the gymnasium's availability.
                    @if(empty($schedules))
                        No scheduled events at this time.
                    @endif
                </p>
            </div>
            <div class="flex-shrink-0 flex flex-wrap items-center gap-2">
                @if(!empty($stats['scheduled']) && $stats['scheduled'] > 0)
                    <span class="tag tag-blue">{{ $stats['scheduled'] }} Scheduled</span>
                @endif
                <a href="{{ route('admin.schedule.index') }}" class="btn-navy text-sm">
                    Full Schedule
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Calendar --}}
            <div class="lg:col-span-1">
                <div class="border border-gray-200 rounded-xl overflow-hidden" style="box-shadow:0 2px 8px rgba(0,0,0,0.04);">

                    @php
                        $now       = now();
                        $calYear   = (int) $now->format('Y');
                        $calMonth  = (int) $now->format('n');
                        $calLabel  = $now->format('F Y');
                        $startDay  = (int) \Carbon\Carbon::create($calYear, $calMonth, 1)->format('w'); // 0=Sun
                        $totalDays = (int) $now->daysInMonth;

                        // Extract day numbers from the schedule data
                        $bookedDays = [];
                        foreach ($schedules as $s) {
                            try {
                                $d = \Carbon\Carbon::createFromFormat('M d', $s['date']);
                                if ((int)$d->format('n') === $calMonth && (int)$d->format('Y') === $calYear) {
                                    $bookedDays[] = (int)$d->format('j');
                                }
                            } catch (\Throwable) {}
                        }
                        $bookedDays = array_unique($bookedDays);
                        $today      = (int) $now->format('j');
                    @endphp

                    {{-- Cal header --}}
                    <div class="flex items-center justify-between px-5 py-3.5" style="background:#1B3A6B;">
                        <div class="p-1 text-white/50">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        </div>
                        <p class="text-sm font-bold text-white">{{ $calLabel }}</p>
                        <div class="p-1 text-white/50">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </div>
                    </div>

                    {{-- Day headers --}}
                    <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200">
                        @foreach(['Su','Mo','Tu','We','Th','Fr','Sa'] as $d)
                            <div class="py-2 text-center text-[0.65rem] font-700 text-gray-400 uppercase" style="font-weight:700;">{{ $d }}</div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-7 p-2 gap-1">
                        @for($i = 0; $i < $startDay; $i++)
                            <div class="h-8"></div>
                        @endfor
                        @for($day = 1; $day <= $totalDays; $day++)
                            @php $isBooked = in_array($day, $bookedDays); $isToday = ($day === $today); @endphp
                            <div class="h-8 flex flex-col items-center justify-center rounded-md relative text-xs select-none cursor-default transition-colors
                                {{ $isToday ? 'ring-2 font-bold' : '' }}
                                {{ $isBooked ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}"
                                style="{{ $isToday ? 'ring-color:#C6922A;' : '' }}">
                                {{ $day }}
                                @if($isBooked)
                                    <span class="absolute bottom-0.5 w-1 h-1 rounded-full bg-blue-500"></span>
                                @endif
                            </div>
                        @endfor
                    </div>

                    {{-- Legend --}}
                    <div class="flex gap-4 px-4 py-3 border-t border-gray-100 text-[0.68rem] text-gray-500">
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-500 inline-block"></span>Scheduled</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-gray-200 inline-block"></span>Available</span>
                    </div>
                </div>
            </div>

            {{-- Events list --}}
            <div class="lg:col-span-2">
                <div class="border border-gray-200 rounded-xl overflow-hidden" style="box-shadow:0 2px 8px rgba(0,0,0,0.04);">

                    {{-- Table head --}}
                    <div class="sched-row bg-gray-50 border-b border-gray-200" style="font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#9CA3AF;">
                        <div>Date</div>
                        <div>Time</div>
                        <div>Event</div>
                        <div>Status</div>
                    </div>

                    @forelse($schedules as $e)
                    <div class="sched-row">
                        <div>
                            <p class="font-semibold text-gray-800 text-xs">{{ $e['date'] }}</p>
                            <p class="text-gray-400 text-[0.68rem]">{{ $e['day'] }}</p>
                        </div>
                        <div class="text-gray-500 text-xs leading-tight">{{ $e['time'] }}</div>
                        <div>
                            <p class="font-medium text-gray-800 text-xs leading-tight">{{ $e['title'] }}</p>
                            <p class="text-gray-400 text-[0.68rem] mt-0.5">{{ $e['org'] }}</p>
                        </div>
                        <div>
                            @if($e['status'] === 'approved')
                                <span class="tag tag-green">Approved</span>
                            @elseif($e['status'] === 'reserved')
                                <span class="tag tag-blue">Reserved</span>
                            @elseif($e['status'] === 'completed')
                                <span class="tag tag-gray">Completed</span>
                            @else
                                <span class="tag tag-gold">{{ ucfirst($e['status']) }}</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="flex flex-col items-center justify-center py-14 text-center text-gray-400">
                        <svg class="w-10 h-10 mb-3 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                        </svg>
                        <p class="text-sm font-medium text-gray-500">No upcoming events scheduled.</p>
                        <p class="text-xs text-gray-400 mt-1">Check back later or contact MGSO for more information.</p>
                    </div>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</section>
