<?php

namespace App\Http\Middleware;

use App\Support\SystemSettings;
use Closure;
use Illuminate\Http\Request;

class ApplySystemTimezone
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $tz = SystemSettings::all()['timezone'] ?? 'Asia/Manila';

            if (is_string($tz) && in_array($tz, timezone_identifiers_list(), true)) {
                config(['app.timezone' => $tz]);
                date_default_timezone_set($tz);
            }
        } catch (\Throwable) {
            // Fall back to the configured app timezone.
        }

        return $next($request);
    }
}
