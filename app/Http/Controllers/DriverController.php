<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::paginate(15);
        $stats = [
            'total' => Driver::count(),
            'active' => Driver::where('status', 'aktif')->count(),
            'cuti' => Driver::where('status', 'cuti')->count(),
            'nonaktif' => Driver::where('status', 'nonaktif')->count(),
        ];
        $title = 'Driver';
        return view('drivers.index', compact('drivers', 'stats', 'title'));
    }

    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_sim' => 'required|string|max:32|unique:drivers,no_sim',
            'telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'shift' => 'required|in:pagi,malam,flexible',
            'tarif_harian' => 'nullable|numeric|min:0',
            'tarif_overtime' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,cuti,nonaktif',
        ]);

        Driver::create($validated);

        session()->flash('success', 'Driver berhasil ditambahkan.');
        return redirect()->route('drivers.index');
    }

    public function show(string $id)
    {
        $driver = Driver::findOrFail($id);
        return view('drivers.show', compact('driver'));
    }

    public function edit(string $id)
    {
        $driver = Driver::findOrFail($id);
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, string $id)
    {
        $driver = Driver::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_sim' => 'required|string|max:32|unique:drivers,no_sim,' . $driver->id,
            'telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'shift' => 'required|in:pagi,malam,flexible',
            'tarif_harian' => 'nullable|numeric|min:0',
            'tarif_overtime' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,cuti,nonaktif',
        ]);

        $driver->update($validated);

        session()->flash('success', 'Driver berhasil diperbarui.');
        return redirect()->route('drivers.index');
    }

    public function destroy(string $id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();

        session()->flash('success', 'Driver berhasil dihapus.');
        return redirect()->route('drivers.index');
    }
}
