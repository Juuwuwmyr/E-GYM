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
        if (session()->has('organizer_id')) {
            return redirect()->route('organizer.dashboard');
        }
        return view('organizer.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->whereNull('deleted_at')
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password.');
        }

        if (!$user->is_active) {
            return back()->with('error', 'Your account has been deactivated. Contact MGSO for assistance.');
        }

        DB::table('users')->where('id', $user->id)->update(['last_login_at' => now()]);

        // Admin/staff → redirect to admin panel
        if (in_array($user->role, ['admin', 'staff'])) {
            session()->regenerate();
            session([
                'admin_logged_in' => true,
                'admin_id'        => $user->id,
                'admin_name'      => $user->name,
                'admin_email'     => $user->email,
                'admin_role'      => $user->role,
            ]);
            return redirect()->route('admin.dashboard')
                ->with('success', "Welcome back, {$user->name}!");
        }

        // Organizer → redirect to organizer portal
        session([
            'organizer_id'    => $user->id,
            'organizer_name'  => $user->name,
            'organizer_email' => $user->email,
        ]);

        return redirect()->route('organizer.dashboard')
            ->with('success', 'Welcome back, ' . explode(' ', $user->name)[0] . '!');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'phone'        => 'nullable|string',
            'organization' => 'required|string|max:255',
            'position'     => 'nullable|string|max:255',
            'password'     => 'required|min:8|confirmed',
        ]);

        $name = trim($request->first_name . ' ' . $request->last_name);

        $id = DB::table('users')->insertGetId([
            'name'       => $name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'organizer',
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session([
            'organizer_id'    => $id,
            'organizer_name'  => $name,
            'organizer_email' => $request->email,
        ]);

        return redirect()->route('organizer.dashboard')
            ->with('success', 'Account created! You can now submit event requests.');
    }

    public function logout()
    {
        session()->forget(['organizer_id', 'organizer_name', 'organizer_email']);
        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}
