<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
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

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $organizerId = session('organizer_id');
        if (!isset($organizerId) || !is_numeric($organizerId)) {
            return redirect()->route('organizer.login')->with('error', 'Please login to continue.');
        }

        $validated = $request->validate([
            'current_password' => 'required|string|max:255',
            'new_password'     => 'required|string|min:8|max:255',
            'confirm_password' => 'required|same:new_password',
        ], [
            'confirm_password.same' => 'New passwords do not match.',
        ]);

        $user = DB::table('users')
            ->where('id', (int) $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!isset($user) || !isset($user->password) || !Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        DB::table('users')
            ->where('id', (int) $organizerId)
            ->update([
                'password'   => Hash::make($validated['new_password']),
                'updated_at' => now(),
            ]);

        $request->session()->regenerate();

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'default_start_time' => 'nullable|date_format:H:i',
            'default_end_time'   => 'nullable|date_format:H:i',
        ]);

        session([
            'organizer_settings' => [
                'email_notifications' => $request->boolean('email_notifications'),
                'conflict_alerts'     => $request->boolean('conflict_alerts'),
                'default_start_time'  => $validated['default_start_time'] ?? '08:00',
                'default_end_time'    => $validated['default_end_time'] ?? '17:00',
            ],
        ]);

        return back()->with('success', 'Settings saved successfully.');
    }
}
