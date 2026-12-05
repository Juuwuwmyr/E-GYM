<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
        ];
    }

    public function index(Request $request)
    {
        $activeTab = $request->input('tab', session('settings_tab', 'general'));
        $settings  = session('admin_settings', $this->defaults());

        return view('admin.settings.index', compact('settings', 'activeTab'));
    }

    public function update(Request $request)
    {
        $tab = $request->input('tab', 'general');

        // Merge submitted fields into session-stored settings
        $current  = session('admin_settings', $this->defaults());
        $incoming = $request->except(['_token', '_method', 'tab', 'current_password', 'new_password', 'confirm_password']);
        $merged   = array_merge($current, $incoming);

        // Password change
        if ($request->filled('new_password')) {
            if ($request->new_password !== $request->confirm_password) {
                return redirect()->route('admin.settings.index', ['tab' => 'security'])
                    ->with('error', 'New passwords do not match. Please try again.');
            }
            if (strlen($request->new_password) < 8) {
                return redirect()->route('admin.settings.index', ['tab' => 'security'])
                    ->with('error', 'Password must be at least 8 characters.');
            }
            // In production: Hash::make($request->new_password) → update user
        }

        session(['admin_settings' => $merged, 'settings_tab' => $tab]);

        return redirect()->route('admin.settings.index', ['tab' => $tab])
            ->with('success', 'Settings saved successfully.');
    }
}
