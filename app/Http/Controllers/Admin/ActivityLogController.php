<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        // Eager loading user, dokumentasi, dan folder
        $logs = ActivityLog::with(['user', 'dokumentasi', 'folder'])->latest()->paginate(20);

        return view('admin.activity_logs.index', compact('logs'));
    }
}