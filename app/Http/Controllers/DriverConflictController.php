<?php

namespace App\Http\Controllers;

use App\Models\DriverConflict;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverConflictController extends Controller
{
    public function index()
    {
        $driverConflicts = DriverConflict::with('driver')->paginate(15);
        $stats = [
            'total' => DriverConflict::count(),
            'pending' => DriverConflict::where('resolved', false)->count(),
            'resolved' => DriverConflict::where('resolved', true)->count(),
            'double_booking' => DriverConflict::where('conflict_type', 'double_booking')->count(),
        ];
        return view('driver-conflicts.index', compact('driverConflicts', 'stats'));
    }

    public function create()
    {
        $drivers = Driver::all();
        return view('driver-conflicts.create', compact('drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'conflict_type' => 'required|in:double_booking,license_expired,blacklisted,unavailable',
            'description' => 'required|string',
            'resolved' => 'boolean',
        ]);

        $validated['resolved'] = $validated['resolved'] ?? false;

        DriverConflict::create($validated);

        session()->flash('success', 'Driver Conflict berhasil ditambahkan.');
        return redirect()->route('driver-conflicts.index');
    }

    public function show(string $id)
    {
        $driverConflict = DriverConflict::with('driver')->findOrFail($id);
        $conflict = $driverConflict; // alias for view compatibility
        return view('driver-conflicts.show', compact('conflict'));
    }

    public function edit(string $id)
    {
        $driverConflict = DriverConflict::findOrFail($id);
        $drivers = Driver::all();
        return view('driver-conflicts.edit', compact('driverConflict', 'drivers'));
    }

    public function update(Request $request, string $id)
    {
        $driverConflict = DriverConflict::findOrFail($id);

        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'conflict_type' => 'required|in:double_booking,license_expired,blacklisted,unavailable',
            'description' => 'required|string',
            'resolved' => 'boolean',
        ]);

        $validated['resolved'] = $validated['resolved'] ?? false;

        $driverConflict->update($validated);

        session()->flash('success', 'Driver Conflict berhasil diperbarui.');
        return redirect()->route('driver-conflicts.index');
    }

    public function destroy(string $id)
    {
        $driverConflict = DriverConflict::findOrFail($id);
        $driverConflict->delete();

        session()->flash('success', 'Driver Conflict berhasil dihapus.');
        return redirect()->route('driver-conflicts.index');
    }
}
