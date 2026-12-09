<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Organizer Login — MGSO-GymSched</title>
    @include('partials.pwa-head')
    <script>(function(){try{if(localStorage.getItem('mgso_theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent;}
        body{font-family:'Inter',sans-serif;background:linear-gradient(160deg,#0f2240 0%,#16305a 52%,#F4F6FA 52%,#F4F6FA 100%);min-height:100vh;min-height:100dvh;display:flex;align-items:center;justify-content:center;}
        .fi{width:100%;border:1px solid #E2E8F0;border-radius:.625rem;padding:.62rem .85rem;font-size:.875rem;font-family:'Inter',sans-serif;outline:none;transition:border-color .15s,box-shadow .15s,background .15s;color:#1E293B;background:#F8FAFC;}
        .fi:focus{background:#fff;border-color:#0f2240;box-shadow:0 0 0 3px rgba(15,34,64,0.08);}
        .seg-wrap{display:flex;background:#F1F5F9;border-radius:.75rem;padding:.25rem;gap:.25rem;}
        .seg-btn{flex:1;padding:.55rem .75rem;border-radius:.55rem;font-size:.8125rem;font-weight:600;border:none;cursor:pointer;background:transparent;color:#64748B;transition:all .15s;font-family:'Inter',sans-serif;}
        .seg-btn.active{background:#fff;color:#0f2240;font-weight:700;box-shadow:0 2px 8px rgba(15,34,64,.08);}
        html[data-theme="dark"] body{background:linear-gradient(160deg,#1F1F1F 0%,#1F1F1F 52%,#181818 52%,#181818 100%);color:#ECECEC;}
        html[data-theme="dark"] .bg-white{background:#212121 !important;border-color:#2F2F2F !important;}
        html[data-theme="dark"] .seg-wrap{background:#2A2A2A;}
        html[data-theme="dark"] .seg-btn{color:#9E9E9E;}
        html[data-theme="dark"] .seg-btn.active{background:#161616;color:#F5F5F5;}
        html[data-theme="dark"] .fi{background:#161616;border-color:#353535;color:#F2F2F2;}
html[data-theme="dark"] .fi.auth-input-invalid{border-color:#EF4444 !important;}
        html[data-theme="dark"] .text-slate-600, html[data-theme="dark"] .text-slate-700, html[data-theme="dark"] .text-slate-800{color:#D4D4D4 !important;}
        .or-divider{display:flex;align-items:center;gap:.75rem;margin:1.15rem 0 .85rem;}
        .or-divider:before,.or-divider:after{content:"";flex:1;height:1px;background:#E2E8F0;}
        .or-divider span{font-size:.66rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#94A3B8;white-space:nowrap;}
        .btn-google{width:100%;display:flex;align-items:center;justify-content:center;gap:.6rem;background:#fff;border:1.5px solid #E2E8F0;border-radius:.75rem;padding:.72rem;font-size:.85rem;font-weight:600;color:#374151;text-decoration:none;font-family:'Inter',sans-serif;transition:background .15s,border-color .15s;}
        .btn-google:hover{background:#F8FAFC;border-color:#CBD5E1;}
        html[data-theme="dark"] .or-divider:before,html[data-theme="dark"] .or-divider:after{background:#353535;}
        html[data-theme="dark"] .or-divider span{color:#9E9E9E;}
        html[data-theme="dark"] .btn-google{background:#161616;border-color:#353535;color:#ECECEC;}
        html[data-theme="dark"] .btn-google:hover{background:#222;border-color:#444;}
    </style>
</head>
<body>
<div class="w-full max-w-md mx-auto px-4 py-8">

    {{-- Logo --}}
    <div class="text-center mb-6">
        <div class="w-16 h-16 mx-auto rounded-2xl p-1.5 mb-3 flex items-center justify-center" style="background:rgba(255,255,255,.12);border:1.5px solid rgba(198,146,42,.8);backdrop-filter:blur(8px);">
            <img src="{{ asset('images/logo.png') }}" class="w-full h-full rounded-xl object-contain" alt="Logo"/>
        </div>
        <div class="text-lg font-extrabold text-white tracking-tight">MGSO-GymSched</div>
        <div class="text-[0.68rem] uppercase tracking-widest mt-0.5 font-semibold" style="color:#FCD34D;">Organizer App</div>
    </div>

    @php
        $activeTab = (session('auth_tab') === 'register' || old('_auth_form') === 'register' || $errors->hasAny(['first_name', 'last_name', 'organization', 'password_confirmation', 'phone', 'position', 'terms'])) ? 'register' : 'login';
    @endphp

    {{-- Card --}}
    <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/70" style="box-shadow:0 20px 50px rgba(15,34,64,0.14);">

        {{-- Segmented Tabs --}}
        <div class="px-6 pt-5">
            <div class="seg-wrap">
                <button id="tab-login" onclick="switchTab('login')" class="seg-btn {{ $activeTab === 'login' ? 'active' : '' }}" type="button">
                    Sign In
                </button>
                <button id="tab-register" onclick="switchTab('register')" class="seg-btn {{ $activeTab === 'register' ? 'active' : '' }}" type="button">
                    Create Account
                </button>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
        <div class="mx-6 mt-4 bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-3 text-sm text-emerald-700 font-medium">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="mx-6 mt-4 bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700 font-medium">
            {{ session('error') }}
        </div>
        @endif
        @if($errors->any())
        <div class="mx-6 mt-4 bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700 font-medium">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- Login Panel --}}
        <div id="panel-login" class="px-6 py-6 {{ $activeTab === 'register' ? 'hidden' : '' }}">
            <form method="POST" action="{{ route('organizer.login.submit') }}" class="org-auth-form" data-auth-validate="login" novalidate>
                @csrf
                <input type="hidden" name="_auth_form" value="login"/>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address</label>
                    <input type="email" name="email" placeholder="your@email.com" required autocomplete="email"
                           class="fi {{ $activeTab === 'login' && $errors->has('email') ? 'auth-input-invalid' : '' }}"
                           value="{{ $activeTab === 'login' ? old('email') : '' }}"/>
                    <p class="auth-field-error {{ $activeTab === 'login' && $errors->has('email') ? 'is-visible' : '' }}" data-error-for="email">@if($activeTab === 'login' && $errors->has('email')){{ $errors->first('email') }}@endif</p>
                </div>
                <div class="mb-5">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password</label>
                    <div class="auth-pwd-wrap">
                        <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password"
                               class="fi {{ $activeTab === 'login' && $errors->has('password') ? 'auth-input-invalid' : '' }}"/>
                        <button type="button" class="auth-eye-btn" data-auth-toggle-pwd title="Show/hide password" aria-label="Show or hide password">
                            <svg data-eye-open width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg data-eye-close class="hidden" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                    <p class="auth-field-error {{ $activeTab === 'login' && $errors->has('password') ? 'is-visible' : '' }}" data-error-for="password">@if($activeTab === 'login' && $errors->has('password')){{ $errors->first('password') }}@endif</p>
                </div>
                <button type="submit" data-auth-submit class="w-full py-3 rounded-xl font-bold text-sm text-white transition-all shadow-sm flex items-center justify-center gap-2 org-auth-btn"
                        style="background:linear-gradient(135deg,#0f2240 0%,#1a3768 100%);">
                    <span data-auth-btn-label>Sign In</span>
                    <span data-auth-btn-spin class="hidden items-center justify-center gap-2" style="display:none;">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Signing in…</span>
                    </span>
                </button>
                @include('partials.google-auth')
                <p class="text-center text-xs text-gray-400 mt-4">
                    No account?
                    <button type="button" onclick="switchTab('register')" class="font-semibold bg-transparent border-none cursor-pointer" style="color:#C6922A;">Register here</button>
                </p>
            </form>
        </div>

        {{-- Register Panel --}}
        <div id="panel-register" class="px-6 py-6 {{ $activeTab === 'register' ? '' : 'hidden' }}">
            <form method="POST" action="{{ route('organizer.register') }}" class="org-auth-form" data-auth-validate="register" novalidate>
                @csrf
                <input type="hidden" name="_auth_form" value="register"/>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">First Name <span class="text-red-400">*</span></label>
                        <input type="text" name="first_name" placeholder="Juan" required autocomplete="given-name"
                               class="fi {{ $activeTab === 'register' && $errors->has('first_name') ? 'auth-input-invalid' : '' }}"
                               value="{{ $activeTab === 'register' ? old('first_name') : '' }}"/>
                        <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('first_name') ? 'is-visible' : '' }}" data-error-for="first_name">@if($activeTab === 'register' && $errors->has('first_name')){{ $errors->first('first_name') }}@endif</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Last Name <span class="text-red-400">*</span></label>
                        <input type="text" name="last_name" placeholder="dela Cruz" required autocomplete="family-name"
                               class="fi {{ $activeTab === 'register' && $errors->has('last_name') ? 'auth-input-invalid' : '' }}"
                               value="{{ $activeTab === 'register' ? old('last_name') : '' }}"/>
                        <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('last_name') ? 'is-visible' : '' }}" data-error-for="last_name">@if($activeTab === 'register' && $errors->has('last_name')){{ $errors->first('last_name') }}@endif</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address <span class="text-red-400">*</span></label>
                    <input type="email" name="email" placeholder="your@email.com" required autocomplete="email"
                           class="fi {{ $activeTab === 'register' && $errors->has('email') ? 'auth-input-invalid' : '' }}"
                           value="{{ $activeTab === 'register' ? old('email') : '' }}"/>
                    <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('email') ? 'is-visible' : '' }}" data-error-for="email">@if($activeTab === 'register' && $errors->has('email')){{ $errors->first('email') }}@endif</p>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contact Number</label>
                    <input type="text" name="phone" placeholder="09XX-XXX-XXXX" autocomplete="tel"
                           class="fi {{ $activeTab === 'register' && $errors->has('phone') ? 'auth-input-invalid' : '' }}"
                           value="{{ $activeTab === 'register' ? old('phone') : '' }}"/>
                    <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('phone') ? 'is-visible' : '' }}" data-error-for="phone">@if($activeTab === 'register' && $errors->has('phone')){{ $errors->first('phone') }}@endif</p>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Organization / Office <span class="text-red-400">*</span></label>
                    <input type="text" name="organization" placeholder="e.g. Barangay Council" required autocomplete="organization"
                           class="fi {{ $activeTab === 'register' && $errors->has('organization') ? 'auth-input-invalid' : '' }}"
                           value="{{ $activeTab === 'register' ? old('organization') : '' }}"/>
                    <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('organization') ? 'is-visible' : '' }}" data-error-for="organization">@if($activeTab === 'register' && $errors->has('organization')){{ $errors->first('organization') }}@endif</p>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Position / Designation</label>
                    <input type="text" name="position" placeholder="e.g. Barangay Captain"
                           class="fi {{ $activeTab === 'register' && $errors->has('position') ? 'auth-input-invalid' : '' }}"
                           value="{{ $activeTab === 'register' ? old('position') : '' }}"/>
                    <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('position') ? 'is-visible' : '' }}" data-error-for="position">@if($activeTab === 'register' && $errors->has('position')){{ $errors->first('position') }}@endif</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-2">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password <span class="text-red-400">*</span></label>
                        <div class="auth-pwd-wrap">
                            <input type="password" name="password" placeholder="Min. 8 chars" required autocomplete="new-password"
                                   class="fi {{ $activeTab === 'register' && $errors->has('password') ? 'auth-input-invalid' : '' }}"/>
                            <button type="button" class="auth-eye-btn" data-auth-toggle-pwd title="Show/hide password" aria-label="Show or hide password">
                                <svg data-eye-open width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg data-eye-close class="hidden" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('password') ? 'is-visible' : '' }}" data-error-for="password">@if($activeTab === 'register' && $errors->has('password')){{ $errors->first('password') }}@endif</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Confirm <span class="text-red-400">*</span></label>
                        <div class="auth-pwd-wrap">
                            <input type="password" name="password_confirmation" placeholder="Repeat password" required autocomplete="new-password"
                                   class="fi {{ $activeTab === 'register' && $errors->has('password_confirmation') ? 'auth-input-invalid' : '' }}"/>
                            <button type="button" class="auth-eye-btn" data-auth-toggle-pwd title="Show/hide password" aria-label="Show or hide password">
                                <svg data-eye-open width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg data-eye-close class="hidden" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        <p class="auth-match-hint" data-pwd-match></p>
                        <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('password_confirmation') ? 'is-visible' : '' }}" data-error-for="password_confirmation">@if($activeTab === 'register' && $errors->has('password_confirmation')){{ $errors->first('password_confirmation') }}@endif</p>
                    </div>
                </div>
                <div class="auth-pwd-rules mb-3" data-pwd-rules>
                    <span class="auth-rule-chip" data-rule="len">8+ chars</span>
                    <span class="auth-rule-chip" data-rule="upper">Uppercase</span>
                    <span class="auth-rule-chip" data-rule="lower">Lowercase</span>
                    <span class="auth-rule-chip" data-rule="num">Number</span>
                </div>
                <div class="mb-5">
                    <div class="flex items-start gap-2">
                        <input type="checkbox" id="org_terms" name="terms" value="1" class="mt-0.5 rounded flex-shrink-0" style="accent-color:#0f2240;" {{ $activeTab === 'register' && old('terms') ? 'checked' : '' }} required/>
                        <label for="org_terms" class="text-xs text-gray-500 leading-relaxed">
                            I understand that event requests are subject to MGSO schedule verification and approval.
                        </label>
                    </div>
                    <p class="auth-field-error {{ $activeTab === 'register' && $errors->has('terms') ? 'is-visible' : '' }}" data-error-for="terms">@if($activeTab === 'register' && $errors->has('terms')){{ $errors->first('terms') }}@endif</p>
                </div>
                <button type="submit" data-auth-submit class="w-full py-3 rounded-xl font-bold text-sm text-white transition-all shadow-sm flex items-center justify-center gap-2 org-auth-btn"
                        style="background:linear-gradient(135deg,#C6922A 0%,#a97920 100%);">
                    <span data-auth-btn-label>Create Account</span>
                    <span data-auth-btn-spin class="hidden items-center justify-center gap-2" style="display:none;">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Creating account…</span>
                    </span>
                </button>
                @include('partials.google-auth')
                <p class="text-center text-xs text-gray-400 mt-4">
                    Already have an account?
                    <button type="button" onclick="switchTab('login')" class="font-semibold bg-transparent border-none cursor-pointer" style="color:#0f2240;">Sign in here</button>
                </p>
            </form>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 mt-5">
        <a href="{{ route('home') }}" class="hover:text-gray-600 transition-colors">← Back to Home</a>
    </p>
</div>

<script>
function switchTab(tab) {
    var isLogin = tab === 'login';
    document.getElementById('panel-login').classList.toggle('hidden', !isLogin);
    document.getElementById('panel-register').classList.toggle('hidden', isLogin);
    document.getElementById('tab-login').classList.toggle('active', isLogin);
    document.getElementById('tab-register').classList.toggle('active', !isLogin);
}
</script>
@include('partials.auth-client-validation')
@include('partials.pwa-scripts', ['pwaRole' => 'guest'])
</body>
</html>
