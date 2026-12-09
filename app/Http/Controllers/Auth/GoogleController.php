<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\RestoreSessionFromCookie;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect(Request $request)
    {
        if (!self::configured()) {
            return back()->with('error', 'Google sign-in is not configured yet. Ask the administrator to add the Google OAuth keys.');
        }

        $referer = (string) $request->headers->get('referer');
        $host    = parse_url($referer, PHP_URL_HOST);
        $request->session()->put(
            'google_auth_back',
            $referer !== '' && $host === $request->getHost() ? $referer : route('home')
        );

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        if (!self::configured()) {
            return redirect()->route('home')
                ->with('error', 'Google sign-in is not configured yet. Ask the administrator to add the Google OAuth keys.');
        }

        if ($request->has('error')) {
            return $this->fail($request, 'Google sign-in was cancelled. Please try again.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Laravel\Socialite\Two\InvalidStateException) {
            return $this->fail($request, 'Google sign-in session expired. Please try again.');
        } catch (\Throwable) {
            return $this->fail($request, 'We could not complete Google sign-in. Please try again.');
        }

        $email = strtolower(trim((string) $googleUser->getEmail()));
        if ($email === '') {
            return $this->fail($request, 'Your Google account does not share an email address.');
        }

        if (data_get($googleUser->getRaw(), 'email_verified', true) === false) {
            return $this->fail($request, 'Your Google email address is not verified.');
        }

        $googleId = (string) $googleUser->getId();

        $user = DB::table('users')->where('google_id', $googleId)->first();
        $created = false;

        if (!isset($user)) {
            $existing = DB::table('users')->where('email', $email)->first();

            if (isset($existing) && $existing->deleted_at !== null) {
                return $this->fail($request, 'This account has been removed. Please contact MGSO.');
            }

            if (isset($existing)) {
                if (!$existing->is_active) {
                    return $this->fail($request, 'Your account is deactivated. Please contact MGSO.');
                }

                DB::table('users')->where('id', $existing->id)->update([
                    'google_id'  => $googleId,
                    'updated_at' => now(),
                ]);
                $user = $existing;
            } else {
                // First Google sign-in: create a verified organizer account.
                $id = DB::table('users')->insertGetId([
                    'name'       => trim((string) ($googleUser->getName() ?: Str::before($email, '@'))),
                    'email'      => $email,
                    'google_id'  => $googleId,
                    'password'   => Hash::make(Str::random(48)),
                    'role'       => 'organizer',
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $user = DB::table('users')->where('id', $id)->first();
                $created = true;
            }
        } elseif (!$user->is_active || $user->deleted_at !== null) {
            return $this->fail($request, 'Your account is not active. Please contact MGSO.');
        }

        return $this->login($request, $user, $created);
    }

    public static function configured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function login(Request $request, object $user, bool $created = false)
    {
        $isAdmin = in_array($user->role, ['admin', 'staff'], true);
        $firstLogin = $created || $user->last_login_at === null;
        $firstName = explode(' ', trim((string) $user->name))[0] ?: 'there';

        $request->session()->forget([
            'organizer_id', 'organizer_name', 'organizer_email', 'organizer_phone', 'organizer_settings',
            'admin_logged_in', 'admin_id', 'admin_name', 'admin_email', 'admin_role',
        ]);

        if ($isAdmin) {
            $request->session()->put([
                'admin_logged_in' => true,
                'admin_id'        => (int) $user->id,
                'admin_name'      => $user->name,
                'admin_email'     => $user->email,
                'admin_role'      => $user->role,
            ]);
        } else {
            $request->session()->put([
                'organizer_id'    => (int) $user->id,
                'organizer_name'  => $user->name,
                'organizer_email' => $user->email,
                'organizer_phone' => $user->phone ?? '',
            ]);
        }

        $request->session()->put('last_activity_at', time());
        $request->session()->forget('google_auth_back');

        $needsProfile = !$isAdmin && ($firstLogin || trim((string) ($user->phone ?? '')) === '');

        $request->session()->save();

        DB::table('users')->where('id', $user->id)->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        RateLimiter::clear('login-throttle:' . $request->ip());

        if ($isAdmin) {
            ActivityLogger::admin($request, 'Login', 'Authentication', 'Signed in with Google.', 'success');
        } else {
            ActivityLogger::organizer($request, 'Login', 'Authentication', 'Signed in with Google.', 'success');
        }

        $payload = RestoreSessionFromCookie::buildPayload($user);
        $cookie  = $isAdmin ? RestoreSessionFromCookie::ADMIN_COOKIE : RestoreSessionFromCookie::ORGANIZER_COOKIE;
        $secure  = $request->isSecure();

        $message = $firstLogin
            ? ($isAdmin
                ? "Welcome, {$firstName}!"
                : "Welcome, {$firstName}! Please complete your details and set a password in My Profile.")
            : "Signed in with Google. Welcome back, {$firstName}!";

        $response = redirect()
            ->route($isAdmin ? 'admin.dashboard' : 'organizer.dashboard')
            ->with('success', $message)
            ->cookie($cookie, $payload, RestoreSessionFromCookie::TTL_MINUTES, '/', null, $secure, true, false, 'lax');

        if ($needsProfile) {
            $response->with('open_profile_panel', true);
        }

        return $response;
    }

    private function fail(Request $request, string $message)
    {
        $back = (string) $request->session()->pull('google_auth_back', '');
        $host = parse_url($back, PHP_URL_HOST);

        if ($back === '' || $host !== $request->getHost()) {
            $back = route('home');
        }

        return redirect($back)->with('error', $message);
    }
}
