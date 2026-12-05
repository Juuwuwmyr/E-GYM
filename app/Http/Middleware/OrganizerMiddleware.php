<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('organizer_id')) {
            return redirect()->route('organizer.login')
                ->with('error', 'Please login to continue.');
        }

        // Verify user still exists, is active, and is an organizer
        $user = DB::table('users')
            ->where('id', session('organizer_id'))
            ->where('role', 'organizer')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();

        if (!$user) {
            session()->forget(['organizer_id', 'organizer_name', 'organizer_email']);
            return redirect()->route('organizer.login')
                ->with('error', 'Your session is invalid or your account has been deactivated.');
        }

        return $next($request);
    }
}
