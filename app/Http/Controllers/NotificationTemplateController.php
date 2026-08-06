<?php

namespace App\Http\Controllers;

use App\Models\NotificationTemplate;
use App\Models\NotificationChannel;
use Illuminate\Http\Request;

class NotificationTemplateController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $channelId = $request->get('channel_id');

        $query = NotificationTemplate::with('channel');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($channelId) {
            $query->where('channel_id', $channelId);
        }

        $notificationTemplates = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => NotificationTemplate::count(),
            'channels' => NotificationTemplate::distinct('channel_id')->count('channel_id'),
            'avg_length' => (int) round(NotificationTemplate::avg(\DB::raw('LENGTH(body)')) ?? 0),
            'today' => NotificationTemplate::whereDate('created_at', today())->count(),
            'latest' => NotificationTemplate::latest()->first()?->name ?? '-',
        ];

        $channels = NotificationChannel::orderBy('name')->get();

        return view('notification-templates.index', compact('notificationTemplates', 'stats', 'channels'));
    }

    public function create()
    {
        $channels = NotificationChannel::all();
        return view('notification-templates.create', compact('channels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'channel_id' => 'required|exists:notification_channels,id',
            'name' => 'required|string|max:100',
            'body' => 'required|string',
        ]);

        NotificationTemplate::create($validated);

        session()->flash('success', 'Template notifikasi berhasil ditambahkan.');
        return redirect()->route('notification-templates.index');
    }

    public function show(string $id)
    {
        $notificationTemplate = NotificationTemplate::with('channel')->findOrFail($id);
        return view('notification-templates.show', compact('notificationTemplate'));
    }

    public function edit(string $id)
    {
        $notificationTemplate = NotificationTemplate::findOrFail($id);
        $channels = NotificationChannel::all();
        return view('notification-templates.edit', compact('notificationTemplate', 'channels'));
    }

    public function update(Request $request, string $id)
    {
        $notificationTemplate = NotificationTemplate::findOrFail($id);

        $validated = $request->validate([
            'channel_id' => 'required|exists:notification_channels,id',
            'name' => 'required|string|max:100',
            'body' => 'required|string',
        ]);

        $notificationTemplate->update($validated);

        session()->flash('success', 'Template notifikasi berhasil diperbarui.');
        return redirect()->route('notification-templates.index');
    }

    public function destroy(string $id)
    {
        $notificationTemplate = NotificationTemplate::findOrFail($id);
        $notificationTemplate->delete();

        session()->flash('success', 'Template notifikasi berhasil dihapus.');
        return redirect()->route('notification-templates.index');
    }
}
