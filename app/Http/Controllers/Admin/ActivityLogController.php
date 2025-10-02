<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    /**
     * Display the activity log index page
     */
    public function index(Request $request)
    {
        // Check admin access
        if (!auth()->check() || auth()->user()->role !== 'clmd_coordinator') {
            abort(403, 'Access denied. CLMD privileges required.');
        }

        $query = ActivityLog::with('user')->latest();

        // Apply filters
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('resource_type')) {
            $query->where('resource_type', $request->resource_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('user_name', 'like', "%{$search}%")
                  ->orWhere('resource_name', 'like', "%{$search}%");
            });
        }

        $activities = $query->paginate(20)->withQueryString();

        // Get filter options
        $actions = ActivityLog::distinct()->pluck('action')->sort()->values();
        $resourceTypes = ActivityLog::distinct()->pluck('resource_type')->filter()->sort()->values();
        $users = User::select('id', 'name', 'email')->orderBy('name')->get();

        return view('admin.activity-logs.index', compact('activities', 'actions', 'resourceTypes', 'users'));
    }

    /**
     * Show detailed view of a specific activity
     */
    public function show(ActivityLog $activityLog)
    {
        // Check admin access
        if (!auth()->check() || auth()->user()->role !== 'clmd_coordinator') {
            abort(403, 'Access denied. CLMD privileges required.');
        }

        return view('admin.activity-logs.show', compact('activityLog'));
    }

    /**
     * Get activity statistics for dashboard
     */
    public function getStats(Request $request)
    {
        // Check admin access
        if (!auth()->check() || auth()->user()->role !== 'clmd_coordinator') {
            abort(403, 'Access denied. CLMD privileges required.');
        }

        $days = $request->get('days', 7);
        
        $stats = [
            'total_activities' => ActivityLog::where('created_at', '>=', now()->subDays($days))->count(),
            'login_count' => ActivityLog::where('action', 'login')->where('created_at', '>=', now()->subDays($days))->count(),
            'upload_count' => ActivityLog::where('action', 'upload')->where('created_at', '>=', now()->subDays($days))->count(),
            'assessment_count' => ActivityLog::where('action', 'assess')->where('created_at', '>=', now()->subDays($days))->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Export activity logs to CSV
     */
    public function export(Request $request)
    {
        // Check admin access
        if (!auth()->check() || auth()->user()->role !== 'clmd_coordinator') {
            abort(403, 'Access denied. CLMD privileges required.');
        }

        $query = ActivityLog::with('user')->latest();

        // Apply same filters as index
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('resource_type')) {
            $query->where('resource_type', $request->resource_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('user_name', 'like', "%{$search}%")
                  ->orWhere('resource_name', 'like', "%{$search}%");
            });
        }

        $activities = $query->get();

        $filename = 'activity_logs_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($activities) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Date & Time',
                'User Name',
                'User Email',
                'User Role',
                'Action',
                'Resource Type',
                'Resource Name',
                'Description',
                'IP Address',
                'User Agent'
            ]);

            // CSV data
            foreach ($activities as $activity) {
                fputcsv($file, [
                    $activity->created_at->format('Y-m-d H:i:s'),
                    $activity->user_name,
                    $activity->user_email,
                    $activity->user_role,
                    $activity->formatted_action,
                    $activity->formatted_resource_type,
                    $activity->resource_name,
                    $activity->description,
                    $activity->ip_address,
                    $activity->user_agent
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
