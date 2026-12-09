<?php

namespace App\Http\Middleware;

use App\Support\SystemSettings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class LoginThrottle
{
    public function handle(Request $request, Closure $next, string $tab = 'login')
    {
        $sys   = SystemSettings::all();
        $max   = max(1, (int) ($sys['max_login_attempts'] ?? 5));
        $decay = max(1, (int) ($sys['lockout_duration'] ?? 15)) * 60;
        $key   = 'login-throttle:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, $max)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));
            $msg     = "Too many login attempts. Please try again in {$minutes} minute(s).";

            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 429);
            }

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', $msg)
                ->with('auth_tab', $tab);
        }

        RateLimiter::hit($key, $decay);

        return $next($request);
    }
}
