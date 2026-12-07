<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class RescheduleHelper
{
    /**
     * When a reschedule request is approved by Admin, mark the original request
     * as 'rescheduled' and cancel the original gymnasium schedule slot.
     */
    public static function finalizeOriginalOnApproval(int $rescheduleRequestId): void
    {
        $originals = DB::table('event_requests')
            ->where('rescheduled_to', $rescheduleRequestId)
            ->whereNull('deleted_at')
            ->get(['id']);

        foreach ($originals as $orig) {
            DB::table('event_requests')
                ->where('id', (int) $orig->id)
                ->update([
                    'status'     => 'rescheduled',
                    'updated_at' => now(),
                ]);

            DB::table('gymnasium_schedules')
                ->where('event_request_id', (int) $orig->id)
                ->whereNull('deleted_at')
                ->update([
                    'status'     => 'cancelled',
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * When a reschedule request is rejected or cancelled, keep (or restore) the
     * original request and its gymnasium schedule slot.
     */
    public static function restoreOriginalOnFailure(int $rescheduleRequestId): void
    {
        $originals = DB::table('event_requests')
            ->where('rescheduled_to', $rescheduleRequestId)
            ->whereNull('deleted_at')
            ->get(['id', 'status', 'reviewed_at']);

        foreach ($originals as $orig) {
            $update = [
                'rescheduled_to'         => null,
                'rescheduled_date'       => null,
                'rescheduled_start_time' => null,
                'rescheduled_end_time'   => null,
                'updated_at'             => now(),
            ];

            if ($orig->status === 'rescheduled') {
                $hasSched = DB::table('gymnasium_schedules')
                    ->where('event_request_id', (int) $orig->id)
                    ->whereNull('deleted_at')
                    ->exists();

                if ($hasSched) {
                    $update['status'] = 'approved';

                    DB::table('gymnasium_schedules')
                        ->where('event_request_id', (int) $orig->id)
                        ->whereNull('deleted_at')
                        ->where('status', 'cancelled')
                        ->update([
                            'status'     => 'approved',
                            'updated_at' => now(),
                        ]);
                } else {
                    $update['status'] = $orig->reviewed_at !== null ? 'review' : 'pending';
                }
            }

            DB::table('event_requests')
                ->where('id', (int) $orig->id)
                ->update($update);
        }
    }

    /**
     * Self-heal any legacy rows where the original request was prematurely marked
     * 'rescheduled' before its child reschedule request was rejected or cancelled.
     */
    public static function healOrphanedReschedules(?int $organizerId = null): void
    {
        $query = DB::table('event_requests as orig')
            ->join('event_requests as child', 'orig.rescheduled_to', '=', 'child.id')
            ->where('orig.status', 'rescheduled')
            ->whereNull('orig.deleted_at')
            ->whereNull('child.deleted_at')
            ->whereIn('child.status', ['rejected', 'cancelled'])
            ->select('child.id as child_id');

        if ($organizerId !== null) {
            $query->where('orig.organizer_id', $organizerId);
        }

        $childIds = $query->pluck('child_id')->unique();

        foreach ($childIds as $childId) {
            self::restoreOriginalOnFailure((int) $childId);
        }
    }
}
