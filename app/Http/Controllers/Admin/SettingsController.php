<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    private function defaults(): array
    {
        return [
            'system_name'         => 'MGSO-GymSched',
            'version'             => '1.0.0',
            'timezone'            => 'Asia/Manila',
            'date_format'         => 'MMM DD, YYYY',
            'description'         => 'MGSO-GymSched is a web-based application designed to support the Municipal General Services Office in managing event requests and schedules for Mena G. Valencia Gymnasium.',
            'facility_name'       => 'Mena G. Valencia Gymnasium',
            'office_name'         => 'Municipal General Services Office (MGSO)',
            'office_address'      => 'Municipal Hall, Local Government Unit',
            'office_phone'        => '(043) 000-0000',
            'office_email'        => 'mgso@municipality.gov.ph',
            'office_hours'        => 'Monday – Friday, 8:00 AM – 5:00 PM',
            'notif_email'         => 'mgso@municipality.gov.ph',
            'sender_name'         => 'MGSO-GymSched System',
            'min_advance'         => '3',
            'max_advance'         => '90',
            'max_duration'        => '12',
            'auto_reject_days'    => '7',
            'operating_start'     => '07:00',
            'operating_end'       => '22:00',
            'session_timeout'     => '30',
            'max_login_attempts'  => '5',
            'min_password_length' => '8',
            'lockout_duration'    => '15',
            'require_uppercase'   => '1',
            'require_number'      => '1',
            'log_all_actions'     => '1',
            'two_factor'          => '0',
        ];
    }

    public function index(Request $request)
    {
        $allowedTabs = ['general', 'office', 'notifications', 'booking', 'security'];
        $requestedTab = (string) $request->input('tab', session('settings_tab', 'general'));
        $activeTab    = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'general';
        $settings     = array_merge($this->defaults(), (array) session('admin_settings', []));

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

            return back()->with('success', 'Profile updated successfully.');
        }

        // Handle Password Change (requires current_password verification)
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => 'required|string|max:255',
                'new_password'     => 'required|string|min:8|max:255',
                'confirm_password' => 'required|same:new_password',
            ], [
                'confirm_password.same' => 'New passwords do not match. Please try again.',
            ]);

            $user = DB::table('users')
                ->where('id', (int) $adminId)
                ->whereNull('deleted_at')
                ->first();

            if (!isset($user) || !isset($user->password) || !Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Current password is incorrect.');
            }

            DB::table('users')
                ->where('id', (int) $adminId)
                ->update([
                    'password'   => Hash::make($request->new_password),
                    'updated_at' => now(),
                ]);

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('success', 'Password changed successfully. Please sign in with your new password.');
        }

        // Only allowlisted settings keys can be stored
        $allowedKeys = array_keys($this->defaults());
        $current     = array_merge($this->defaults(), (array) session('admin_settings', []));

        foreach ($allowedKeys as $key) {
            if ($key === 'version') {
                continue;
            }
            if ($request->has($key)) {
                $val = $request->input($key);
                if (isset($val) && is_scalar($val)) {
                    $current[$key] = trim((string) $val);
                }
            }
        }

        $safeTab = in_array($tab, ['general', 'office', 'notifications', 'booking', 'security'], true) ? $tab : 'general';
        session(['admin_settings' => $current, 'settings_tab' => $safeTab]);

        return redirect()->route('admin.settings.index', ['tab' => $safeTab])
            ->with('success', 'Settings saved successfully.');
    }
}
