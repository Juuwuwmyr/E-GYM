<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Organizer Login — MGSO-GymSched</title>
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
        html[data-theme="dark"] .text-slate-600, html[data-theme="dark"] .text-slate-700, html[data-theme="dark"] .text-slate-800{color:#D4D4D4 !important;}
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

    {{-- Card --}}
    <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/70" style="box-shadow:0 20px 50px rgba(15,34,64,0.14);">

        {{-- Segmented Tabs --}}
        <div class="px-6 pt-5">
            <div class="seg-wrap">
                <button id="tab-login" onclick="switchTab('login')" class="seg-btn active" type="button">
                    Sign In
                </button>
                <button id="tab-register" onclick="switchTab('register')" class="seg-btn" type="button">
                    Create Account
                </button>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('error'))
        <div class="mx-6 mt-4 bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
        @endif
        @if($errors->any())
        <div class="mx-6 mt-4 bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- Login Panel --}}
        <div id="panel-login" class="px-6 py-6">
            <form method="POST" action="{{ route('organizer.login.submit') }}" class="org-auth-form">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address</label>
                    <input type="email" name="email" placeholder="your@email.com" required
                           class="fi" value="{{ old('email') }}"/>
                </div>
                <div class="mb-5">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required class="fi"/>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl font-bold text-sm text-white transition-all shadow-sm flex items-center justify-center gap-2 org-auth-btn"
                        style="background:linear-gradient(135deg,#0f2240 0%,#1a3768 100%);">
                    <span class="org-btn-label">Sign In</span>
                    <span class="org-btn-spin hidden items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Signing in…</span>
                    </span>
                </button>
                <p class="text-center text-xs text-gray-400 mt-4">
                    No account?
                    <button type="button" onclick="switchTab('register')" class="font-semibold bg-transparent border-none cursor-pointer" style="color:#C6922A;">Register here</button>
                </p>
            </form>
        </div>

        {{-- Register Panel --}}
        <div id="panel-register" class="px-6 py-6 hidden">
            <form method="POST" action="{{ route('organizer.register') }}" class="org-auth-form">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">First Name <span class="text-red-400">*</span></label>
                        <input type="text" name="first_name" placeholder="Juan" required class="fi" value="{{ old('first_name') }}"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Last Name <span class="text-red-400">*</span></label>
                        <input type="text" name="last_name" placeholder="dela Cruz" required class="fi" value="{{ old('last_name') }}"/>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address <span class="text-red-400">*</span></label>
                    <input type="email" name="email" placeholder="your@email.com" required class="fi" value="{{ old('email') }}"/>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contact Number</label>
                    <input type="text" name="phone" placeholder="09XX-XXX-XXXX" class="fi" value="{{ old('phone') }}"/>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Organization / Office <span class="text-red-400">*</span></label>
                    <input type="text" name="organization" placeholder="e.g. Barangay Council" required class="fi" value="{{ old('organization') }}"/>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Position / Designation</label>
                    <input type="text" name="position" placeholder="e.g. Barangay Captain" class="fi" value="{{ old('position') }}"/>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password" placeholder="Min. 8 chars" required class="fi"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Confirm <span class="text-red-400">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="Repeat" required class="fi"/>
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl font-bold text-sm text-white transition-all shadow-sm flex items-center justify-center gap-2 org-auth-btn"
                        style="background:linear-gradient(135deg,#C6922A 0%,#a97920 100%);">
                    <span class="org-btn-label">Create Account</span>
                    <span class="org-btn-spin hidden items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Creating account…</span>
                    </span>
                </button>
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
document.querySelectorAll('.org-auth-form').forEach(function(form) {
    form.addEventListener('submit', function() {
        var btn = form.querySelector('.org-auth-btn');
        if (!btn) return;
        var lbl = btn.querySelector('.org-btn-label');
        var spn = btn.querySelector('.org-btn-spin');
        btn.disabled = true;
        btn.style.opacity = '0.85';
        btn.style.cursor = 'wait';
        if (lbl) lbl.classList.add('hidden');
        if (spn) { spn.classList.remove('hidden'); spn.classList.add('inline-flex'); }
    });
});
window.addEventListener('pageshow', function() {
    document.querySelectorAll('.org-auth-btn').forEach(function(btn) {
        btn.disabled = false;
        btn.style.opacity = '';
        btn.style.cursor = '';
        var lbl = btn.querySelector('.org-btn-label');
        var spn = btn.querySelector('.org-btn-spin');
        if (lbl) lbl.classList.remove('hidden');
        if (spn) { spn.classList.add('hidden'); spn.classList.remove('inline-flex'); }
    });
});
</script>
</body>
</html>
