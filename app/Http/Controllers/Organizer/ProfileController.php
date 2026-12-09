<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\SystemSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore((int) $organizerId)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,20}$/'],
        ], [
            'phone.regex' => 'Please enter a valid contact number (7 to 20 digits).',
        ]);

        $name  = trim($validated['name']);
        $email = strtolower(trim($validated['email']));
        $phone = isset($validated['phone']) && trim((string) $validated['phone']) !== ''
            ? trim((string) $validated['phone'])
            : null;

        $updateRow = [
            'name'       => $name,
            'email'      => $email,
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('users', 'phone')) {
            $updateRow['phone'] = $phone;
        }

        DB::table('users')
            ->where('id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->update($updateRow);

        session([
            'organizer_name'  => $name,
            'organizer_email' => $email,
            'organizer_phone' => $phone ?? '',
        ]);

        ActivityLogger::organizer($request, 'Profile Updated', 'Account',
            'Updated own organizer profile.', 'success', 'User', (int) $organizerId);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $policy = SystemSettings::passwordPolicy();

        $validated = $request->validate([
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
            'confirm_password.same' => 'New passwords do not match.',
            'new_password.min'      => 'New password must be at least ' . $policy['min'] . ' characters.',
        ]);

        $user = DB::table('users')
            ->where('id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->password) || !Hash::check($validated['current_password'], $user->password)) {
            ActivityLogger::organizer($request, 'Password Change Failed', 'Account',
                'Attempted to change password but the current password was incorrect.', 'danger');

            return back()->with('error', 'Current password is incorrect.');
        }

        DB::table('users')
            ->where('id', (int) $organizerId)
            ->update([
                'password'   => Hash::make($validated['new_password']),
                'updated_at' => now(),
            ]);

        ActivityLogger::organizer($request, 'Password Changed', 'Account',
            'Changed own organizer password.', 'warning');

        $request->session()->regenerate();

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateSettings(Request $request)
    {
        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $validated = $request->validate([
            'default_start_time' => 'nullable|date_format:H:i',
            'default_end_time'   => 'nullable|date_format:H:i',
        ]);

        $settings = [
            'email_notifications' => $request->boolean('email_notifications'),
            'conflict_alerts'     => $request->boolean('conflict_alerts'),
            'default_start_time'  => $validated['default_start_time'] ?? '08:00',
            'default_end_time'    => $validated['default_end_time'] ?? '17:00',
        ];

        if (Schema::hasTable('user_settings')) {
            $payload = json_encode($settings);
            $exists  = DB::table('user_settings')->where('user_id', (int) $organizerId)->exists();

            if ($exists) {
                DB::table('user_settings')->where('user_id', (int) $organizerId)->update([
                    'settings'   => $payload,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('user_settings')->insert([
                    'user_id'    => (int) $organizerId,
                    'settings'   => $payload,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        session(['organizer_settings' => $settings]);

        ActivityLogger::organizer($request, 'Settings Updated', 'Account',
            'Updated own organizer preferences.', 'info', 'User', (int) $organizerId);

        return back()->with('success', 'Settings saved successfully.');
    }
}
