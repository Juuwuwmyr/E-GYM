<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DateRangeHelper
{
    private static array $endDateColumnCache = [];

    public static function hasEndDateColumn(string $table = 'gymnasium_schedules'): bool
    {
        if (!array_key_exists($table, self::$endDateColumnCache)) {
            try {
                self::$endDateColumnCache[$table] = Schema::hasColumn($table, 'end_date');
            } catch (\Throwable) {
                self::$endDateColumnCache[$table] = false;
            }
        }

        return self::$endDateColumnCache[$table];
    }

    /**
     * Filter rows whose [event_date, COALESCE(end_date, event_date)] range
     * overlaps [fromDate, toDate].
     */
    public static function applyDateOverlap(
        Builder $query,
        string $fromDate,
        ?string $toDate = null,
        string $table = 'gymnasium_schedules',
        string $prefix = ''
    ): Builder {
        $to       = $toDate ?: $fromDate;
        $startCol = $prefix . 'event_date';
        $endCol   = $prefix . 'end_date';

        if (!self::hasEndDateColumn($table)) {
            return $query->where($startCol, '<=', $to)->where($startCol, '>=', $fromDate);
        }

        return $query
            ->where($startCol, '<=', $to)
            ->whereRaw("COALESCE({$endCol}, {$startCol}) >= ?", [$fromDate]);
    }

    /**
     * Filter rows overlapping any day inside the given year/month.
     */
    public static function applyMonthOverlap(
        Builder $query,
        int $year,
        int $month,
        string $table = 'gymnasium_schedules',
        string $prefix = ''
    ): Builder {
        $monthStart = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $monthEnd   = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        return self::applyDateOverlap($query, $monthStart, $monthEnd, $table, $prefix);
    }

    /**
     * Filter rows that have not yet ended as of $fromDate (and optionally start on/before $maxStartDate).
     */
    public static function applyActiveOrFuture(
        Builder $query,
        string $fromDate,
        ?string $maxStartDate = null,
        string $table = 'gymnasium_schedules',
        string $prefix = ''
    ): Builder {
        $startCol = $prefix . 'event_date';
        $endCol   = $prefix . 'end_date';

        if (self::hasEndDateColumn($table)) {
            $query->whereRaw("COALESCE({$endCol}, {$startCol}) >= ?", [$fromDate]);
        } else {
            $query->where($startCol, '>=', $fromDate);
        }

        if ($maxStartDate !== null) {
            $query->where($startCol, '<=', $maxStartDate);
        }

        return $query;
    }

    /**
     * Return all day-of-month integers (1..31) in the target month covered by a row.
     */
    public static function expandRowDaysInMonth(object $row, int $year, int $month): array
    {
        if (!isset($row->event_date)) {
            return [];
        }

        $monthStart = Carbon::create($year, $month, 1)->startOfDay();
        $monthEnd   = $monthStart->copy()->endOfMonth()->startOfDay();

        $rowStart = Carbon::parse($row->event_date)->startOfDay();
        $rowEnd   = isset($row->end_date) && $row->end_date !== null && $row->end_date !== ''
            ? Carbon::parse($row->end_date)->startOfDay()
            : $rowStart->copy();

        if ($rowEnd->lt($rowStart)) {
            $rowEnd = $rowStart->copy();
        }

        $effectiveStart = $rowStart->gt($monthStart) ? $rowStart : $monthStart;
        $effectiveEnd   = $rowEnd->lt($monthEnd) ? $rowEnd : $monthEnd;

        if ($effectiveEnd->lt($effectiveStart)) {
            return [];
        }

        $days = [];
        $cur  = $effectiveStart->copy();
        while ($cur->lte($effectiveEnd)) {
            $days[] = (int) $cur->format('j');
            $cur->addDay();
        }

        return $days;
    }

    /**
     * Return Y-m-d date strings covered by a row, clamped to optional [clampFrom, clampTo].
     */
    public static function expandRowDateStrings(object $row, ?string $clampFrom = null, ?string $clampTo = null): array
    {
        if (!isset($row->event_date)) {
            return [];
        }

        $start = Carbon::parse($row->event_date)->startOfDay();
        $end   = isset($row->end_date) && $row->end_date !== null && $row->end_date !== ''
            ? Carbon::parse($row->end_date)->startOfDay()
            : $start->copy();

        if ($end->lt($start)) {
            $end = $start->copy();
        }

        if ($clampFrom !== null) {
            $cf = Carbon::parse($clampFrom)->startOfDay();
            if ($cf->gt($start)) {
                $start = $cf;
            }
        }
        if ($clampTo !== null) {
            $ct = Carbon::parse($clampTo)->startOfDay();
            if ($ct->lt($end)) {
                $end = $ct;
            }
        }

        if ($end->lt($start)) {
            return [];
        }

        $dates = [];
        $cur   = $start->copy();
        while ($cur->lte($end)) {
            $dates[] = $cur->toDateString();
            $cur->addDay();
        }

        return $dates;
    }

    /**
     * Format single day or date range consistently (e.g. "Dec 08, 2026" or "Dec 08 – Dec 12, 2026").
     */
    public static function formatDateRange(?string $startDate, ?string $endDate = null, string $singleFormat = 'M d, Y'): string
    {
        if (!isset($startDate) || $startDate === '') {
            return '—';
        }

        $start = Carbon::parse($startDate);
        if (!isset($endDate) || $endDate === '') {
            return $start->format($singleFormat);
        }

        $end = Carbon::parse($endDate);
        if ($end->lte($start)) {
            return $start->format($singleFormat);
        }

        if ($start->format('Y') === $end->format('Y')) {
            return $start->format('M d') . ' – ' . $end->format('M d, Y');
        }

        return $start->format($singleFormat) . ' – ' . $end->format($singleFormat);
    }

    /**
     * Return the first active ('approved' or 'reserved') schedule occupying any
     * date inside [$fromDate, $toDate], or null if every date is free.
     */
    public static function findOccupiedSchedule(
        string $fromDate,
        ?string $toDate = null,
        ?int $excludeEventRequestId = null,
        ?int $excludeScheduleId = null
    ): ?object {
        $q = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereIn('status', ['approved', 'reserved'])
            ->orderBy('event_date')
            ->orderBy('start_time');

        if ($excludeEventRequestId !== null) {
            $q->where(function ($sub) use ($excludeEventRequestId) {
                $sub->whereNull('event_request_id')
                    ->orWhere('event_request_id', '!=', $excludeEventRequestId);
            });
        }

        if ($excludeScheduleId !== null) {
            $q->where('id', '!=', $excludeScheduleId);
        }

        if (Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
            $q->whereNull('archived_at');
        }

        self::applyDateOverlap($q, $fromDate, $toDate);

        $cols = ['id', 'event_title', 'event_date', 'start_time', 'end_time', 'status'];
        if (self::hasEndDateColumn('gymnasium_schedules')) {
            $cols[] = 'end_date';
        }

        return $q->first($cols);
    }

    /**
     * Build a 'Y-m-d' keyed map of active ('approved' or 'reserved') bookings
     * within [$fromBound, $toBound] for calendar UI conflict checks.
     */
    public static function occupiedDatesMap(string $fromBound, string $toBound): array
    {
        $map = [];
        try {
            $cols = ['event_date', 'event_title', 'start_time', 'end_time', 'status'];
            if (self::hasEndDateColumn('gymnasium_schedules')) {
                $cols[] = 'end_date';
            }

            $q = DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereIn('status', ['approved', 'reserved'])
                ->select($cols)
                ->orderBy('event_date')
                ->orderBy('start_time');

            self::applyActiveOrFuture($q, $fromBound, $toBound);
            if (Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
                $q->whereNull('archived_at');
            }

            foreach ($q->get() as $row) {
                $timeStr = date('g:i A', strtotime($row->start_time))
                    . ' – '
                    . date('g:i A', strtotime($row->end_time));

                foreach (self::expandRowDateStrings($row, $fromBound, $toBound) as $d) {
                    if (!isset($map[$d])) {
                        $map[$d] = [];
                    }
                    $map[$d][] = [
                        'title'  => $row->event_title,
                        'time'   => $timeStr,
                        'status' => $row->status,
                    ];
                }
            }
        } catch (\Throwable) {}

        return $map;
    }
}
