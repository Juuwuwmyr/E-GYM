<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SystemSettings
{
    public const GROUPS = [
        'general'       => ['system_name', 'version', 'timezone', 'date_format', 'description', 'online_requests', 'public_schedule', 'maintenance'],
        'office'        => ['facility_name', 'office_name', 'office_address', 'office_phone', 'office_email', 'office_hours'],
        'notifications' => ['notif_email', 'sender_name', 'notif_new_request', 'notif_status_update', 'notif_conflict', 'notif_daily_summary', 'notif_reminder'],
        'booking'       => ['min_advance', 'max_advance', 'max_duration', 'auto_reject_days', 'operating_start', 'operating_end'],
        'security'      => ['session_timeout', 'max_login_attempts', 'min_password_length', 'lockout_duration', 'require_uppercase', 'require_number', 'log_all_actions', 'two_factor'],
    ];

    public const TOGGLES = [
        'online_requests', 'public_schedule', 'maintenance',
        'notif_new_request', 'notif_status_update', 'notif_conflict', 'notif_daily_summary', 'notif_reminder',
        'require_uppercase', 'require_number', 'log_all_actions', 'two_factor',
    ];

    public static function defaults(): array
    {
        return [
            'system_name'         => 'MGSO-GymSched',
            'version'             => '1.0.0',
            'timezone'            => 'Asia/Manila',
            'date_format'         => 'MMM DD, YYYY',
            'description'         => 'MGSO-GymSched is a web-based application designed to support the Municipal General Services Office in managing event requests and schedules for Mena G. Valencia Gymnasium.',
            'online_requests'     => '1',
            'public_schedule'     => '1',
            'maintenance'         => '0',
            'facility_name'       => 'Mena G. Valencia Gymnasium',
            'office_name'         => 'Municipal General Services Office (MGSO)',
            'office_address'      => 'Municipal Hall, Local Government Unit',
            'office_phone'        => '(043) 000-0000',
            'office_email'        => 'mgso@municipality.gov.ph',
            'office_hours'        => 'Monday – Friday, 8:00 AM – 5:00 PM',
            'notif_email'         => 'mgso@municipality.gov.ph',
            'sender_name'         => 'MGSO-GymSched System',
            'notif_new_request'   => '1',
            'notif_status_update' => '1',
            'notif_conflict'      => '1',
            'notif_daily_summary' => '0',
            'notif_reminder'      => '1',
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

    public static function groupFor(string $key): string
    {
        foreach (self::GROUPS as $group => $keys) {
            if (in_array($key, $keys, true)) {
                return $group;
            }
        }

        return 'general';
    }

    public static function passwordPolicy(): array
    {
        $s = self::all();

        return [
            'min'    => max(8, (int) ($s['min_password_length'] ?? 8)),
            'upper'  => ($s['require_uppercase'] ?? '1') === '1',
            'number' => ($s['require_number'] ?? '1') === '1',
        ];
    }

    public static function passwordFailure(string $pwd): ?string
    {
        $p = self::passwordPolicy();

        if (strlen($pwd) < $p['min']) {
            return "Password must be at least {$p['min']} characters.";
        }
        if ($p['upper'] && !preg_match('/[A-Z]/', $pwd)) {
            return 'Password must include at least one uppercase letter.';
        }
        if ($p['number'] && !preg_match('/[0-9]/', $pwd)) {
            return 'Password must include at least one number.';
        }

        return null;
    }

    public static function all(): array
    {
        $defaults = self::defaults();

        try {
            if (!Schema::hasTable('system_settings')) {
                return array_merge($defaults, (array) session('admin_settings', []));
            }

            $stored = DB::table('system_settings')->pluck('value', 'key')->all();

            $missing = array_diff_key($defaults, $stored);
            if ($missing !== []) {
                $rows = [];
                foreach ($missing as $key => $value) {
                    $rows[] = [
                        'key'        => $key,
                        'value'      => $value,
                        'group'      => self::groupFor($key),
                        'type'       => 'string',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                DB::table('system_settings')->insertOrIgnore($rows);
            }

            return array_merge($defaults, $stored);
        } catch (\Throwable) {
            return array_merge($defaults, (array) session('admin_settings', []));
        }
    }
}
