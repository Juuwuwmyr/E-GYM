<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    private function allLogs(): array
    {
        return [
            ['id'=>'8431','date'=>'Nov 30, 2026','time'=>'10:42 AM','user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'Request Approved',   'desc'=>'Approved REQ-2026-023 — Year-End Thanksgiving Program',          'ip'=>'192.168.1.5',  'type'=>'success'],
            ['id'=>'8430','date'=>'Nov 30, 2026','time'=>'10:38 AM','user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'Request Viewed',      'desc'=>'Viewed REQ-2026-024 — Barangay General Assembly details',        'ip'=>'192.168.1.5',  'type'=>'info'],
            ['id'=>'8429','date'=>'Nov 30, 2026','time'=>'10:15 AM','user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'Login',               'desc'=>'Admin user logged in successfully from 192.168.1.5',             'ip'=>'192.168.1.5',  'type'=>'info'],
            ['id'=>'8428','date'=>'Nov 29, 2026','time'=>'4:55 PM', 'user'=>'staff1@mgso.gov.ph', 'role'=>'Staff', 'action'=>'Request Rejected',    'desc'=>'Rejected REQ-2026-017 — Palarong Pambansa (schedule conflict)',  'ip'=>'192.168.1.12', 'type'=>'danger'],
            ['id'=>'8427','date'=>'Nov 29, 2026','time'=>'4:30 PM', 'user'=>'staff1@mgso.gov.ph', 'role'=>'Staff', 'action'=>'Schedule Updated',    'desc'=>'Updated Dec 20 event details — Municipal Foundation Day',        'ip'=>'192.168.1.12', 'type'=>'warning'],
            ['id'=>'8426','date'=>'Nov 29, 2026','time'=>'2:11 PM', 'user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'Settings Changed',    'desc'=>'Updated notification email to mgso@municipality.gov.ph',        'ip'=>'192.168.1.5',  'type'=>'warning'],
            ['id'=>'8425','date'=>'Nov 29, 2026','time'=>'1:00 PM', 'user'=>'staff1@mgso.gov.ph', 'role'=>'Staff', 'action'=>'Request Created',     'desc'=>'Manually created REQ-2026-022 — Municipal Sports Clinic',       'ip'=>'192.168.1.12', 'type'=>'info'],
            ['id'=>'8424','date'=>'Nov 28, 2026','time'=>'5:00 PM', 'user'=>'staff1@mgso.gov.ph', 'role'=>'Staff', 'action'=>'Logout',              'desc'=>'Staff user session ended normally',                              'ip'=>'192.168.1.12', 'type'=>'info'],
            ['id'=>'8423','date'=>'Nov 28, 2026','time'=>'9:00 AM', 'user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'User Created',        'desc'=>'Created new staff account: staff1@mgso.gov.ph',                 'ip'=>'192.168.1.5',  'type'=>'success'],
            ['id'=>'8422','date'=>'Nov 27, 2026','time'=>'3:22 PM', 'user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'Request Approved',    'desc'=>'Approved REQ-2026-019 — Christmas Community Program',           'ip'=>'192.168.1.5',  'type'=>'success'],
            ['id'=>'8421','date'=>'Nov 27, 2026','time'=>'1:10 PM', 'user'=>'staff1@mgso.gov.ph', 'role'=>'Staff', 'action'=>'Schedule Updated',    'desc'=>'Added event: Barangay Health Congress on Dec 07',               'ip'=>'192.168.1.12', 'type'=>'warning'],
            ['id'=>'8420','date'=>'Nov 26, 2026','time'=>'10:05 AM','user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'Login',               'desc'=>'Admin user logged in from 192.168.1.5',                          'ip'=>'192.168.1.5',  'type'=>'info'],
            ['id'=>'8419','date'=>'Nov 26, 2026','time'=>'9:50 AM', 'user'=>'unknown',             'role'=>'—',     'action'=>'Failed Login',        'desc'=>'Failed login attempt for admin@mgso.gov.ph (3rd attempt)',      'ip'=>'10.0.0.42',    'type'=>'danger'],
            ['id'=>'8418','date'=>'Nov 25, 2026','time'=>'4:00 PM', 'user'=>'admin@mgso.gov.ph',  'role'=>'Admin', 'action'=>'Request Created',     'desc'=>'Created REQ-2026-024 — Barangay General Assembly',              'ip'=>'192.168.1.5',  'type'=>'info'],
            ['id'=>'8417','date'=>'Nov 25, 2026','time'=>'11:30 AM','user'=>'staff1@mgso.gov.ph', 'role'=>'Staff', 'action'=>'Settings Changed',    'desc'=>'Updated booking rule: Min. advance days changed from 2 to 3',   'ip'=>'192.168.1.12', 'type'=>'warning'],
        ];
    }

    public function index(Request $request)
    {
        $logs = $this->allLogs();

        if ($request->filled('q')) {
            $q = strtolower(trim((string) $request->input('q')));
            if ($q !== '') {
                $logs = array_values(array_filter($logs, fn($l) =>
                    (isset($l['user']) && str_contains(strtolower($l['user']), $q)) ||
                    (isset($l['action']) && str_contains(strtolower($l['action']), $q)) ||
                    (isset($l['desc']) && str_contains(strtolower($l['desc']), $q))
                ));
            }
        }

        if ($request->filled('action')) {
            $action = (string) $request->input('action');
            $logs = array_values(array_filter($logs, fn($l) => isset($l['action']) && $l['action'] === $action));
        }

        if ($request->filled('type')) {
            $type = (string) $request->input('type');
            if (in_array($type, ['info', 'success', 'warning', 'danger'], true)) {
                $logs = array_values(array_filter($logs, fn($l) => isset($l['type']) && $l['type'] === $type));
            }
        }

        if ($request->filled('date')) {
            $ts = strtotime((string) $request->input('date'));
            if ($ts !== false) {
                $d = date('M d, Y', $ts);
                $logs = array_values(array_filter($logs, fn($l) => isset($l['date']) && $l['date'] === $d));
            }
        }

        return view('admin.logs.index', compact('logs'));
    }

    public function clear()
    {
        return redirect()->route('admin.logs.index')
            ->with('success', 'Logs older than 90 days have been cleared successfully.');
    }

    public function export()
    {
        $logs = $this->allLogs();
        $csv  = "ID,Date,Time,User,Role,Action,Description,IP,Type\n";

        foreach ($logs as $l) {
            $csv .= implode(',', array_map(function ($v) {
                $val = (string) ($v ?? '');
                // Prevent CSV/Excel formula injection
                if ($val !== '' && in_array($val[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                    $val = "'" . $val;
                }
                return '"' . str_replace('"', '""', $val) . '"';
            }, $l)) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="activity_logs_' . date('Ymd') . '.csv"',
        ]);
    }
}
