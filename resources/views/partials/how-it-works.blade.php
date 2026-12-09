{{-- How It Works --}}
<section id="how-it-works" class="section-gap bg-[#F8FAFC] border-b border-slate-100">
    <div class="container-lg">

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12">
            <div class="max-w-2xl">
                <div class="label-tag mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Simple Workflow
                </div>
                <h2 class="section-title">How the System Works</h2>
                <div class="gold-line mt-3"></div>
                <p class="section-desc mt-3">
                    A streamlined three-step digital process for requesting, verifying, and tracking gymnasium reservations through MGSO-GymSched.
                </p>
            </div>
            <button type="button" onclick="openAuthModal('login')" class="btn-outline-navy self-start md:self-auto cta-mobile-full">
                Open Organizer Portal
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">

            {{-- Step 1 --}}
            <div class="feat-card p-7 flex flex-col justify-between relative overflow-hidden">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-6">
                        <div class="step-num">01</div>
                        <span class="text-[0.7rem] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 border border-amber-200/70 px-2.5 py-1 rounded-full">
                            Organizer
                        </span>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-2">Submit an Event Request</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Sign in to the Organizer Portal and submit your event title, purpose, expected attendees, preferred date, and time window.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <button type="button" onclick="openAuthModal('login')" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 hover:text-amber-800 transition-colors">
                        Start a request
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="feat-card p-7 flex flex-col justify-between relative overflow-hidden">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-6">
                        <div class="step-num">02</div>
                        <span class="text-[0.7rem] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 border border-blue-200/70 px-2.5 py-1 rounded-full">
                            MGSO Review
                        </span>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-2">Review and Conflict Check</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        MGSO personnel verify gymnasium availability, resolve overlapping bookings, and finalize facility readiness for your event.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="#schedule" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1B3A6B] hover:text-blue-900 transition-colors">
                        Check live calendar
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="feat-card p-7 flex flex-col justify-between relative overflow-hidden">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-6">
                        <div class="step-num">03</div>
                        <span class="text-[0.7rem] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200/70 px-2.5 py-1 rounded-full">
                            Real-Time Sync
                        </span>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-2">Monitor &amp; Manage Updates</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Receive instant status updates for approvals, reschedules, or cancellations—plus manage schedule changes with clear reasons.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <button type="button" onclick="openAuthModal('register')" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 transition-colors">
                        Create organizer account
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>
