<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;

class AdminAuditLogController extends Controller
{
    public function index()
    {
        $logs = AuditLog::with('user')->latest()->take(100)->get();

        return view('admin.audit-logs.index', compact('logs'));
    }
}
