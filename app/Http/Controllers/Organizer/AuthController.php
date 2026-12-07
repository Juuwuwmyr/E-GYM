<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Support\AuthValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        $organizerId = session('organizer_id');
        if (isset($organizerId) && is_numeric($organizerId)) {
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

        DB::table('users')->where('id', $user->id)->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        // Admin/staff -> redirect to admin panel cleanly
        if (isset($user->role) && in_array($user->role, ['admin', 'staff'], true)) {
            $request->session()->regenerate();
            $request->session()->forget(['organizer_id', 'organizer_name', 'organizer_email', 'organizer_settings']);
            $request->session()->put([
                'admin_logged_in' => true,
                'admin_id'        => (int) $user->id,
                'admin_name'      => $user->name,
                'admin_email'     => $user->email,
                'admin_role'      => $user->role,
            ]);
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login successful. Welcome back!');
        }

        // Organizer -> regenerate session to prevent session fixation
        $request->session()->regenerate();
        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email', 'admin_role']);
        $request->session()->put([
            'organizer_id'    => (int) $user->id,
            'organizer_name'  => $user->name,
            'organizer_email' => $user->email,
        ]);

        return redirect()->route('organizer.dashboard')
            ->with('success', 'Login successful. Welcome back!');
    }

    public function register(Request $request)
    {
        $validated = AuthValidation::validateRegister($request);

        $name  = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
        $email = $validated['email'];

        $id = DB::table('users')->insertGetId([
            'name'       => $name,
            'email'      => $email,
            'password'   => Hash::make($validated['password']),
            'role'       => 'organizer',
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $request->session()->regenerate();
        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email', 'admin_role']);
        $request->session()->put([
            'organizer_id'    => (int) $id,
            'organizer_name'  => $name,
            'organizer_email' => $email,
        ]);

        $firstName = explode(' ', trim($name))[0] ?: 'Organizer';

        return redirect()->route('organizer.dashboard')
            ->with('success', "Account created successfully! Welcome, {$firstName}!");
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}
