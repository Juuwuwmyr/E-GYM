<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Admin Login — MGSO-GymSched</title>
@include('partials.pwa-head')
<script>(function(){try{if(localStorage.getItem('mgso_theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Inter',sans-serif;background:#0a1628;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem;}
.card{background:#fff;border-radius:1rem;width:100%;max-width:420px;overflow:hidden;box-shadow:0 32px 80px rgba(0,0,0,0.4);}
.inp-wrap{display:flex;align-items:center;gap:.5rem;border:1.5px solid #E2E8F0;border-radius:.5rem;padding:.625rem .875rem;transition:border .15s,box-shadow .15s;background:#fff;}
.inp-wrap:focus-within{border-color:#0f2240;box-shadow:0 0 0 3px rgba(15,34,64,.08);}
.inp-wrap.error{border-color:#EF4444;}
.inp-wrap input{flex:1;border:none;outline:none;font-size:.875rem;font-family:'Inter',sans-serif;color:#1E293B;background:transparent;}
.inp-wrap svg{width:15px;height:15px;color:#94A3B8;flex-shrink:0;}
.lbl{display:block;font-size:.78rem;font-weight:600;color:#374151;margin-bottom:.4rem;}
.err-msg{font-size:.72rem;color:#EF4444;margin-top:.3rem;display:flex;align-items:center;gap:.25rem;}
.btn-submit{width:100%;background:#0f2240;color:#fff;border:none;border-radius:.5rem;padding:.75rem;font-size:.875rem;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;transition:background .15s;}
.btn-submit:hover{background:#0a1a30;}
.btn-submit:disabled{background:#94A3B8;cursor:not-allowed;}
.or-divider{display:flex;align-items:center;gap:.75rem;margin:1.25rem 0 .9rem;color:#94A3B8;font-size:.66rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase;}
.or-divider:before,.or-divider:after{content:"";flex:1;height:1px;background:#E2E8F0;}
.btn-google{width:100%;display:flex;align-items:center;justify-content:center;gap:.6rem;background:#fff;border:1.5px solid #E2E8F0;border-radius:.5rem;padding:.7rem;font-size:.85rem;font-weight:600;color:#374151;text-decoration:none;font-family:'Inter',sans-serif;transition:background .15s,border-color .15s;}
.btn-google:hover{background:#F8FAFC;border-color:#CBD5E1;}
.alert-err{background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;border-radius:.5rem;padding:.75rem 1rem;font-size:.8125rem;font-weight:500;margin-bottom:1.25rem;display:flex;align-items:flex-start;gap:.5rem;}
.alert-ok{background:#F0FDF4;border:1px solid #BBF7D0;color:#15803D;border-radius:.5rem;padding:.75rem 1rem;font-size:.8125rem;font-weight:500;margin-bottom:1.25rem;display:flex;align-items:flex-start;gap:.5rem;}
html[data-theme="dark"] body{background:#181818;}
html[data-theme="dark"] .card{background:#212121;border:1px solid #2F2F2F;}
html[data-theme="dark"] .card > div:first-child{background:#1B1B1B !important;border-bottom:1px solid #2E2E2E;}
html[data-theme="dark"] .lbl{color:#D4D4D4;}
html[data-theme="dark"] .inp-wrap{background:#161616;border-color:#353535;}
html[data-theme="dark"] .inp-wrap.auth-input-invalid, html[data-theme="dark"] .inp-wrap.error{border-color:#EF4444 !important;}
html[data-theme="dark"] .inp-wrap input{color:#F2F2F2;}
html[data-theme="dark"] h2[style*="color:#0f2240"]{color:#F5F5F5 !important;}
html[data-theme="dark"] .btn-submit{background:#0E70C0;}
html[data-theme="dark"] .btn-submit:hover{background:#1580D8;}
html[data-theme="dark"] .btn-google{background:#161616;border-color:#353535;color:#ECECEC;}
html[data-theme="dark"] .btn-google:hover{background:#222;border-color:#444;}
html[data-theme="dark"] .or-divider:before,html[data-theme="dark"] .or-divider:after{background:#353535;}
</style>
</head>
<body>

<div class="card">

    {{-- Top banner --}}
    <div style="background:linear-gradient(135deg,#0f2240 0%,#1a3a6b 100%);padding:2rem;text-align:center;">
        <div style="width:52px;height:52px;border-radius:50%;background:rgba(198,146,42,.18);border:2px solid #C6922A;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#C6922A" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/>
            </svg>
        </div>
        <p style="font-size:1.1rem;font-weight:800;color:#fff;letter-spacing:-.01em;">MGSO-GymSched</p>
        <p style="font-size:.72rem;color:rgba(255,255,255,.45);margin-top:.3rem;font-weight:500;text-transform:uppercase;letter-spacing:.08em;">Admin Portal</p>
        <p style="font-size:.75rem;color:rgba(255,255,255,.35);margin-top:.25rem;">Municipal General Services Office</p>
    </div>

    {{-- Form --}}
    <div style="padding:1.75rem 2rem 2rem;">

        <h2 style="font-size:1.1rem;font-weight:800;color:#0f2240;margin-bottom:.2rem;">Sign In</h2>
        <p style="font-size:.78rem;color:#94A3B8;margin-bottom:1.5rem;">Enter your admin credentials to access the system.</p>

        {{-- Session alerts --}}
        @if(session('error'))
        <div class="alert-err">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c.866 1.5-.217 3.374-1.948 3.374H4.645c-1.73 0-2.813-1.874-1.948-3.374L10.051 3.378c.866-1.5 3.032-1.5 3.898 0l7.354 12.748zM12 15.75h.007v.008H12v-.008z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @if(session('success'))
        <div class="alert-ok">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Validation summary --}}
        @if($errors->any())
        <div class="alert-err">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c.866 1.5-.217 3.374-1.948 3.374H4.645c-1.73 0-2.813-1.874-1.948-3.374L10.051 3.378c.866-1.5 3.032-1.5 3.898 0l7.354 12.748zM12 15.75h.007v.008H12v-.008z"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" id="loginForm" data-auth-validate="login" novalidate>
            @csrf

            {{-- Email --}}
            <div style="margin-bottom:1rem;">
                <label class="lbl" for="email">Email Address</label>
                <div class="inp-wrap {{ $errors->has('email') ? 'error auth-input-invalid' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    <input type="email" name="email" id="email"
                           placeholder="admin@mgso.gov.ph"
                           value="{{ old('email') }}"
                           required autofocus autocomplete="email"/>
                </div>
                <p class="auth-field-error @error('email') is-visible @enderror" data-error-for="email">@error('email'){{ $message }}@enderror</p>
            </div>

            {{-- Password --}}
            <div style="margin-bottom:1.5rem;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.4rem;">
                    <label class="lbl" for="password" style="margin-bottom:0;">Password</label>
                </div>
                <div class="inp-wrap {{ $errors->has('password') ? 'error auth-input-invalid' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    <input type="password" name="password" id="password"
                           placeholder="••••••••"
                           required autocomplete="current-password"/>
                    <button type="button" data-auth-toggle-pwd style="background:none;border:none;cursor:pointer;padding:0;line-height:0;" title="Show/hide password">
                        <svg data-eye-open width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg data-eye-close class="hidden" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
                <p class="auth-field-error @error('password') is-visible @enderror" data-error-for="password">@error('password'){{ $message }}@enderror</p>
            </div>

            {{-- Remember me --}}
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.5rem;">
                <input type="checkbox" name="remember" id="remember"
                       style="width:14px;height:14px;accent-color:#0f2240;cursor:pointer;"
                       {{ old('remember') ? 'checked' : '' }}/>
                <label for="remember" style="font-size:.8rem;color:#64748B;cursor:pointer;">Keep me signed in</label>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn" data-auth-submit>
                <span data-auth-btn-label>Sign In to Admin Panel</span>
                <span data-auth-btn-spin class="hidden" style="display:none;align-items:center;justify-content:center;gap:.5rem;">
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span>Signing in…</span>
                </span>
            </button>
        </form>

        @if(\App\Http\Controllers\Auth\GoogleController::configured())
        <div class="or-divider">or</div>
        <a href="{{ route('auth.google.redirect') }}" class="btn-google">
            <svg width="17" height="17" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303C33.654 32.657 29.223 36 24 36c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/><path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/><path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0124 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/><path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 01-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/></svg>
            Continue with Google
        </a>
        @endif

        {{-- Default credentials hint --}}
        <div style="margin-top:1.5rem;padding:.875rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:.5rem;">
            <p style="font-size:.68rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.5rem;">Default Credentials</p>
            <div style="display:flex;flex-direction:column;gap:.35rem;">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.75rem;font-weight:600;color:#374151;">Admin</span>
                    <code style="font-size:.72rem;color:#0f2240;background:#EFF6FF;padding:.15rem .4rem;border-radius:.25rem;">admin@mgso.gov.ph / Admin@2026</code>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.75rem;font-weight:600;color:#374151;">Staff</span>
                    <code style="font-size:.72rem;color:#0f2240;background:#EFF6FF;padding:.15rem .4rem;border-radius:.25rem;">staff@mgso.gov.ph / Staff@2026</code>
                </div>
            </div>
            <p style="font-size:.68rem;color:#EF4444;margin-top:.5rem;">⚠ Remove this hint in production.</p>
        </div>

        <div style="text-align:center;margin-top:1.25rem;">
            <a href="{{ url('/') }}" style="font-size:.78rem;color:#94A3B8;text-decoration:none;font-weight:500;">← Back to public website</a>
        </div>
    </div>
</div>

@include('partials.auth-client-validation')
@include('partials.pwa-scripts', ['pwaRole' => 'guest'])
</body>
</html>
