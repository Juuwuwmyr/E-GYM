<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class OrganizerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $organizerId = session('organizer_id');

        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')
                ->with('error', 'Please login to continue.');
        }

        // Verify user still exists, is active, and is an organizer
        $user = DB::table('users')
            ->where('id', (int) $organizerId)
            ->where('role', 'organizer')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            session()->forget(['organizer_id', 'organizer_name', 'organizer_email', 'organizer_settings']);

            return redirect()->route('organizer.login')
                ->with('error', 'Your session is invalid or your account has been deactivated.');
        }

        view()->share('authOrganizer', $user);

        $response = $next($request);

        // Prevent sensitive portal pages from being cached in browser history
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
