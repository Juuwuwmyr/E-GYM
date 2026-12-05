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
        if (isset($_COOKIE) && session('admin_logged_in') && session('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string|min:6|max:255',
        ]);

        $email = isset($validated['email']) ? strtolower(trim($validated['email'])) : '';

        $user = DB::table('users')
            ->where('email', $email)
            ->whereIn('role', ['admin', 'staff'])
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->password) || !Hash::check($validated['password'], $user->password)) {
            $this->logFailed($request, $email);
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        if (empty($user->is_active)) {
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['email' => 'Your account has been deactivated. Please contact the system administrator.']);
        }

        DB::table('users')->where('id', $user->id)->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $request->session()->regenerate();
        $request->session()->forget(['organizer_id', 'organizer_name', 'organizer_email', 'organizer_settings']);
        $request->session()->put([
            'admin_logged_in' => true,
            'admin_id'        => (int) $user->id,
            'admin_name'      => $user->name,
            'admin_email'     => $user->email,
            'admin_role'      => $user->role,
        ]);

        $this->log((int) $user->id, $user->name, $user->email, 'Login', 'Auth',
            "User {$user->name} logged in successfully.", 'info', $request);

        return redirect()->route('admin.dashboard')
            ->with('success', "Welcome back, {$user->name}!");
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
