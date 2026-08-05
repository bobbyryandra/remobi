<?php

namespace App\Http\Controllers;

use App\Models\NotificationLog;
use Illuminate\Http\Request;

class NotificationLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = NotificationLog::with('channel');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('recipient', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $notificationLogs = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => NotificationLog::count(),
            'sent' => NotificationLog::where('status', 'sent')->count(),
            'pending' => NotificationLog::where('status', 'pending')->count(),
            'failed' => NotificationLog::where('status', 'failed')->count(),
        ];

        return view('notification-logs.index', compact('notificationLogs', 'stats'));
    }

    public function show(string $id)
    {
        $notificationLog = NotificationLog::with('channel')->findOrFail($id);
        return view('notification-logs.show', compact('notificationLog'));
    }
}
