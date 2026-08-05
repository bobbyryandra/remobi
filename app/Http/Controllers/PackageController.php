<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $search = request('search');
        $tipe = request('tipe');
        $jenis = request('jenis');

        $packages = Package::query()
            ->when($search, fn($q) => $q->where('nama', 'like', "%{$search}%"))
            ->when($tipe, fn($q) => $q->where('tipe', $tipe))
            ->when($jenis, fn($q) => $q->where('jenis', $jenis))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Package::count(),
            'active' => Package::where('is_active', true)->count(),
            'dengan_supir' => Package::where('jenis', 'dengan_supir')->count(),
            'lepas_kunci' => Package::where('jenis', 'lepas_kunci')->count(),
        ];

        return view('packages.index', compact('packages', 'stats'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:harian,mingguan,bulanan,tahunan',
            'jenis' => 'required|in:lepas_kunci,dengan_supir',
            'tarif' => 'required|numeric|min:0',
            'min_hari' => 'nullable|integer|min:1',
            'max_km' => 'nullable|integer|min:0',
            'denda_km_lebih' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Package::create($validated);

        session()->flash('success', 'Package berhasil ditambahkan.');
        return redirect()->route('packages.index');
    }

    public function show(string $id)
    {
        $package = Package::findOrFail($id);
        return view('packages.show', compact('package'));
    }

    public function edit(string $id)
    {
        $package = Package::findOrFail($id);
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, string $id)
    {
        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:harian,mingguan,bulanan,tahunan',
            'jenis' => 'required|in:lepas_kunci,dengan_supir',
            'tarif' => 'required|numeric|min:0',
            'min_hari' => 'nullable|integer|min:1',
            'max_km' => 'nullable|integer|min:0',
            'denda_km_lebih' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $package->update($validated);

        session()->flash('success', 'Package berhasil diperbarui.');
        return redirect()->route('packages.index');
    }

    public function destroy(string $id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        session()->flash('success', 'Package berhasil dihapus.');
        return redirect()->route('packages.index');
    }
}
