<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserSettings
{
    private static array $cache = [];

    public static function defaults(): array
    {
        return [
            'email_notifications' => true,
            'conflict_alerts'     => true,
            'default_start_time'  => '08:00',
            'default_end_time'    => '17:00',
        ];
    }

    public static function for(int $userId): array
    {
        if (isset(self::$cache[$userId])) {
            return self::$cache[$userId];
        }

        $settings = [];
        if ($userId > 0 && Schema::hasTable('user_settings')) {
            $stored  = DB::table('user_settings')->where('user_id', $userId)->value('settings');
            $decoded = $stored ? json_decode($stored, true) : null;
            if (is_array($decoded)) {
                $settings = $decoded;
            }
        }

        return self::$cache[$userId] = array_merge(self::defaults(), $settings);
    }
}
