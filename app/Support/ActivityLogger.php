<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ActivityLogger
{
    public static function admin(
        Request $request,
        string $action,
        string $module,
        string $description,
        string $type = 'info',
        ?string $subjectType = null,
        ?int $subjectId = null
    ): void {
        if (!session('admin_logged_in') || !is_numeric(session('admin_id'))) {
            return;
        }

        self::write(
            'admin',
            (int) session('admin_id'),
            session('admin_name'),
            session('admin_email'),
            $action,
            $module,
            $description,
            $type,
            $subjectType,
            $subjectId,
            $request
        );
    }

    public static function organizer(
        Request $request,
        string $action,
        string $module,
        string $description,
        string $type = 'info',
        ?string $subjectType = null,
        ?int $subjectId = null
    ): void {
        if (!is_numeric(session('organizer_id'))) {
            return;
        }

        self::write(
            'organizer',
            (int) session('organizer_id'),
            session('organizer_name'),
            session('organizer_email'),
            $action,
            $module,
            $description,
            $type,
            $subjectType,
            $subjectId,
            $request
        );
    }

    public static function write(
        string $actorType,
        int|string|null $actorId,
        ?string $actorName,
        ?string $actorEmail,
        string $action,
        ?string $module,
        string $description,
        string $type = 'info',
        ?string $subjectType = null,
        ?int $subjectId = null,
        ?Request $request = null
    ): void {
        try {
            DB::table('activity_logs')->insert([
                'actor_type'   => in_array($actorType, ['admin', 'organizer', 'system'], true) ? $actorType : 'system',
                'actor_id'     => $actorId !== null && is_numeric($actorId) ? (int) $actorId : null,
                'actor_name'   => $actorName,
                'actor_email'  => $actorEmail,
                'action'       => $action,
                'module'       => $module,
                'description'  => $description,
                'subject_type' => $subjectType,
                'subject_id'   => $subjectId,
                'ip_address'   => $request?->ip(),
                'user_agent'   => $request ? substr((string) $request->userAgent(), 0, 500) : null,
                'log_type'     => in_array($type, ['info', 'success', 'warning', 'danger'], true) ? $type : 'info',
                'created_at'   => now(),
            ]);
        } catch (Throwable) {
            // Logging must never break the request.
        }
    }
}
