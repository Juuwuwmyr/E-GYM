{{-- Features --}}
<section id="features" class="section-gap bg-white border-b border-gray-100">
    <div class="container-lg">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <div class="label-tag mb-2">Capabilities</div>
                <h2 class="section-title">What You Can Do</h2>
                <div class="gold-line mt-3"></div>
                <p class="section-desc mt-3 max-w-xl">Practical tools for organizers and MGSO staff—from checking live slot conflicts to printing approved gymnasium passes.</p>
            </div>
            <a href="{{ route('organizer.login') }}" class="btn-navy text-sm flex-shrink-0 self-start md:self-auto cta-mobile-full">
                Open Organizer Portal
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        {{-- Cards grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            @php
            $features = [
                [
                    'tag'   => 'Booking',
                    'color' => 'gold',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
                    'title' => 'Online Event Requests & Cloning',
                    'desc'  => 'Submit requests with attendance and setup notes, or clone previous submissions to rebook without retyping.',
                    'link'  => route('organizer.login'),
                    'cta'   => 'Submit a request',
                ],
                [
                    'tag'   => 'Calendar',
                    'color' => 'blue',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>',
                    'title' => 'Interactive Schedule Calendar',
                    'desc'  => 'Browse monthly gymnasium bookings, inspect daily time slots, and pick open dates directly from the calendar.',
                    'link'  => url('/#schedule'),
                    'cta'   => 'View schedule',
                ],
                [
                    'tag'   => 'Availability',
                    'color' => 'red',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>',
                    'title' => 'Live Slot Conflict Checker',
                    'desc'  => 'Test your preferred date and time range before submitting so you can spot overlapping bookings immediately.',
                    'link'  => route('organizer.login'),
                    'cta'   => 'Check slot availability',
                ],
                [
                    'tag'   => 'Tracking',
                    'color' => 'blue',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                    'title' => 'Search & Approval Timeline',
                    'desc'  => 'Search by reference number, filter by status, and view MGSO remarks or rejection reasons in one place.',
                    'link'  => route('organizer.login'),
                    'cta'   => 'Track requests',
                ],
                [
                    'tag'   => 'Event Pass',
                    'color' => 'green',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/>',
                    'title' => 'Printable Confirmation Pass',
                    'desc'  => 'Print or save a PDF confirmation slip with your reference number and approved time slot for venue entry.',
                    'link'  => route('organizer.login'),
                    'cta'   => 'View my passes',
                ],
                [
                    'tag'   => 'MGSO Admin',
                    'color' => 'gold',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>',
                    'title' => 'Centralized Records & Audit',
                    'desc'  => 'Authorized MGSO personnel manage approvals, official calendar entries, accounts, and activity logs.',
                    'link'  => route('admin.login'),
                    'cta'   => 'Admin login',
                ],
            ];
            @endphp

            @foreach($features as $f)
            <div class="feat-card bg-white flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        @if($f['color']==='gold')
                            <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.85">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-gold text-[0.65rem]">{{ $f['tag'] }}</span>
                        @elseif($f['color']==='blue')
                            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.85">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-blue text-[0.65rem]">{{ $f['tag'] }}</span>
                        @elseif($f['color']==='red')
                            <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.85">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-gray text-[0.65rem]">{{ $f['tag'] }}</span>
                        @else
                            <div class="w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.85">{!! $f['icon'] !!}</svg>
                            </div>
                            <span class="tag tag-green text-[0.65rem]">{{ $f['tag'] }}</span>
                        @endif
                    </div>

                    <h3 class="text-sm font-bold text-gray-900 mb-1.5">{{ $f['title'] }}</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">{{ $f['desc'] }}</p>
                </div>

                <a href="{{ $f['link'] }}" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 mt-4 hover:text-amber-700 transition-colors">
                    {{ $f['cta'] }}
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            @endforeach

        </div>
    </div>
</section>
