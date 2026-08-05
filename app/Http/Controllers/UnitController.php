<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::paginate(15);
        $stats = [
            'total' => Unit::count(),
            'available' => Unit::where('status', 'available')->count(),
            'rented' => Unit::where('status', 'rented')->count(),
            'maintenance' => Unit::where('status', 'maintenance')->count(),
        ];
        $title = 'Armada';
        return view('units.index', compact('units', 'stats', 'title'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:units,plat_nomor',
            'merk' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:2000|max:2030',
            'warna' => 'nullable|string|max:50',
            'harga_perolehan' => 'nullable|numeric',
            'metode_beli' => 'nullable|in:cash,kredit',
            'ownership_type' => 'required|in:owned,vendor',
            'status' => 'required|in:available,rented,maintenance,retired,sold',
            'km_sekarang' => 'nullable|integer|min:0',
        ]);

        Unit::create($validated);

        session()->flash('success', 'Unit berhasil ditambahkan.');
        return redirect()->route('units.index');
    }

    public function show(string $id)
    {
        $unit = Unit::findOrFail($id);
        return view('units.show', compact('unit'));
    }

    public function edit(string $id)
    {
        $unit = Unit::findOrFail($id);
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, string $id)
    {
        $unit = Unit::findOrFail($id);

        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:units,plat_nomor,' . $unit->id,
            'merk' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:2000|max:2030',
            'warna' => 'nullable|string|max:50',
            'harga_perolehan' => 'nullable|numeric',
            'metode_beli' => 'nullable|in:cash,kredit',
            'ownership_type' => 'required|in:owned,vendor',
            'status' => 'required|in:available,rented,maintenance,retired,sold',
            'km_sekarang' => 'nullable|integer|min:0',
        ]);

        $unit->update($validated);

        session()->flash('success', 'Unit berhasil diperbarui.');
        return redirect()->route('units.index');
    }

    public function destroy(string $id)
    {
        $unit = Unit::findOrFail($id);
        $unit->delete();

        session()->flash('success', 'Unit berhasil dihapus.');
        return redirect()->route('units.index');
    }
}
