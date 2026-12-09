<?php

namespace App\Http\Middleware;

use App\Support\SystemSettings;
use Closure;
use Illuminate\Http\Request;

class SessionTimeout
{
    public function handle(Request $request, Closure $next)
    {
        $timeout = max(1, (int) (SystemSettings::all()['session_timeout'] ?? 30));
        $last    = $request->session()->get('last_activity_at');

        if ($last !== null && (time() - (int) $last) > $timeout * 60) {
            $isOrganizer = session('organizer_id') !== null;

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route($isOrganizer ? 'organizer.login' : 'admin.login')
                ->with('error', "Session expired after {$timeout} minutes of inactivity. Please sign in again.");
        }

        $request->session()->put('last_activity_at', time());

        return $next($request);
    }
}
