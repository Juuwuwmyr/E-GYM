<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AuthValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in') && session('admin_id')) {
            session()->forget(['error', 'auth_tab']);

            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $validated = AuthValidation::validateLogin($request, 'login');
        $email = $validated['email'];

        $auth = AuthValidation::attemptAccountLookup($email, $validated['password'], ['admin']);
        if (!$auth['ok']) {
            if ($auth['reason'] !== 'inactive') {
                $this->logFailed($request, $email);
            }
            return back()
                ->withInput(['email' => $email])
                ->withErrors([$auth['field'] => $auth['message']]);
        }

        $user = $auth['user'];

        DB::table('users')->where('id', $user->id)->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $request->session()->forget(['organizer_id', 'organizer_name', 'organizer_email', 'organizer_settings']);
        $request->session()->put([
            'admin_logged_in' => true,
            'admin_id'        => (int) $user->id,
            'admin_name'      => $user->name,
            'admin_email'     => $user->email,
            'admin_role'      => $user->role,
        ]);
        $request->session()->save();
        \Illuminate\Support\Facades\RateLimiter::clear('login-throttle:' . $request->ip());
        $request->session()->put('last_activity_at', time());

        $this->log((int) $user->id, $user->name, $user->email, 'Login', 'Auth',
            "User {$user->name} logged in successfully.", 'info', $request);

        // Set persistent remember cookie so session survives browser close
        $payload = \App\Http\Middleware\RestoreSessionFromCookie::buildPayload($user);
        $ttl     = \App\Http\Middleware\RestoreSessionFromCookie::TTL_MINUTES;
        $secure  = $request->isSecure(); // false on localhost http, true on https

        return redirect()->route('admin.dashboard')
            ->with('success', 'Login successful. Welcome back!')
            ->cookie(\App\Http\Middleware\RestoreSessionFromCookie::ADMIN_COOKIE, $payload, $ttl, '/', null, $secure, true, false, 'lax');
    }

    public function logout(Request $request)
    {
        $adminId = session('admin_id');
        if (isset($adminId) && is_numeric($adminId)) {
            $user = DB::table('users')->where('id', (int) $adminId)->first();
            if (isset($user)) {
                $this->log((int) $user->id, $user->name, $user->email, 'Logout', 'Auth',
                    "User {$user->name} logged out.", 'info', $request);
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'You have been logged out successfully.')
            ->withoutCookie(\App\Http\Middleware\RestoreSessionFromCookie::ADMIN_COOKIE);
    }

    private function log(int $id, string $name, string $email, string $action,
                         string $module, string $description, string $type, Request $request): void
    {
        try {
            DB::table('activity_logs')->insert([
                'actor_type'  => 'admin',
                'actor_id'    => $id,
                'actor_name'  => $name,
                'actor_email' => $email,
                'action'      => $action,
                'module'      => $module,
                'description' => $description,
                'ip_address'  => $request->ip(),
                'user_agent'  => substr((string) $request->userAgent(), 0, 500),
                'log_type'    => $type,
                'created_at'  => now(),
            ]);
        } catch (\Throwable) {}
    }

    private function logFailed(Request $request, string $email): void
    {
        try {
            DB::table('activity_logs')->insert([
                'actor_type'  => 'admin',
                'actor_id'    => null,
                'actor_name'  => 'Unknown',
                'actor_email' => substr($email, 0, 255),
                'action'      => 'Failed Login',
                'module'      => 'Auth',
                'description' => "Failed login attempt for: {$email}",
                'ip_address'  => $request->ip(),
                'user_agent'  => substr((string) $request->userAgent(), 0, 500),
                'log_type'    => 'danger',
                'created_at'  => now(),
            ]);
        } catch (\Throwable) {}
    }
}
