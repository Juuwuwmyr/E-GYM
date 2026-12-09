<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\SystemSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $allowedTabs  = ['general', 'office', 'notifications', 'booking', 'security'];
        $requestedTab = (string) $request->input('tab', session('settings_tab', 'general'));
        $activeTab    = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'general';
        $settings     = SystemSettings::all();

        return view('admin.settings.index', compact('settings', 'activeTab'));
    }

    public function update(Request $request)
    {
        $tab     = (string) $request->input('tab', 'general');
        $adminId = session('admin_id');

        if (!isset($adminId) || !is_numeric($adminId)) {
            return redirect()->route('admin.login')->with('error', 'Session expired. Please login again.');
        }

        // Handle Admin/Staff Profile update from sidebar drawer
        if ($tab === 'profile_update') {
            $data = $request->validate([
                'admin_name'  => 'required|string|max:100',
                'admin_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore((int) $adminId)],
            ]);

            $cleanName  = trim($data['admin_name']);
            $cleanEmail = strtolower(trim($data['admin_email']));

            DB::table('users')
                ->where('id', (int) $adminId)
                ->whereNull('deleted_at')
                ->update([
                    'name'       => $cleanName,
                    'email'      => $cleanEmail,
                    'updated_at' => now(),
                ]);

            session([
                'admin_name'  => $cleanName,
                'admin_email' => $cleanEmail,
            ]);

            ActivityLogger::admin($request, 'Profile Updated', 'Account',
                "Updated own profile ({$cleanName} / {$cleanEmail}).", 'success');

            return back()->with('success', 'Profile updated successfully.');
        }

        // Handle Password Change (requires current_password verification)
        if ($request->filled('new_password')) {
            $policy = SystemSettings::passwordPolicy();

            $request->validate([
                'current_password' => 'required|string|max:255',
                'new_password'     => [
                    'required', 'string', 'min:' . $policy['min'], 'max:255',
                    function (string $attribute, mixed $value, \Closure $fail) {
                        $msg = SystemSettings::passwordFailure((string) $value);
                        if ($msg !== null) {
                            $fail($msg);
                        }
                    },
                ],
                'confirm_password' => 'required|same:new_password',
            ], [
                'confirm_password.same' => 'New passwords do not match. Please try again.',
                'new_password.min'      => 'New password must be at least ' . $policy['min'] . ' characters.',
            ]);

            $user = DB::table('users')
                ->where('id', (int) $adminId)
                ->whereNull('deleted_at')
                ->first();

            if (!isset($user) || !isset($user->password) || !Hash::check($request->current_password, $user->password)) {
                ActivityLogger::admin($request, 'Password Change Failed', 'Account',
                    'Attempted to change own password but the current password was incorrect.', 'danger');

                return back()->with('error', 'Current password is incorrect.');
            }

            DB::table('users')
                ->where('id', (int) $adminId)
                ->update([
                    'password'   => Hash::make($request->new_password),
                    'updated_at' => now(),
                ]);

            ActivityLogger::write('admin', (int) $adminId, $user->name, $user->email,
                'Password Changed', 'Account', 'Changed own login password.', 'warning', null, null, $request);

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('success', 'Password changed successfully. Please sign in with your new password.');
        }

        // Persist system settings to the database
        $allowedKeys = array_keys(SystemSettings::defaults());
        $saved       = 0;

        foreach ($allowedKeys as $key) {
            if ($key === 'version' || !$request->has($key)) {
                continue;
            }

            $val = $request->input($key);
            if (!is_scalar($val)) {
                continue;
            }

            $val = trim((string) $val);
            if ($val === '' && in_array($key, SystemSettings::TOGGLES, true)) {
                $val = '0';
            }

            try {
                DB::table('system_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $val, 'group' => SystemSettings::groupFor($key), 'type' => 'string', 'updated_at' => now()]
                );
            } catch (\Throwable) {
                return back()->with('error', 'Unable to save settings. Please try again.');
            }

            $saved++;
        }

        session(['admin_settings' => SystemSettings::all()]);

        $safeTab = in_array($tab, ['general', 'office', 'notifications', 'booking', 'security'], true) ? $tab : 'general';
        session(['settings_tab' => $safeTab]);

        ActivityLogger::admin($request, 'Settings Updated', 'System Settings',
            "Updated {$saved} system setting(s) under the " . ucfirst($safeTab) . ' tab.', 'success');

        return back()->with('success', 'Settings saved successfully.');
    }
}
