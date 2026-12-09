{{-- Final CTA --}}
<section id="cta" class="section-gap bg-[#F8FAFC]">
    <div class="container-lg">
        <div class="relative overflow-hidden rounded-3xl px-6 py-12 sm:px-12 sm:py-14 text-center shadow-xl" style="background:linear-gradient(135deg,#091426 0%,#12284d 55%,#1B3A6B 100%);">
            <div class="pointer-events-none absolute -top-24 -left-16 w-64 h-64 rounded-full bg-amber-500/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-16 w-72 h-72 rounded-full bg-blue-400/15 blur-3xl"></div>

            <div class="relative z-10 max-w-2xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-amber-300 text-xs font-bold uppercase tracking-wider mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    Ready to Book
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight mb-4">
                    Need to Reserve {{ $settings['facility_name'] ?? 'Mena G. Valencia Gymnasium' }}?
                </h2>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-8">
                    Submit your event request through MGSO-GymSched and track approvals, schedule updates, and notices from one place.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-3">
                    <button type="button" onclick="openAuthModal('login')" class="btn-gold cta-mobile-full">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                        Request Gymnasium Use
                    </button>
                    <a href="{{ url('/#how-it-works') }}" class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-white/90 hover:text-white transition-colors px-5 py-3 rounded-xl border border-white/20 bg-white/5 hover:bg-white/10 cta-mobile-full">
                        How It Works
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
