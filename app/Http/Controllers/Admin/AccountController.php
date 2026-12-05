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
        $q    = $request->input('q');
        $role = $request->input('role');

        $query = DB::table('users')
            ->whereIn('role', ['admin', 'staff'])
            ->whereNull('deleted_at')
            ->orderByDesc('created_at');

        if ($q) {
            $query->where(function ($q2) use ($q) {
                $q2->where('name',  'like', "%{$q}%")
                   ->orWhere('email','like', "%{$q}%");
            });
        }
        if ($role) {
            $query->where('role', $role);
        }

        $accounts = $query->get();

        $counts = [
            'total' => DB::table('users')->whereIn('role',['admin','staff'])->whereNull('deleted_at')->count(),
            'admin' => DB::table('users')->where('role','admin')->whereNull('deleted_at')->count(),
            'staff' => DB::table('users')->where('role','staff')->whereNull('deleted_at')->count(),
            'active'=> DB::table('users')->whereIn('role',['admin','staff'])->whereNull('deleted_at')->where('is_active',true)->count(),
        ];

        return view('admin.accounts.index', compact('accounts', 'counts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|in:admin,staff',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::table('users')->insert([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'],
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Account for {$data['name']} created successfully.");
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => ['required','email', Rule::unique('users','email')->ignore($id)],
            'role'  => 'required|in:admin,staff',
        ]);

        DB::table('users')->where('id', $id)->update([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'role'       => $data['role'],
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Account updated successfully.');
    }

    public function toggleActive($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) return back()->with('error', 'Account not found.');

        DB::table('users')->where('id', $id)->update([
            'is_active'  => !$user->is_active,
            'updated_at' => now(),
        ]);

        $status = $user->is_active ? 'deactivated' : 'activated';
        return back()->with('success', "Account {$status} successfully.");
    }

    public function resetPassword(Request $request, $id)
    {
        $data = $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        DB::table('users')->where('id', $id)->update([
            'password'   => Hash::make($data['new_password']),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Password reset successfully.');
    }

    public function destroy($id)
    {
        // Prevent deleting self
        if (session('admin_id') == $id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        DB::table('users')->where('id', $id)->update([
            'deleted_at' => now(),
        ]);

        return back()->with('success', 'Account removed.');
    }
}
