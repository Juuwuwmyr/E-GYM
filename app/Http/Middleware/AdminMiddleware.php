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
        if (!session('admin_logged_in') || !session('admin_id')) {
            return redirect()->route('admin.login')
                ->with('error', 'You must be logged in to access the admin panel.');
        }

        // Verify user still exists, is active, and is admin/staff
        $user = DB::table('users')
            ->where('id', session('admin_id'))
            ->whereIn('role', ['admin', 'staff'])
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();

        if (!$user) {
            session()->flush();
            return redirect()->route('admin.login')
                ->with('error', 'Your session is invalid or your account has been deactivated.');
        }

        // Share with all views
        view()->share('authAdmin', $user);

        return $next($request);
    }
}
