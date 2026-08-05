<?php

namespace App\Http\Controllers;

use App\Models\PricingSeason;
use Illuminate\Http\Request;

class PricingSeasonController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = PricingSeason::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%");
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $seasons = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => PricingSeason::count(),
            'active' => PricingSeason::where('is_active', true)->count(),
            'inactive' => PricingSeason::where('is_active', false)->count(),
            'avg_multiplier' => PricingSeason::avg('multiplier') ?? 0,
        ];

        return view('pricing-seasons.index', compact('seasons', 'stats'));
    }

    public function create()
    {
        $unitTypes = \App\Models\Unit::orderBy('merk')->get();
        return view('pricing-seasons.create', compact('unitTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'multiplier' => 'required|numeric|min:0',
            'unit_type_id' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        PricingSeason::create($validated);

        session()->flash('success', 'Pricing season berhasil ditambahkan.');
        return redirect()->route('pricing-seasons.index');
    }

    public function show(string $id)
    {
        $pricingSeason = PricingSeason::findOrFail($id);
        return view('pricing-seasons.show', compact('pricingSeason'));
    }

    public function edit(string $id)
    {
        $pricingSeason = PricingSeason::findOrFail($id);
        $unitTypes = \App\Models\Unit::orderBy('merk')->get();
        return view('pricing-seasons.edit', compact('pricingSeason', 'unitTypes'));
    }

    public function update(Request $request, string $id)
    {
        $pricingSeason = PricingSeason::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'multiplier' => 'required|numeric|min:0',
            'unit_type_id' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $pricingSeason->update($validated);

        session()->flash('success', 'Pricing season berhasil diperbarui.');
        return redirect()->route('pricing-seasons.index');
    }

    public function destroy(string $id)
    {
        $pricingSeason = PricingSeason::findOrFail($id);
        $pricingSeason->delete();

        session()->flash('success', 'Pricing season berhasil dihapus.');
        return redirect()->route('pricing-seasons.index');
    }
}
