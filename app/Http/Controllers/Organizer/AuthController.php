<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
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
        $validated = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string|max:255',
        ]);

        $email = isset($validated['email']) ? strtolower(trim($validated['email'])) : '';

        $user = DB::table('users')
            ->where('email', $email)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->password) || !Hash::check($validated['password'], $user->password)) {
            return back()->withInput(['email' => $email])->with('error', 'Invalid email or password.');
        }

        if (empty($user->is_active)) {
            return back()->withInput(['email' => $email])->with('error', 'Your account has been deactivated. Contact MGSO for assistance.');
        }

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
                ->with('success', "Welcome back, {$user->name}!");
        }

        // Organizer -> regenerate session to prevent session fixation
        $request->session()->regenerate();
        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email', 'admin_role']);
        $request->session()->put([
            'organizer_id'    => (int) $user->id,
            'organizer_name'  => $user->name,
            'organizer_email' => $user->email,
        ]);

        $firstName = explode(' ', trim((string) $user->name))[0] ?: 'Organizer';

        return redirect()->route('organizer.dashboard')
            ->with('success', 'Welcome back, ' . $firstName . '!');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'email'        => 'required|email|max:255|unique:users,email',
            'phone'        => 'nullable|string|max:30',
            'organization' => 'required|string|max:255',
            'position'     => 'nullable|string|max:120',
            'password'     => 'required|string|min:8|max:255|confirmed',
        ]);

        $name  = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
        $email = strtolower(trim($validated['email']));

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

        return redirect()->route('organizer.dashboard')
            ->with('success', 'Account created! You can now submit event requests.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}
