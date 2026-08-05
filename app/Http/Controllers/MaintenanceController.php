<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Unit;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $query = Maintenance::with('unit');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                  ->orWhere('bengkel', 'like', "%{$search}%")
                  ->orWhereHas('unit', fn($uq) => $uq->where('plat_nomor', 'like', "%{$search}%"));
            });
        }
        if ($tipe = request('tipe')) {
            $query->where('tipe', $tipe);
        }

        $maintenances = $query->latest('tgl_service')->paginate(15)->withQueryString();

        $stats = [
            'total'   => Maintenance::count(),
            'bulan_ini' => Maintenance::whereMonth('tgl_service', now()->month)->whereYear('tgl_service', now()->year)->count(),
            'total_biaya' => Maintenance::whereMonth('tgl_service', now()->month)->whereYear('tgl_service', now()->year)->sum('biaya') ?? 0,
            'unit_serviced' => Maintenance::whereMonth('tgl_service', now()->month)->whereYear('tgl_service', now()->year)->distinct('unit_id')->count('unit_id'),
        ];

        return view('maintenances.index', compact('maintenances', 'stats'));
    }

    public function create()
    {
        $units = Unit::all();
        return view('maintenances.create', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'tipe' => 'required|in:service_rutin,perbaikan,ganti_ban,ganti_accu,pajak,asuransi,lainnya',
            'km_saat_ini' => 'nullable|integer|min:0',
            'biaya' => 'required|numeric|min:0',
            'tgl_service' => 'required|date',
            'keterangan' => 'nullable|string',
            'bengkel' => 'nullable|string|max:255',
        ]);

        Maintenance::create($validated);

        session()->flash('success', 'Maintenance berhasil dicatat.');
        return redirect()->route('maintenances.index');
    }

    public function show(string $id)
    {
        $maintenance = Maintenance::with('unit')->findOrFail($id);
        return view('maintenances.show', compact('maintenance'));
    }

    public function edit(string $id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $units = Unit::all();
        return view('maintenances.edit', compact('maintenance', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $maintenance = Maintenance::findOrFail($id);

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'tipe' => 'required|in:service_rutin,perbaikan,ganti_ban,ganti_accu,pajak,asuransi,lainnya',
            'km_saat_ini' => 'nullable|integer|min:0',
            'biaya' => 'required|numeric|min:0',
            'tgl_service' => 'required|date',
            'keterangan' => 'nullable|string',
            'bengkel' => 'nullable|string|max:255',
        ]);

        $maintenance->update($validated);

        session()->flash('success', 'Maintenance berhasil diperbarui.');
        return redirect()->route('maintenances.index');
    }

    public function destroy(string $id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $maintenance->delete();

        session()->flash('success', 'Maintenance berhasil dihapus.');
        return redirect()->route('maintenances.index');
    }
}
