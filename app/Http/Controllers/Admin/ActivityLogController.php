<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ActivityLogController extends AdminController
{
    /**
     * Display a listing of activity logs
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        // Filter by module
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter by user type
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        // Filter by action/method
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by user search
        if ($request->filled('user_search')) {
            $search = $request->user_search;
            $query->where(function($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                  ->orWhere('user_email', 'like', "%{$search}%");
            });
        }

        // Filter by route search
        if ($request->filled('route_search')) {
            $query->where('route', 'like', "%{$request->route_search}%");
        }

        $activityLogs = $query->paginate(50);

        $data = [
            'activityLogs' => $activityLogs,
            'modules' => ['admin', 'api', 'web'],
            'userTypes' => [USER_TYPE_ADMIN, USER_TYPE_EMPLOYER, USER_TYPE_SEEKER],
            'actions' => ['GET', 'POST', 'PUT', 'DELETE', 'PATCH'],
        ];

        return view('admin.activity_log.index', $data);
    }

    /**
     * Show the details of a specific activity log
     */
    public function show($id)
    {
        $activityLog = ActivityLog::with('user')->findOrFail($id);
        
        // Decode request data if it exists
        if ($activityLog->request_data) {
            $activityLog->request_data = is_string($activityLog->request_data) 
                ? json_decode($activityLog->request_data, true) 
                : $activityLog->request_data;
        }

        return view('admin.activity_log.show', compact('activityLog'));
    }
}
