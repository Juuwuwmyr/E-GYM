<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminLoggedIn = session('admin_logged_in');
        $adminId       = session('admin_id');

        if (!isset($adminLoggedIn, $adminId) || !$adminLoggedIn || !is_numeric($adminId)) {
            return redirect()->route('admin.login')
                ->with('error', 'You must be logged in to access the admin panel.');
        }

        // Verify user still exists, is active, and is admin/staff
        $user = DB::table('users')
            ->where('id', (int) $adminId)
            ->whereIn('role', ['admin', 'staff'])
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            session()->invalidate();
            session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('error', 'Your session is invalid or your account has been deactivated.');
        }

        // Keep session role synced with verified DB role to prevent session tampering
        if (session('admin_role') !== $user->role) {
            session(['admin_role' => $user->role]);
        }

        view()->share('authAdmin', $user);

        $response = $next($request);

        // Prevent sensitive admin pages from being cached by browser back button
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
