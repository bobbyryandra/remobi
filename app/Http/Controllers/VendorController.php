<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_perusahaan', 'like', "%{$search}%")
                  ->orWhere('kontak_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $vendors = $query->paginate(15)->appends($request->query());

        $stats = [
            'total'      => Vendor::count(),
            'active'     => Vendor::where('status', 'aktif')->count(),
            'inactive'   => Vendor::where('status', 'nonaktif')->count(),
            'total_due'  => 0, // placeholder — replace with actual settlement sum if needed
        ];

        return view('vendors.index', compact('vendors', 'stats'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:32',
            'kontak_person' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'bank_nama' => 'nullable|string|max:100',
            'bank_rekening' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Vendor::create($validated);

        session()->flash('success', 'Vendor berhasil ditambahkan.');
        return redirect()->route('vendors.index');
    }

    public function show(string $id)
    {
        $vendor = Vendor::with(['contracts', 'settlements'])->findOrFail($id);
        return view('vendors.show', compact('vendor'));
    }

    public function edit(string $id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, string $id)
    {
        $vendor = Vendor::findOrFail($id);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:32',
            'kontak_person' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'bank_nama' => 'nullable|string|max:100',
            'bank_rekening' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $vendor->update($validated);

        session()->flash('success', 'Vendor berhasil diperbarui.');
        return redirect()->route('vendors.index');
    }

    public function destroy(string $id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->delete();

        session()->flash('success', 'Vendor berhasil dihapus.');
        return redirect()->route('vendors.index');
    }
}