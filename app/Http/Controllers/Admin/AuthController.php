<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        $user = DB::table('users')
            ->where('email', strtolower(trim($request->email)))
            ->whereIn('role', ['admin', 'staff'])
            ->whereNull('deleted_at')
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            $this->logFailed($request);
            return back()
                ->withInput(['email' => $request->email])
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        if (!$user->is_active) {
            return back()
                ->withInput(['email' => $request->email])
                ->withErrors(['email' => 'Your account has been deactivated. Please contact the system administrator.']);
        }

        DB::table('users')->where('id', $user->id)->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        session()->regenerate();
        session([
            'admin_logged_in' => true,
            'admin_id'        => $user->id,
            'admin_name'      => $user->name,
            'admin_email'     => $user->email,
            'admin_role'      => $user->role,
        ]);

        $this->log($user->id, $user->name, $user->email, 'Login', 'Auth',
            "User {$user->name} logged in successfully.", 'info', $request);

        return redirect()->route('admin.dashboard')
            ->with('success', "Welcome back, {$user->name}!");
    }

    public function logout(Request $request)
    {
        if (session('admin_id')) {
            $user = DB::table('users')->where('id', session('admin_id'))->first();
            if ($user) {
                $this->log($user->id, $user->name, $user->email, 'Logout', 'Auth',
                    "User {$user->name} logged out.", 'info', $request);
            }
        }

        session()->flush();
        session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'You have been logged out successfully.');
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
                'user_agent'  => $request->userAgent(),
                'log_type'    => $type,
                'created_at'  => now(),
            ]);
        } catch (\Throwable) {}
    }

    private function logFailed(Request $request): void
    {
        try {
            DB::table('activity_logs')->insert([
                'actor_type'  => 'admin',
                'actor_id'    => null,
                'actor_name'  => 'Unknown',
                'actor_email' => $request->email,
                'action'      => 'Failed Login',
                'module'      => 'Auth',
                'description' => "Failed login attempt for: {$request->email}",
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
                'log_type'    => 'danger',
                'created_at'  => now(),
            ]);
        } catch (\Throwable) {}
    }
}
