<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $search = request('search');
        $type = request('type');
        $status = request('status');

        $notifications = Notification::query()
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($type, fn($q) => $q->where('type', $type))
            ->when($status === 'read', fn($q) => $q->whereNotNull('read_at'))
            ->when($status === 'unread', fn($q) => $q->whereNull('read_at'))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Notification::count(),
            'unread' => Notification::whereNull('read_at')->count(),
            'read' => Notification::whereNotNull('read_at')->count(),
            'today' => Notification::whereDate('created_at', today())->count(),
        ];

        return view('notifications.index', compact('notifications', 'stats'));
    }

    public function create()
    {
        return view('notifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:booking_reminder,payment_due,maintenance_due,vendor_settlement,system',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Notification::create($validated);

        session()->flash('success', 'Notifikasi berhasil ditambahkan.');
        return redirect()->route('notifications.index');
    }

    public function markAllRead()
    {
        Notification::whereNull('read_at')->update(['read_at' => now()]);
        session()->flash('success', 'Semua notifikasi ditandai dibaca.');
        return redirect()->back();
    }

    public function markRead(string $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['read_at' => now()]);
        return redirect()->back();
    }

    public function show(string $id)
    {
        $notification = Notification::findOrFail($id);
        return view('notifications.show', compact('notification'));
    }

    public function edit(string $id)
    {
        $notification = Notification::findOrFail($id);
        return view('notifications.edit', compact('notification'));
    }

    public function update(Request $request, string $id)
    {
        $notification = Notification::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:booking_reminder,payment_due,maintenance_due,vendor_settlement,system',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $notification->update($validated);

        session()->flash('success', 'Notifikasi berhasil diperbarui.');
        return redirect()->route('notifications.index');
    }

    public function destroy(string $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        session()->flash('success', 'Notifikasi berhasil dihapus.');
        return redirect()->route('notifications.index');
    }
}
