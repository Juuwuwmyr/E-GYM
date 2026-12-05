{{-- Features --}}
<section id="features" class="section-gap bg-white border-b border-gray-100">
    <div class="container-lg">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <div class="label-tag mb-2">Capabilities</div>
                <h2 class="section-title">System Features</h2>
                <div class="gold-line mt-3"></div>
                <p class="section-desc mt-3 max-w-xl">Everything needed to manage gymnasium event requests and schedules efficiently and transparently.</p>
            </div>
            <div class="text-sm text-gray-400 font-medium flex-shrink-0">6 Features</div>
        </div>

        {{-- Cards grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            @php
            $features = [
                [
                    'code'  => 'ERS',
                    'color' => 'gold',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
                    'title' => 'Event Request Submission',
                    'desc'  => 'Submit gymnasium use requests online with event details, purpose, preferred schedule, and required information.',
                ],
                [
                    'code'  => 'GSC',
                    'color' => 'blue',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z"/>',
                    'title' => 'Schedule and Calendar',
                    'desc'  => 'View the gymnasium\'s schedule through an organized calendar showing all approved and upcoming events.',
                ],
                [
                    'code'  => 'SCD',
                    'color' => 'red',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>',
                    'title' => 'Schedule Conflict Detection',
                    'desc'  => 'Automatically detects scheduling conflicts to prevent double-booking and ensure proper gymnasium management.',
                ],
                [
                    'code'  => 'RM',
                    'color' => 'blue',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                    'title' => 'Request Monitoring',
                    'desc'  => 'Track the current status of submitted requests and view the full history of all prior submissions.',
                ],
                [
                    'code'  => 'NU',
                    'color' => 'green',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>',
                    'title' => 'Notifications and Updates',
                    'desc'  => 'Receive timely notifications on request approvals, rejections, cancellations, or rescheduling decisions.',
                ],
                [
                    'code'  => 'ERR',
                    'color' => 'gold',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>',
                    'title' => 'Event Records and Reports',
                    'desc'  => 'MGSO personnel can maintain organized event records and generate reports for administrative reference.',
                ],
            ];
            @endphp

            @foreach($features as $f)
            <div class="prog-card">
                {{-- Image placeholder area --}}
                <div class="img-ph w-full" style="height:140px; background:#F9FAFB;">
                    <svg class="w-8 h-8 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                    </svg>
                    <span class="text-[0.68rem] text-gray-300">Click to view details</span>
                </div>

                <div class="p-5">
                    <div class="flex items-center gap-2 mb-3">
                        @if($f['color']==='gold')
                            <div class="w-6 h-6 rounded bg-amber-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-gold text-[0.65rem]">{{ $f['code'] }}</span>
                        @elseif($f['color']==='blue')
                            <div class="w-6 h-6 rounded bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-blue text-[0.65rem]">{{ $f['code'] }}</span>
                        @elseif($f['color']==='red')
                            <div class="w-6 h-6 rounded bg-red-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-gray text-[0.65rem]">{{ $f['code'] }}</span>
                        @else
                            <div class="w-6 h-6 rounded bg-green-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-green text-[0.65rem]">{{ $f['code'] }}</span>
                        @endif
                    </div>

                    <h3 class="text-sm font-bold text-gray-900 mb-1.5">{{ $f['title'] }}</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">{{ $f['desc'] }}</p>

                    <a href="{{ url('/login') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 mt-3 hover:text-amber-700 transition-colors">
                        Learn more
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>
