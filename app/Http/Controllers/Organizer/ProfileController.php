<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        $organizerId = session('organizer_id');

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $organizerId,
        ]);

        DB::table('users')
            ->where('id', $organizerId)
            ->update([
                'name'       => $request->name,
                'email'      => $request->email,
                'updated_at' => now(),
            ]);

        session([
            'organizer_name'  => $request->name,
            'organizer_email' => $request->email,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $organizerId = session('organizer_id');

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:8',
            'confirm_password' => 'required|same:new_password',
        ], [
            'confirm_password.same' => 'New passwords do not match.',
        ]);

        $user = DB::table('users')
            ->where('id', $organizerId)
            ->whereNull('deleted_at')
            ->first();

        if (!$user || !Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        DB::table('users')
            ->where('id', $organizerId)
            ->update([
                'password'   => Hash::make($request->new_password),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateSettings(Request $request)
    {
        session([
            'organizer_settings' => [
                'email_notifications' => $request->boolean('email_notifications'),
                'conflict_alerts'     => $request->boolean('conflict_alerts'),
                'default_start_time'  => $request->input('default_start_time', '08:00'),
                'default_end_time'    => $request->input('default_end_time', '17:00'),
            ],
        ]);

        return back()->with('success', 'Settings saved successfully.');
    }
}
