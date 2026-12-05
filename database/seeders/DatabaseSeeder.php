<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Users (admin, staff, organizers) ──────────────────────
        DB::table('users')->insert([
            // Admin & Staff
            ['name' => 'Admin User',    'email' => 'admin@mgso.gov.ph',                    'password' => Hash::make('Admin@2026'),       'role' => 'admin',     'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Staff User',    'email' => 'staff@mgso.gov.ph',                    'password' => Hash::make('Staff@2026'),       'role' => 'staff',     'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            // Organizers
            ['name' => 'Juan dela Cruz','email' => 'juan.delacruz@brgy-sanjose.gov.ph',    'password' => Hash::make('Organizer@2026'),  'role' => 'organizer', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maria Santos',  'email' => 'maria.santos@mayors-office.gov.ph',    'password' => Hash::make('Organizer@2026'),  'role' => 'organizer', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rosa Garcia',   'email' => 'rosa.garcia@deped-district.gov.ph',    'password' => Hash::make('Organizer@2026'),  'role' => 'organizer', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── 2. Event Types ────────────────────────────────────────────
        $eventTypes = [
            ['name' => 'Sports Event',         'description' => 'Athletic competitions, tournaments, clinics, and training activities.'],
            ['name' => 'Civic/Community Event', 'description' => 'Assemblies, community programs, and civic activities.'],
            ['name' => 'Government Training',   'description' => 'Seminars, orientations, and training programs by government agencies.'],
            ['name' => 'Academic Event',        'description' => 'Graduation ceremonies, school programs, and educational activities.'],
            ['name' => 'Cultural Program',      'description' => 'Cultural shows, programs, and festivals.'],
            ['name' => 'Health Program',        'description' => 'Health congresses, medical missions, and wellness activities.'],
            ['name' => 'Other',                 'description' => 'Other types of events not listed above.'],
        ];
        foreach ($eventTypes as $type) {
            DB::table('event_types')->insert(array_merge($type, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]));
        }

        // ── 3. Sample Event Requests (organizer IDs: 3=Juan, 4=Maria, 5=Rosa) ──
        $requests = [
            ['reference_number' => 'REQ-2026-024', 'organizer_id' => 3, 'event_type_id' => 2, 'event_name' => 'Barangay General Assembly',    'event_purpose' => 'Annual general assembly of Barangay San Jose.', 'expected_attendees' => 250, 'event_date' => '2026-12-03', 'start_time' => '08:00:00', 'end_time' => '12:00:00', 'status' => 'pending',   'created_at' => now()->subDays(5),  'updated_at' => now()->subDays(5)],
            ['reference_number' => 'REQ-2026-023', 'organizer_id' => 4, 'event_type_id' => 2, 'event_name' => 'Year-End Thanksgiving Program', 'event_purpose' => 'Full-day community program.',                  'expected_attendees' => 500, 'event_date' => '2026-12-10', 'start_time' => '08:00:00', 'end_time' => '18:00:00', 'status' => 'approved',  'reviewed_by' => 1, 'reviewed_at' => now()->subDays(4), 'admin_remarks' => 'Approved. Coordinate with MGSO.', 'created_at' => now()->subDays(6), 'updated_at' => now()->subDays(4)],
            ['reference_number' => 'REQ-2026-022', 'organizer_id' => 3, 'event_type_id' => 1, 'event_name' => 'Municipal Sports Clinic',       'event_purpose' => 'Basketball and volleyball clinic for youth.',  'expected_attendees' => 180, 'event_date' => '2026-12-14', 'start_time' => '09:00:00', 'end_time' => '17:00:00', 'status' => 'review',    'created_at' => now()->subDays(7),  'updated_at' => now()->subDays(7)],
            ['reference_number' => 'REQ-2026-021', 'organizer_id' => 5, 'event_type_id' => 4, 'event_name' => 'Graduation Ceremony Rehearsal', 'event_purpose' => 'Rehearsal for the main graduation ceremony.',  'expected_attendees' => 300, 'event_date' => '2026-12-20', 'start_time' => '08:00:00', 'end_time' => '12:00:00', 'status' => 'approved',  'reviewed_by' => 1, 'reviewed_at' => now()->subDays(8), 'created_at' => now()->subDays(9),  'updated_at' => now()->subDays(8)],
            ['reference_number' => 'REQ-2026-017', 'organizer_id' => 5, 'event_type_id' => 1, 'event_name' => 'Palarong Pambansa Eliminations','event_purpose' => 'District eliminations for Palarong Pambansa.', 'expected_attendees' => 220, 'event_date' => '2026-11-28', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'status' => 'rejected',  'reviewed_by' => 1, 'reviewed_at' => now()->subDays(15), 'rejection_reason' => 'Schedule conflict.', 'created_at' => now()->subDays(16), 'updated_at' => now()->subDays(15)],
        ];
        foreach ($requests as $r) {
            DB::table('event_requests')->insert($r);
        }

        // ── 4. Gymnasium Schedule ─────────────────────────────────────
        $schedules = [
            ['event_request_id' => 2,    'event_title' => 'Year-End Thanksgiving Program',  'organizer_name' => "Mayor's Office",        'event_type_id' => 2, 'event_date' => '2026-12-10', 'start_time' => '08:00', 'end_time' => '18:00', 'status' => 'approved'],
            ['event_request_id' => 4,    'event_title' => 'Graduation Ceremony Rehearsal',  'organizer_name' => 'DepEd District Office',  'event_type_id' => 4, 'event_date' => '2026-12-20', 'start_time' => '08:00', 'end_time' => '12:00', 'status' => 'approved'],
            ['event_request_id' => null, 'event_title' => 'Barangay Health Congress',       'organizer_name' => 'Municipal Health Office', 'event_type_id' => 6, 'event_date' => '2026-12-07', 'start_time' => '08:00', 'end_time' => '15:00', 'status' => 'approved'],
            ['event_request_id' => null, 'event_title' => 'Volleyball Tournament',          'organizer_name' => 'MGSO Sports Division',   'event_type_id' => 1, 'event_date' => '2026-12-07', 'start_time' => '13:00', 'end_time' => '17:00', 'status' => 'reserved'],
            ['event_request_id' => null, 'event_title' => 'Municipal Foundation Day',       'organizer_name' => "Mayor's Office",         'event_type_id' => 2, 'event_date' => '2026-12-20', 'start_time' => '07:00', 'end_time' => '21:00', 'status' => 'approved'],
            ['event_request_id' => null, 'event_title' => 'Christmas Community Program',    'organizer_name' => 'Mun. Social Welfare',    'event_type_id' => 2, 'event_date' => '2026-12-24', 'start_time' => '16:00', 'end_time' => '22:00', 'status' => 'approved'],
        ];
        foreach ($schedules as $s) {
            DB::table('gymnasium_schedules')->insert(array_merge($s, ['created_by' => 1, 'created_at' => now(), 'updated_at' => now()]));
        }

        // ── 5. System Settings ────────────────────────────────────────
        $settings = [
            ['key' => 'facility_name',  'value' => 'Mena G. Valencia Gymnasium',              'label' => 'Facility Name',    'group' => 'general', 'type' => 'string'],
            ['key' => 'office_name',    'value' => 'Municipal General Services Office (MGSO)', 'label' => 'Managing Office',  'group' => 'general', 'type' => 'string'],
            ['key' => 'office_address', 'value' => 'Municipal Hall, Naujan, Oriental Mindoro', 'label' => 'Office Address',   'group' => 'general', 'type' => 'string'],
            ['key' => 'office_phone',   'value' => '(043) 000-0000',                           'label' => 'Contact Number',   'group' => 'general', 'type' => 'string'],
            ['key' => 'office_email',   'value' => 'mgso@municipality.gov.ph',                 'label' => 'Official Email',   'group' => 'general', 'type' => 'string'],
            ['key' => 'office_hours',   'value' => 'Monday – Friday, 8:00 AM – 5:00 PM',      'label' => 'Office Hours',     'group' => 'general', 'type' => 'string'],
        ];
        foreach ($settings as $s) {
            DB::table('system_settings')->insert(array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }

        // ── 6. Activity Logs ──────────────────────────────────────────
        DB::table('activity_logs')->insert([
            ['actor_type' => 'admin',     'actor_id' => 1, 'actor_name' => 'Admin User',    'actor_email' => 'admin@mgso.gov.ph',                 'action' => 'Request Approved', 'module' => 'Event Requests', 'description' => 'Approved REQ-2026-023',          'log_type' => 'success', 'created_at' => now()],
            ['actor_type' => 'admin',     'actor_id' => 1, 'actor_name' => 'Admin User',    'actor_email' => 'admin@mgso.gov.ph',                 'action' => 'Login',            'module' => 'Auth',           'description' => 'Admin logged in successfully.',  'log_type' => 'info',    'created_at' => now()],
            ['actor_type' => 'organizer', 'actor_id' => 3, 'actor_name' => 'Juan dela Cruz','actor_email' => 'juan.delacruz@brgy-sanjose.gov.ph', 'action' => 'Request Created',  'module' => 'Event Requests', 'description' => 'Submitted REQ-2026-024.',        'log_type' => 'info',    'created_at' => now()],
        ]);
    }
}
