<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $action = $request->get('action');

        $query = AuditLog::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%");
                })->orWhere('model_type', 'like', "%{$search}%");
            });
        }

        if ($action) {
            $query->where('action', $action);
        }

        $auditLogs = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => AuditLog::count(),
            'today' => AuditLog::whereDate('created_at', today())->count(),
            'create' => AuditLog::where('action', 'create')->count(),
            'update' => AuditLog::where('action', 'update')->count(),
        ];

        return view('audit-logs.index', compact('auditLogs', 'stats'));
    }

    public function show(string $id)
    {
        $auditLog = AuditLog::findOrFail($id);
        return view('audit-logs.show', compact('auditLog'));
    }
}
