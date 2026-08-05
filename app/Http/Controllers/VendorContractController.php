<?php

namespace App\Http\Controllers;

use App\Models\VendorContract;
use App\Models\Vendor;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VendorContractController extends Controller
{
    public function index()
    {
        $search = request('search');
        $status = request('status');

        $contracts = VendorContract::with(['vendor', 'unit'])
            ->when($search, function ($q) use ($search) {
                $q->where('nomor_kontrak', 'like', "%{$search}%")
                  ->orWhereHas('vendor', fn($qv) => $qv->where('nama_perusahaan', 'like', "%{$search}%"));
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => VendorContract::count(),
            'aktif' => VendorContract::where('status', 'aktif')->count(),
            'draft' => VendorContract::where('status', 'draft')->count(),
            'berakhir' => VendorContract::where('status', 'berakhir')->count(),
        ];

        return view('vendor-contracts.index', compact('contracts', 'stats'));
    }

    public function create()
    {
        $vendors = Vendor::where('status', 'aktif')->get();
        $units = Unit::all();
        return view('vendor-contracts.create', compact('vendors', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'unit_id' => 'nullable|exists:units,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tipe_biaya' => 'required|in:persentase,fixed',
            'nilai_biaya' => 'required|numeric|min:0',
            'settlement_cycle' => 'required|in:per_booking,bulanan',
            'with_driver' => 'boolean',
            'driver_cost_per_day' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,aktif,berakhir',
        ]);

        $validated['nomor_kontrak'] = 'VK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        VendorContract::create($validated);

        session()->flash('success', 'Kontrak vendor berhasil ditambahkan.');
        return redirect()->route('vendor-contracts.index');
    }

    public function show(string $id)
    {
        $contract = VendorContract::with(['vendor', 'unit'])->findOrFail($id);
        return view('vendor-contracts.show', compact('contract'));
    }

    public function edit(string $id)
    {
        $contract = VendorContract::findOrFail($id);
        $vendors = Vendor::all();
        $units = Unit::all();
        return view('vendor-contracts.edit', compact('contract', 'vendors', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $contract = VendorContract::findOrFail($id);

        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'unit_id' => 'nullable|exists:units,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tipe_biaya' => 'required|in:persentase,fixed',
            'nilai_biaya' => 'required|numeric|min:0',
            'settlement_cycle' => 'required|in:per_booking,bulanan',
            'with_driver' => 'boolean',
            'driver_cost_per_day' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,aktif,berakhir',
        ]);

        $contract->update($validated);

        session()->flash('success', 'Kontrak vendor berhasil diperbarui.');
        return redirect()->route('vendor-contracts.index');
    }

    public function destroy(string $id)
    {
        $contract = VendorContract::findOrFail($id);
        $contract->delete();

        session()->flash('success', 'Kontrak vendor berhasil dihapus.');
        return redirect()->route('vendor-contracts.index');
    }
}
