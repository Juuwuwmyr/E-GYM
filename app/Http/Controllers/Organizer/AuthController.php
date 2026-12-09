<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\AuthValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in') && session('admin_id')) {
            session()->forget(['error', 'auth_tab']);

            return redirect()->route('admin.dashboard');
        }

        if (session('organizer_id')) {
            session()->forget(['error', 'auth_tab']);

            return redirect()->route('organizer.dashboard');
        }

        return view('organizer.auth.login');
    }

    public function login(Request $request)
    {
        $validated = AuthValidation::validateLogin($request, 'login');
        $email = $validated['email'];

        $auth = AuthValidation::attemptAccountLookup($email, $validated['password']);
        if (!$auth['ok']) {
            return back()
                ->withInput(['email' => $email, '_auth_form' => 'login'])
                ->withErrors([$auth['field'] => $auth['message']])
                ->with('auth_tab', 'login');
        }

        $user = $auth['user'];
        $firstLogin = $user->last_login_at === null;
        $firstName = explode(' ', trim((string) $user->name))[0] ?: 'there';
        $greeting = $firstLogin ? "Welcome, {$firstName}!" : "Welcome back, {$firstName}!";

        \Illuminate\Support\Facades\RateLimiter::clear('login-throttle:' . $request->ip());
        $request->session()->put('last_activity_at', time());

        DB::table('users')->where('id', $user->id)->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        // Admin/staff -> redirect to admin panel
        if (isset($user->role) && in_array($user->role, ['admin', 'staff'], true)) {
            $request->session()->forget(['organizer_id', 'organizer_name', 'organizer_email', 'organizer_settings']);
            $request->session()->put([
                'admin_logged_in' => true,
                'admin_id'        => (int) $user->id,
                'admin_name'      => $user->name,
                'admin_email'     => $user->email,
                'admin_role'      => $user->role,
            ]);
            $request->session()->save();
            ActivityLogger::admin($request, 'Login', 'Authentication',
                'Signed in to the admin panel.', 'success');
            $payload = \App\Http\Middleware\RestoreSessionFromCookie::buildPayload($user);
            $ttl     = \App\Http\Middleware\RestoreSessionFromCookie::TTL_MINUTES;
            $secure  = $request->isSecure();
            return redirect()->route('admin.dashboard')
                ->with('success', $greeting)
                ->cookie(\App\Http\Middleware\RestoreSessionFromCookie::ADMIN_COOKIE, $payload, $ttl, '/', null, $secure, true, false, 'lax');
        }

        // Organizer
        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email', 'admin_role']);
        $request->session()->put([
            'organizer_id'    => (int) $user->id,
            'organizer_name'  => $user->name,
            'organizer_email' => $user->email,
            'organizer_phone' => $user->phone ?? '',
        ]);
        $request->session()->save();
        ActivityLogger::organizer($request, 'Login', 'Authentication',
            'Signed in to the organizer panel.', 'success');
        $payload = \App\Http\Middleware\RestoreSessionFromCookie::buildPayload($user);
        $ttl     = \App\Http\Middleware\RestoreSessionFromCookie::TTL_MINUTES;
        $secure  = $request->isSecure();
        return redirect()->route('organizer.dashboard')
            ->with('success', $greeting)
            ->cookie(\App\Http\Middleware\RestoreSessionFromCookie::ORGANIZER_COOKIE, $payload, $ttl, '/', null, $secure, true, false, 'lax');
    }

    public function register(Request $request)
    {
        $validated = AuthValidation::validateRegister($request);

        $name  = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
        $email = $validated['email'];
        $phone = isset($validated['phone']) && trim((string) $validated['phone']) !== ''
            ? trim((string) $validated['phone'])
            : null;

        $insertUser = [
            'name'       => $name,
            'email'      => $email,
            'password'   => Hash::make($validated['password']),
            'role'       => 'organizer',
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('users', 'phone')) {
            $insertUser['phone'] = $phone;
        }
        if (Schema::hasColumn('users', 'organization')) {
            $insertUser['organization'] = trim((string) ($validated['organization'] ?? '')) ?: null;
        }
        if (Schema::hasColumn('users', 'position')) {
            $insertUser['position'] = trim((string) ($validated['position'] ?? '')) ?: null;
        }
        if (Schema::hasColumn('users', 'password_set_at')) {
            $insertUser['password_set_at'] = now();
        }

        $id = DB::table('users')->insertGetId($insertUser);

        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email', 'admin_role']);
        $request->session()->put([
            'organizer_id'    => (int) $id,
            'organizer_name'  => $name,
            'organizer_email' => $email,
            'organizer_phone' => $phone ?? '',
        ]);
        $request->session()->save();

        // Fetch the newly created user to build the remember payload
        $newUser = DB::table('users')->where('id', $id)->first();

        ActivityLogger::organizer($request, 'Account Registered', 'Authentication',
            "Registered a new organizer account ({$email}).", 'success', 'User', (int) $id);

        $payload = $newUser
            ? \App\Http\Middleware\RestoreSessionFromCookie::buildPayload($newUser)
            : null;
        $ttl     = \App\Http\Middleware\RestoreSessionFromCookie::TTL_MINUTES;
        $secure  = $request->isSecure();

        $firstName = explode(' ', trim($name))[0] ?: 'Organizer';

        $response = redirect()->route('organizer.dashboard')
            ->with('success', "Account created successfully! Welcome, {$firstName}!");

        if ($payload) {
            $response->cookie(
                \App\Http\Middleware\RestoreSessionFromCookie::ORGANIZER_COOKIE,
                $payload, $ttl, '/', null, $secure, true, false, 'lax'
            );
        }

        return $response;
    }

    public function logout(Request $request)
    {
        ActivityLogger::admin($request, 'Logout', 'Authentication', 'Signed out of the admin panel.', 'info');
        ActivityLogger::organizer($request, 'Logout', 'Authentication', 'Signed out of the organizer panel.', 'info');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'You have been logged out.')
            ->withoutCookie(\App\Http\Middleware\RestoreSessionFromCookie::ADMIN_COOKIE)
            ->withoutCookie(\App\Http\Middleware\RestoreSessionFromCookie::ORGANIZER_COOKIE);
    }
}
