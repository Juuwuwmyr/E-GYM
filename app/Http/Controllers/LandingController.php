<?php

namespace App\Http\Controllers;

use App\Support\DateRangeHelper;
use App\Support\SystemSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LandingController extends Controller
{
    public function index()
    {
        // Redirect already-logged-in users to their dashboard
        if (session('admin_logged_in') && session('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        if (session('organizer_id')) {
            return redirect()->route('organizer.dashboard');
        }

        // ── Maintenance mode blocks public access ──────────────────
        $sys = SystemSettings::all();

        if (($sys['maintenance'] ?? '0') === '1') {
            return response()->view('maintenance', ['settings' => $sys], 503);
        }

        // ── Live stats from the DB ──────────────────────────────────
        $stats = $this->resolveStats();

        // ── Upcoming approved/reserved schedules ───────────────────
        $showSchedule = ($sys['public_schedule'] ?? '1') === '1';
        $schedules    = $showSchedule ? $this->resolveSchedules() : [];

        // ── Contact / office info from system_settings ─────────────
        $settings = array_merge($this->resolveSettings(), [
            'system_name' => $sys['system_name'] ?? 'MGSO-GymSched',
            'description' => $sys['description'] ?? '',
        ]);

        return view('welcome', compact('stats', 'schedules', 'settings', 'showSchedule'));
    }

    // ── Helpers ────────────────────────────────────────────────────

    private function resolveStats(): array
    {
        $defaults = [
            'total_requests' => 0,
            'approved'       => 0,
            'pending'        => 0,
            'scheduled'      => 0,
        ];

        try {
            if (! Schema::hasTable('event_requests')) {
                return $defaults;
            }

            return [
                'total_requests' => DB::table('event_requests')->whereNull('deleted_at')->count(),
                'approved'       => DB::table('event_requests')->where('status', 'approved')->whereNull('deleted_at')->count(),
                'pending'        => DB::table('event_requests')->whereIn('status', ['pending', 'review'])->whereNull('deleted_at')->count(),
                'scheduled'      => DB::table('gymnasium_schedules')->whereNull('deleted_at')->count(),
            ];
        } catch (\Throwable) {
            return $defaults;
        }
    }

    private function resolveSchedules(): array
    {
        try {
            if (! Schema::hasTable('gymnasium_schedules')) {
                return $this->fallbackSchedules();
            }

            $q = DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereIn('status', ['approved', 'reserved'])
                ->orderBy('event_date')
                ->orderBy('start_time')
                ->limit(8);
            DateRangeHelper::applyActiveOrFuture($q, now()->toDateString());
            if (Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
                $q->whereNull('archived_at');
            }
            $rows = $q->get();

            if ($rows->isEmpty()) {
                return $this->fallbackSchedules();
            }

            return $rows->map(fn($r) => [
                'date'         => isset($r->event_date) ? DateRangeHelper::formatDateRange($r->event_date, $r->end_date ?? null, 'M d') : '—',
                'raw_date'     => $r->event_date ?? null,
                'raw_end_date' => $r->end_date ?? null,
                'day'          => isset($r->event_date) ? \Carbon\Carbon::parse($r->event_date)->format('D') : '',
                'time'   => (isset($r->start_time) && isset($r->end_time))
                    ? date('g:i A', strtotime($r->start_time)) . ' – ' . date('g:i A', strtotime($r->end_time))
                    : '—',
                'title'  => isset($r->event_title) ? $r->event_title : 'Untitled Event',
                'org'    => isset($r->organizer_name) ? $r->organizer_name : '—',
                'status' => isset($r->status) ? $r->status : 'approved',
            ])->toArray();

        } catch (\Throwable) {
            return $this->fallbackSchedules();
        }
    }

    /** Used when the DB is empty or unavailable so the page never shows blank. */
    private function fallbackSchedules(): array
    {
        return [
            ['date' => 'Dec 03', 'day' => 'Thu', 'time' => '8:00 AM – 12:00 PM', 'title' => 'Barangay Sports Assembly',       'org' => 'Barangay Council',        'status' => 'approved'],
            ['date' => 'Dec 07', 'day' => 'Mon', 'time' => '1:00 PM – 5:00 PM',  'title' => 'Municipal Volleyball Tournament', 'org' => 'MGSO Sports Division',    'status' => 'approved'],
            ['date' => 'Dec 10', 'day' => 'Thu', 'time' => '8:00 AM – 6:00 PM',  'title' => 'Year-End Community Program',      'org' => "Mayor's Office",          'status' => 'approved'],
            ['date' => 'Dec 14', 'day' => 'Mon', 'time' => '9:00 AM – 12:00 PM', 'title' => 'Civic Orientation Seminar',       'org' => 'DILG Municipal Office',   'status' => 'reserved'],
            ['date' => 'Dec 17', 'day' => 'Thu', 'time' => '1:00 PM – 4:00 PM',  'title' => 'Graduation Ceremony Rehearsal',   'org' => 'DepEd District Office',   'status' => 'approved'],
            ['date' => 'Dec 20', 'day' => 'Sun', 'time' => '7:00 AM – 9:00 PM',  'title' => 'Municipal Foundation Day',        'org' => "Mayor's Office",          'status' => 'approved'],
            ['date' => 'Dec 21', 'day' => 'Mon', 'time' => '8:00 AM – 12:00 PM', 'title' => 'Livelihood Training Program',     'org' => 'DOLE Municipal Office',   'status' => 'approved'],
            ['date' => 'Dec 24', 'day' => 'Thu', 'time' => '4:00 PM – 10:00 PM', 'title' => 'Christmas Community Program',     'org' => 'Municipal Social Welfare', 'status' => 'approved'],
        ];
    }

    private function resolveSettings(): array
    {
        $defaults = [
            'facility_name'  => 'Mena G. Valencia Gymnasium',
            'office_name'    => 'Municipal General Services Office (MGSO)',
            'office_address' => 'Municipal Hall, Naujan, Oriental Mindoro',
            'office_phone'   => '(043) 000-0000',
            'office_email'   => 'mgso@municipality.gov.ph',
            'office_hours'   => 'Monday – Friday, 8:00 AM – 5:00 PM',
        ];

        try {
            if (! Schema::hasTable('system_settings')) {
                return $defaults;
            }

            $rows = DB::table('system_settings')
                ->whereIn('key', array_keys($defaults))
                ->pluck('value', 'key')
                ->toArray();

            return array_merge($defaults, $rows);
        } catch (\Throwable) {
            return $defaults;
        }
    }
}
