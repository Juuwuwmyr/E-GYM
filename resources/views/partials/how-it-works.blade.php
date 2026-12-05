{{-- How It Works --}}
<section id="how-it-works" class="section-gap bg-gray-50 border-b border-gray-100">
    <div class="container-lg">

        <div class="text-center max-w-2xl mx-auto mb-12">
            <div class="label-tag mb-2">Process</div>
            <h2 class="section-title">How the System Works</h2>
            <div class="gold-line mx-auto mt-3"></div>
            <p class="section-desc mt-4">A straightforward three-step process for requesting and managing gymnasium events through MGSO-GymSched.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Step 1 --}}
            <div class="bg-white rounded-xl border border-gray-200 p-7" style="box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <div class="flex items-center gap-3 mb-5">
                    <div class="step-num">1</div>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Submit an Event Request</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Organizers submit their event details, purpose, preferred date, time, and other required information through the online request form.</p>
                <a href="{{ url('/login') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 mt-4 hover:text-amber-700 transition-colors">
                    Start a request
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            {{-- Step 2 --}}
            <div class="bg-white rounded-xl border border-gray-200 p-7" style="box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <div class="flex items-center gap-3 mb-5">
                    <div class="step-num">2</div>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Review and Processing</h3>
                <p class="text-sm text-gray-500 leading-relaxed">MGSO personnel review the request and check the gymnasium schedule for availability and possible conflicts before making a decision.</p>
            </div>

            {{-- Step 3 --}}
            <div class="bg-white rounded-xl border border-gray-200 p-7" style="box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <div class="flex items-center gap-3 mb-5">
                    <div class="step-num">3</div>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-green-50 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Monitor Request Status</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Organizers can monitor their requests and receive notifications regarding approval, rejection, cancellation, or rescheduling.</p>
            </div>

        </div>
    </div>
</section>
