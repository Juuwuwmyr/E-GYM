<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$type, $dateFrom, $dateTo, $status] = $this->resolveFilters($request);

        $summary   = $this->getSummary($dateFrom, $dateTo);
        $data      = $this->getData($type, $dateFrom, $dateTo, $status);

        // AJAX request — return JSON only
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $theadHtml = view('admin.reports.partials.thead', compact('type'))->render();
            $rowsHtml  = view('admin.reports.partials.rows',  compact('data', 'type'))->render();
            $cardsHtml = view('admin.reports.partials.cards', compact('data', 'type'))->render();

            return response()->json([
                'rows_html'      => $rowsHtml,
                'thead_html'     => $theadHtml,
                'cards_html'     => $cardsHtml,
                'summary'        => $summary,
                'count'          => count($data),
                'type_label'     => $type === 'schedule' ? 'Gymnasium Schedule' : 'Event Requests',
                'date_from_label'=> \Carbon\Carbon::parse($dateFrom)->format('M d, Y'),
                'date_to_label'  => \Carbon\Carbon::parse($dateTo)->format('M d, Y'),
            ]);
        }

        return view('admin.reports.index', compact('summary', 'data', 'type', 'dateFrom', 'dateTo', 'status'));
    }

    public function export(Request $request)
    {
        [$type, $dateFrom, $dateTo, $status] = $this->resolveFilters($request);

        $data = $this->getData($type, $dateFrom, $dateTo, $status);

        $filename = 'mgso-report-' . $type . '-' . $dateFrom . '-to-' . $dateTo . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $csv = $this->buildCsv($type, $data);

        return response($csv, 200, $headers);
    }

    // ── Helpers ───────────────────────────────────────────────

    /** Normalize query filters cleanly even when ConvertEmptyStringsToNull sends null. */
    private function resolveFilters(Request $request): array
    {
        $type = $request->input('type') === 'schedule' ? 'schedule' : 'requests';

        $parseDate = static function (?string $raw, string $fallback): string {
            $val = trim((string) ($raw ?? ''));
            if ($val === '') {
                return $fallback;
            }
            try {
                return \Carbon\Carbon::parse($val)->format('Y-m-d');
            } catch (\Throwable) {
                return $fallback;
            }
        };

        $dateFrom = $parseDate($request->input('date_from'), now()->startOfMonth()->format('Y-m-d'));
        $dateTo   = $parseDate($request->input('date_to'), now()->format('Y-m-d'));
        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $status = trim((string) ($request->input('status') ?? ''));

        return [$type, $dateFrom, $dateTo, $status];
    }

    private function getSummary(string $from, string $to): array
    {
        $base = DB::table('event_requests')
            ->whereNull('deleted_at')
            ->whereBetween('event_date', [$from, $to]);

        return [
            'total'     => (clone $base)->count(),
            'approved'  => (clone $base)->where('status', 'approved')->count(),
            'rejected'  => (clone $base)->where('status', 'rejected')->count(),
            'pending'   => (clone $base)->whereIn('status', ['pending', 'review'])->count(),
            'cancelled' => (clone $base)->where('status', 'cancelled')->count(),
            'completed' => (clone $base)->where('status', 'completed')->count(),
            'scheduled' => DB::table('gymnasium_schedules')
                ->whereNull('deleted_at')
                ->whereBetween('event_date', [$from, $to])
                ->count(),
        ];
    }

    private function getData(string $type, string $from, string $to, ?string $status = ''): array
    {
        if ($type === 'schedule') {
            return $this->getScheduleData($from, $to, $status);
        }
        return $this->getRequestsData($from, $to, $status);
    }

    private function getRequestsData(string $from, string $to, ?string $status = ''): array
    {
        $select = [
            'r.id', 'r.reference_number', 'r.event_name', 'r.event_purpose',
            'r.event_date', 'r.start_time', 'r.end_time',
            'r.expected_attendees', 'r.status', 'r.created_at',
            'r.admin_remarks', 'r.rejection_reason',
            'u.name as organizer',
        ];
        $select[] = Schema::hasColumn('users', 'phone') ? 'u.phone as phone' : DB::raw('NULL as phone');

        $q = DB::table('event_requests as r')
            ->leftJoin('users as u', 'r.organizer_id', '=', 'u.id')
            ->whereNull('r.deleted_at')
            ->whereBetween('r.event_date', [$from, $to])
            ->orderBy('r.event_date')
            ->orderByDesc('r.created_at')
            ->select($select);

        if ($status !== null && $status !== '') {
            $q->where('r.status', $status);
        }

        return $q->get()->map(fn($r) => (array) $r)->toArray();
    }

    private function getScheduleData(string $from, string $to, ?string $status = ''): array
    {
        $q = DB::table('gymnasium_schedules')
            ->whereNull('deleted_at')
            ->whereBetween('event_date', [$from, $to])
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->select('id', 'event_title', 'organizer_name', 'event_date', 'start_time', 'end_time', 'status', 'notes', 'created_at');

        if ($status !== null && $status !== '') {
            $q->where('status', $status);
        }

        return $q->get()->map(fn($r) => (array) $r)->toArray();
    }

    private function buildCsv(string $type, array $data): string
    {
        if (empty($data)) return "No data found.\n";

        if ($type === 'schedule') {
            $headers = ['ID', 'Event Title', 'Organizer', 'Date', 'Start Time', 'End Time', 'Status', 'Notes', 'Created At'];
            $rows    = array_map(fn($r) => [
                $r['id'], $r['event_title'], $r['organizer_name'] ?? '—',
                $r['event_date'], $r['start_time'], $r['end_time'],
                ucfirst($r['status']), str_replace(["\n","\r"], ' ', $r['notes'] ?? ''),
                $r['created_at'],
            ], $data);
        } else {
            $headers = ['Ref #', 'Event Name', 'Purpose', 'Organizer', 'Phone', 'Date', 'Time', 'Attendees', 'Status', 'Admin Remarks', 'Submitted'];
            $rows    = array_map(fn($r) => [
                $r['reference_number'],
                str_replace(['"',','], '', $r['event_name']),
                $r['event_purpose'] ?? '—',
                $r['organizer'] ?? '—',
                $r['phone'] ?? '—',
                $r['event_date'],
                date('g:i A', strtotime($r['start_time'])) . ' – ' . date('g:i A', strtotime($r['end_time'])),
                $r['expected_attendees'] ?? '—',
                ucfirst($r['status']),
                str_replace(["\n","\r",'"'], ' ', $r['admin_remarks'] ?? ''),
                \Carbon\Carbon::parse($r['created_at'])->format('M d, Y'),
            ], $data);
        }

        $out = implode(',', $headers) . "\n";
        foreach ($rows as $row) {
            $out .= implode(',', array_map(fn($v) => '"' . str_replace('"', '""', $v) . '"', $row)) . "\n";
        }
        return $out;
    }
}
