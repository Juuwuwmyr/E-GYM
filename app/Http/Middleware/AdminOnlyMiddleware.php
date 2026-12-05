<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnlyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $role = session('admin_role');

        if (!isset($role) || $role !== 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Access denied. Administrator privileges are required.');
        }

        return $next($request);
    }
}
