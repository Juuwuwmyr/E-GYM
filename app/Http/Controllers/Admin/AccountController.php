<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
            ->whereIn('role', ['admin', 'staff'])
            ->whereNull('deleted_at')
            ->orderByDesc('created_at');

        if (isset($q) && $q !== '') {
            $query->where(function ($q2) use ($q) {
                $q2->where('name', 'like', "%{$q}%")
                   ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if (isset($role) && in_array($role, ['admin', 'staff'], true)) {
            $query->where('role', $role);
        }

        $accounts = $query->get();

        $counts = [
            'total'  => DB::table('users')->whereIn('role', ['admin', 'staff'])->whereNull('deleted_at')->count(),
            'admin'  => DB::table('users')->where('role', 'admin')->whereNull('deleted_at')->count(),
            'staff'  => DB::table('users')->where('role', 'staff')->whereNull('deleted_at')->count(),
            'active' => DB::table('users')->whereIn('role', ['admin', 'staff'])->whereNull('deleted_at')->where('is_active', true)->count(),
        ];

        return view('admin.accounts.index', compact('accounts', 'counts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => 'required|in:admin,staff',
            'password' => 'required|string|min:8|max:255|confirmed',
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

        return back()->with('success', "Account for {$data['name']} created successfully.");
    }

    public function update(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereIn('role', ['admin', 'staff'])
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            return back()->with('error', 'Account not found.');
        }

        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore((int) $id)],
            'role'  => 'required|in:admin,staff',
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

        return back()->with('success', 'Account updated successfully.');
    }

    public function toggleActive(string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        if ((int) session('admin_id') === (int) $id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereIn('role', ['admin', 'staff'])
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
        return back()->with('success', "Account {$status} successfully.");
    }

    public function resetPassword(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereIn('role', ['admin', 'staff'])
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            return back()->with('error', 'Account not found.');
        }

        $data = $request->validate([
            'new_password' => 'required|string|min:8|max:255|confirmed',
        ]);

        DB::table('users')->where('id', (int) $id)->update([
            'password'   => Hash::make($data['new_password']),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Password reset successfully.');
    }

    public function destroy(string $id)
    {
        if (!ctype_digit($id)) {
            return back()->with('error', 'Invalid account ID.');
        }

        if ((int) session('admin_id') === (int) $id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user = DB::table('users')
            ->where('id', (int) $id)
            ->whereIn('role', ['admin', 'staff'])
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->id)) {
            return back()->with('error', 'Account not found.');
        }

        DB::table('users')->where('id', (int) $id)->update([
            'is_active'  => false,
            'deleted_at' => now(),
        ]);

        return back()->with('success', 'Account removed.');
    }
}
