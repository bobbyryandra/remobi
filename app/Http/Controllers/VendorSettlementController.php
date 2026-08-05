<?php

namespace App\Http\Controllers;

use App\Models\VendorSettlement;
use App\Models\Vendor;
use App\Models\Booking;
use Illuminate\Http\Request;

class VendorSettlementController extends Controller
{
    public function index()
    {
        $search = request('search');
        $status = request('status');

        $settlements = VendorSettlement::with('vendor')
            ->when($search, fn($q) => $q->whereHas('vendor', fn($qv) => $qv->where('nama_perusahaan', 'like', "%{$search}%")))
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => VendorSettlement::count(),
            'total_revenue' => VendorSettlement::sum('total_revenue'),
            'total_vendor_cost' => VendorSettlement::sum('total_vendor_cost'),
            'outstanding' => VendorSettlement::whereIn('status', ['outstanding', 'partial'])->count(),
        ];

        return view('vendor-settlements.index', compact('settlements', 'stats'));
    }

    public function create()
    {
        $vendors = Vendor::where('status', 'aktif')->get();
        $bookings = Booking::all();
        return view('vendor-settlements.create', compact('vendors', 'bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'periode_type' => 'required|in:booking,bulanan',
            'booking_id' => 'nullable|exists:bookings,id',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'total_hari' => 'required|integer|min:0',
            'total_revenue' => 'required|numeric|min:0',
            'total_vendor_cost' => 'required|numeric|min:0',
            'total_margin' => 'required|numeric',
            'status' => 'required|in:outstanding,paid,partial',
        ]);

        VendorSettlement::create($validated);

        session()->flash('success', 'Settlement vendor berhasil ditambahkan.');
        return redirect()->route('vendor-settlements.index');
    }

    public function show(string $id)
    {
        $settlement = VendorSettlement::with(['vendor', 'items'])->findOrFail($id);
        return view('vendor-settlements.show', compact('settlement'));
    }

    public function edit(string $id)
    {
        $settlement = VendorSettlement::findOrFail($id);
        $vendors = Vendor::all();
        $bookings = Booking::all();
        return view('vendor-settlements.edit', compact('settlement', 'vendors', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $settlement = VendorSettlement::findOrFail($id);

        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'periode_type' => 'required|in:booking,bulanan',
            'booking_id' => 'nullable|exists:bookings,id',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'total_hari' => 'required|integer|min:0',
            'total_revenue' => 'required|numeric|min:0',
            'total_vendor_cost' => 'required|numeric|min:0',
            'total_margin' => 'required|numeric',
            'status' => 'required|in:outstanding,paid,partial',
        ]);

        $settlement->update($validated);

        session()->flash('success', 'Settlement vendor berhasil diperbarui.');
        return redirect()->route('vendor-settlements.index');
    }

    public function destroy(string $id)
    {
        $settlement = VendorSettlement::findOrFail($id);
        $settlement->delete();

        session()->flash('success', 'Settlement vendor berhasil dihapus.');
        return redirect()->route('vendor-settlements.index');
    }
}
