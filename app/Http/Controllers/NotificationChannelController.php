<?php

namespace App\Http\Controllers;

use App\Models\NotificationChannel;
use Illuminate\Http\Request;

class NotificationChannelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = NotificationChannel::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $notificationChannels = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => NotificationChannel::count(),
            'active' => NotificationChannel::where('is_active', true)->count(),
            'inactive' => NotificationChannel::where('is_active', false)->count(),
            'templates' => \App\Models\NotificationTemplate::count(),
        ];

        return view('notification-channels.index', compact('notificationChannels', 'stats'));
    }

    public function create()
    {
        return view('notification-channels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:50|unique:notification_channels,slug',
            'is_active' => 'boolean',
        ]);

        NotificationChannel::create($validated);

        session()->flash('success', 'Channel notifikasi berhasil ditambahkan.');
        return redirect()->route('notification-channels.index');
    }

    public function show(string $id)
    {
        $notificationChannel = NotificationChannel::findOrFail($id);
        return view('notification-channels.show', compact('notificationChannel'));
    }

    public function edit(string $id)
    {
        $notificationChannel = NotificationChannel::findOrFail($id);
        return view('notification-channels.edit', compact('notificationChannel'));
    }

    public function update(Request $request, string $id)
    {
        $notificationChannel = NotificationChannel::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:50|unique:notification_channels,slug,' . $channel->id,
            'is_active' => 'boolean',
        ]);

        $channel->update($validated);

        session()->flash('success', 'Channel notifikasi berhasil diperbarui.');
        return redirect()->route('notification-channels.index');
    }

    public function destroy(string $id)
    {
        $notificationChannel = NotificationChannel::findOrFail($id);
        $channel->delete();

        session()->flash('success', 'Channel notifikasi berhasil dihapus.');
        return redirect()->route('notification-channels.index');
    }
}
