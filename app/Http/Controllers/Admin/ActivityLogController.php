<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('activity_logs')->orderByDesc('created_at');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('action', 'like', "%$q%")
                  ->orWhere('description', 'like', "%$q%")
                  ->orWhere('actor_name', 'like', "%$q%")
                  ->orWhere('actor_email', 'like', "%$q%");
            });
        }

        if ($request->filled('type')) {
            $query->where('log_type', $request->type);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->limit(100)->get();

        $stats = [
            'today'  => DB::table('activity_logs')->whereDate('created_at', now()->toDateString())->count(),
            'week'   => DB::table('activity_logs')->where('created_at', '>=', now()->startOfWeek())->count(),
            'month'  => DB::table('activity_logs')->where('created_at', '>=', now()->startOfMonth())->count(),
            'total'  => DB::table('activity_logs')->count(),
        ];

        return view('admin.logs.index', compact('logs', 'stats'));
    }

    public function export()
    {
        $logs = DB::table('activity_logs')->orderByDesc('created_at')->get();

        $csv = "ID,Date,Actor,Email,Action,Module,Description,IP,Type\n";
        foreach ($logs as $l) {
            $csv .= implode(',', [
                $l->id,
                $l->created_at,
                '"' . ($l->actor_name ?? '') . '"',
                $l->actor_email ?? '',
                '"' . $l->action . '"',
                '"' . ($l->module ?? '') . '"',
                '"' . str_replace('"', '""', $l->description) . '"',
                $l->ip_address ?? '',
                $l->log_type,
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="activity_logs_' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    public function clear(Request $request)
    {
        $deleted = DB::table('activity_logs')
            ->where('created_at', '<', now()->subDays(30))
            ->delete();

        ActivityLogger::admin($request, 'Logs Cleared', 'Activity Logs',
            "Cleared {$deleted} log entries older than 30 days.", 'warning');

        return redirect()->route('admin.logs.index')
            ->with('success', 'Logs older than 30 days have been cleared.');
    }
}
