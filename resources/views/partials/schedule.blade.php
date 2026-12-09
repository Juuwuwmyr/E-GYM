{{-- Schedule Section --}}
<section id="schedule" class="section-gap bg-white border-b border-slate-100">
    <div class="container-lg">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <div class="label-tag mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    Live Availability
                </div>
                <h2 class="section-title">Gymnasium Schedule</h2>
                <div class="gold-line mt-3"></div>
                <p class="section-desc mt-3 max-w-xl">
                    View upcoming approved and reserved activities to check gymnasium availability before submitting your event request.
                </p>
            </div>
            <div class="flex-shrink-0 flex flex-wrap items-center gap-2.5">
                @if(!empty($stats['scheduled']) && $stats['scheduled'] > 0)
                    <span class="tag tag-blue">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        {{ $stats['scheduled'] }} Scheduled
                    </span>
                @endif
                <button type="button" onclick="openAuthModal('login')" class="btn-navy text-sm cta-mobile-full">
                    Book a Slot
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- Calendar --}}
            <div class="lg:col-span-4">
                <div class="bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm">

                    @php
                        $now       = now();
                        $calYear   = (int) $now->format('Y');
                        $calMonth  = (int) $now->format('n');
                        $calLabel  = $now->format('F Y');
                        $startDay  = (int) \Carbon\Carbon::create($calYear, $calMonth, 1)->format('w'); // 0=Sun
                        $totalDays = (int) $now->daysInMonth;

                        $bookedDays = [];
                        foreach ($schedules as $s) {
                            try {
                                if (!empty($s['raw_date'])) {
                                    $rowObj = (object) ['event_date' => $s['raw_date'], 'end_date' => $s['raw_end_date'] ?? null];
                                    foreach (\App\Support\DateRangeHelper::expandRowDaysInMonth($rowObj, $calYear, $calMonth) as $dayNum) {
                                        $bookedDays[] = $dayNum;
                                    }
                                } else {
                                    $d = \Carbon\Carbon::createFromFormat('M d', $s['date']);
                                    if ((int)$d->format('n') === $calMonth && (int)$d->format('Y') === $calYear) {
                                        $bookedDays[] = (int)$d->format('j');
                                    }
                                }
                            } catch (\Throwable) {}
                        }
                        $bookedDays = array_unique($bookedDays);
                        $today      = (int) $now->format('j');
                    @endphp

                    {{-- Cal header --}}
                    <div class="flex items-center justify-between px-5 py-4" style="background:linear-gradient(135deg,#0f2240,#1B3A6B);">
                        <div>
                            <p class="text-[0.65rem] font-semibold uppercase tracking-widest text-amber-300/90">Monthly View</p>
                            <p class="text-base font-extrabold text-white tracking-tight mt-0.5">{{ $calLabel }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[0.68rem] font-semibold text-white/90 bg-white/10 border border-white/15">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            Today: {{ $now->format('M j') }}
                        </span>
                    </div>

                    {{-- Day headers --}}
                    <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-100">
                        @foreach(['Su','Mo','Tu','We','Th','Fr','Sa'] as $d)
                            <div class="py-2.5 text-center text-[0.68rem] font-bold text-slate-400 uppercase tracking-wider">{{ $d }}</div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-7 p-3 gap-1">
                        @for($i = 0; $i < $startDay; $i++)
                            <div class="h-9"></div>
                        @endfor
                        @for($day = 1; $day <= $totalDays; $day++)
                            @php $isBooked = in_array($day, $bookedDays); $isToday = ($day === $today); @endphp
                            <div class="h-9 flex flex-col items-center justify-center rounded-xl relative text-xs select-none cursor-default transition-colors
                                {{ $isToday ? 'ring-2 ring-amber-500 bg-amber-50/70 text-slate-900 font-extrabold' : '' }}
                                {{ $isBooked && !$isToday ? 'bg-blue-50 text-blue-700 font-bold' : '' }}
                                {{ !$isBooked && !$isToday ? 'text-slate-600 hover:bg-slate-50 font-medium' : '' }}">
                                {{ $day }}
                                @if($isBooked)
                                    <span class="absolute bottom-1 w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                @endif
                            </div>
                        @endfor
                    </div>

                    {{-- Legend --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 bg-slate-50/80 border-t border-slate-100 text-[0.7rem] font-medium text-slate-500">
                        <div class="flex items-center gap-4">
                            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-600 inline-block"></span>Scheduled</span>
                            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full ring-2 ring-amber-500 bg-amber-100 inline-block"></span>Today</span>
                            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-300 inline-block"></span>Open</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Events list --}}
            <div class="lg:col-span-8">
                <div class="bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm">

                    {{-- Table head --}}
                    <div class="sched-row sched-head bg-slate-50 border-b border-slate-100 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">
                        <div>Date</div>
                        <div>Time</div>
                        <div>Event &amp; Organizer</div>
                        <div>Status</div>
                    </div>

                    @forelse($schedules as $e)
                    <div class="sched-row">
                        <div>
                            <p class="font-bold text-slate-900 text-xs">{{ $e['date'] }}</p>
                            <p class="text-slate-400 text-[0.68rem] font-medium">{{ $e['day'] }}</p>
                        </div>
                        <div class="text-slate-600 text-xs font-medium leading-tight">{{ $e['time'] }}</div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 text-sm leading-snug break-words">{{ $e['title'] }}</p>
                            <p class="text-slate-500 text-xs mt-0.5 break-words">{{ $e['org'] }}</p>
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
                    <div class="flex flex-col items-center justify-center py-16 px-6 text-center text-slate-400">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-slate-700">No upcoming events scheduled</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm">The gymnasium calendar is currently open. Sign in as an organizer to request a slot.</p>
                        <button type="button" onclick="openAuthModal('login')" class="btn-outline-navy mt-5 text-xs py-2 px-4 cta-mobile-full">
                            Submit a Request
                        </button>
                    </div>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</section>
