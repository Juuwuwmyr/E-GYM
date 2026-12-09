<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\SystemSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $q    = $request->filled('q') ? trim((string) $request->input('q')) : null;
        $role = $request->filled('role') ? trim((string) $request->input('role')) : null;

        $query = DB::table('users')
            ->whereNull('deleted_at')
            ->orderByDesc('created_at');

        if (isset($q) && $q !== '') {
            $query->where(function ($q2) use ($q) {
                $q2->where('name', 'like', "%{$q}%")
                   ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if (isset($role) && in_array($role, ['admin', 'organizer'], true)) {
            $query->where('role', $role);
        }

        $accounts = $query->paginate(10)->withQueryString();

        $counts = [
            'total'     => DB::table('users')->whereNull('deleted_at')->count(),
            'admin'     => DB::table('users')->where('role', 'admin')->whereNull('deleted_at')->count(),
            'organizer' => DB::table('users')->where('role', 'organizer')->whereNull('deleted_at')->count(),
            'active'    => DB::table('users')->whereNull('deleted_at')->where('is_active', true)->count(),
        ];

        return view('admin.accounts.index', compact('accounts', 'counts'));
    }

    public function store(Request $request)
    {
        $policy = SystemSettings::passwordPolicy();

        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => 'required|in:admin,organizer',
            'password' => [
                'required', 'string', 'min:' . $policy['min'], 'max:255', 'confirmed',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $msg = SystemSettings::passwordFailure((string) $value);
                    if ($msg !== null) {
                        $fail($msg);
                    }
                },
            ],
        ], [
            'password.min' => 'Password must be at least ' . $policy['min'] . ' characters.',
        ]);

        DB::table('users')->insert([
            'name'       => trim($data['name']),
            'email'      => strtolower(trim($data['email'])),
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'],
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        ActivityLogger::admin($request, 'Account Created', 'User Accounts',
            "Created {$data['role']} account for {$data['name']} ({$data['email']}).", 'success');

        return back()->with('success', "Account for {$data['name']} created successfully.");
    }

    public function update(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            return back()->with('error', 'Account not found.');
        }

        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore((int) $id)],
            'role'  => 'required|in:admin,organizer',
        ]);

        $newRole = ((int) session('admin_id') === (int) $id) ? $user->role : $data['role'];

        DB::table('users')
            ->where('id', (int) $id)
            ->update([
                'name'       => trim($data['name']),
                'email'      => strtolower(trim($data['email'])),
                'role'       => $newRole,
                'updated_at' => now(),
            ]);

        ActivityLogger::admin($request, 'Account Updated', 'User Accounts',
            "Updated account {$data['name']} ({$data['email']}).", 'info', 'User', (int) $id);

        return back()->with('success', 'Account updated successfully.');
    }

    public function toggleActive(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        if ((int) session('admin_id') === (int) $id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            return back()->with('error', 'Account not found.');
        }

        DB::table('users')->where('id', (int) $id)->update([
            'is_active'  => !$user->is_active,
            'updated_at' => now(),
        ]);

        $status = $user->is_active ? 'deactivated' : 'activated';

        ActivityLogger::admin($request, 'Account ' . ucfirst($status), 'User Accounts',
            ucfirst($status) . " account {$user->name} ({$user->email}).",
            $user->is_active ? 'warning' : 'success', 'User', (int) $id);

        return back()->with('success', "Account {$status} successfully.");
    }

    public function resetPassword(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            return back()->with('error', 'Account not found.');
        }

        $policy = SystemSettings::passwordPolicy();

        $data = $request->validate([
            'new_password' => [
                'required', 'string', 'min:' . $policy['min'], 'max:255', 'confirmed',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $msg = SystemSettings::passwordFailure((string) $value);
                    if ($msg !== null) {
                        $fail($msg);
                    }
                },
            ],
        ], [
            'new_password.min' => 'Password must be at least ' . $policy['min'] . ' characters.',
        ]);

        DB::table('users')->where('id', (int) $id)->update([
            'password'   => Hash::make($data['new_password']),
            'updated_at' => now(),
        ]);

        ActivityLogger::admin($request, 'Password Reset', 'User Accounts',
            "Reset the password for {$user->name} ({$user->email}).", 'warning', 'User', (int) $id);

        return back()->with('success', 'Password reset successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        if ((int) session('admin_id') === (int) $id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            return back()->with('error', 'Account not found.');
        }

        DB::table('users')->where('id', (int) $id)->update([
            'is_active'  => false,
            'deleted_at' => now(),
        ]);

        ActivityLogger::admin($request, 'Account Removed', 'User Accounts',
            "Removed account {$user->name} ({$user->email}).", 'danger', 'User', (int) $id);

        return back()->with('success', 'Account removed.');
    }
}
