<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Organizer Login — MGSO-GymSched</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Inter',sans-serif;background:#F1F5F9;min-height:100vh;display:flex;align-items:center;justify-content:center;}
        .fi{width:100%;border:1px solid #E2E8F0;border-radius:.5rem;padding:.6rem .85rem;font-size:.875rem;font-family:'Inter',sans-serif;outline:none;transition:border-color .15s;color:#1E293B;}
        .fi:focus{border-color:#0f2240;box-shadow:0 0 0 3px rgba(15,34,64,0.08);}
    </style>
</head>
<body>
<div class="w-full max-w-md mx-auto px-4">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <img src="{{ asset('images/logo.png') }}" class="w-16 h-16 mx-auto rounded-full object-contain mb-3" alt="Logo"/>
        <div class="text-lg font-extrabold text-gray-900">MGSO-GymSched</div>
        <div class="text-xs text-gray-400 uppercase tracking-widest mt-0.5">Organizer Portal</div>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden" style="box-shadow:0 8px 40px rgba(0,0,0,0.10);">

        {{-- Tabs --}}
        <div class="flex border-b border-gray-100">
            <button id="tab-login" onclick="switchTab('login')"
                class="flex-1 py-3.5 text-sm font-700 border-b-2 transition-colors"
                style="font-weight:700;border-bottom-color:#0f2240;color:#0f2240;">
                Sign In
            </button>
            <button id="tab-register" onclick="switchTab('register')"
                class="flex-1 py-3.5 text-sm border-b-2 transition-colors"
                style="font-weight:600;border-bottom-color:transparent;color:#94A3B8;">
                Register
            </button>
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
            <form method="POST" action="{{ route('organizer.login.submit') }}">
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
                <button type="submit" class="w-full py-3 rounded-lg font-bold text-sm text-white transition-all"
                        style="background:#0f2240;"
                        onmouseover="this.style.background='#1a3a60'"
                        onmouseout="this.style.background='#0f2240'">
                    Sign In
                </button>
                <p class="text-center text-xs text-gray-400 mt-4">
                    No account?
                    <button type="button" onclick="switchTab('register')" class="font-semibold bg-transparent border-none cursor-pointer" style="color:#C6922A;">Register here</button>
                </p>
            </form>
        </div>

        {{-- Register Panel --}}
        <div id="panel-register" class="px-6 py-6 hidden">
            <form method="POST" action="{{ route('organizer.register') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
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
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password" placeholder="Min. 8 chars" required class="fi"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Confirm <span class="text-red-400">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="Repeat" required class="fi"/>
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-lg font-bold text-sm text-white transition-all"
                        style="background:#C6922A;"
                        onmouseover="this.style.background='#a97920'"
                        onmouseout="this.style.background='#C6922A'">
                    Create Account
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
    var tl = document.getElementById('tab-login');
    var tr = document.getElementById('tab-register');
    tl.style.borderBottomColor = isLogin ? '#0f2240' : 'transparent';
    tl.style.color             = isLogin ? '#0f2240' : '#94A3B8';
    tl.style.fontWeight        = isLogin ? '700' : '600';
    tr.style.borderBottomColor = !isLogin ? '#C6922A' : 'transparent';
    tr.style.color             = !isLogin ? '#C6922A' : '#94A3B8';
    tr.style.fontWeight        = !isLogin ? '700' : '600';
}
</script>
</body>
</html>
