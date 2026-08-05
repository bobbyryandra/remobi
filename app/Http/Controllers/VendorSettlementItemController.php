<?php

namespace App\Http\Controllers;

use App\Models\VendorSettlementItem;
use App\Models\VendorSettlement;
use App\Models\Booking;
use Illuminate\Http\Request;

class VendorSettlementItemController extends Controller
{
    public function index()
    {
        $search = request('search');

        $items = VendorSettlementItem::with(['settlement.vendor', 'booking'])
            ->when($search, fn($q) => $q->whereHas('booking', fn($q2) => $q2->where('no_booking', 'like', "%{$search}%"))
                ->orWhereHas('settlement.vendor', fn($q3) => $q3->where('nama_perusahaan', 'like', "%{$search}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'         => VendorSettlementItem::count(),
            'total_tarif'   => VendorSettlementItem::sum('tarif_sewa'),
            'total_cost'    => VendorSettlementItem::sum('vendor_cost'),
            'total_margin'  => VendorSettlementItem::sum('margin'),
        ];

        return view('vendor-settlement-items.index', compact('items', 'stats'));
    }

    public function create()
    {
        $settlements = VendorSettlement::with('vendor')->get();
        $bookings = Booking::all();
        return view('vendor-settlement-items.create', compact('settlements', 'bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'settlement_id' => 'required|exists:vendor_settlements,id',
            'booking_id' => 'required|exists:bookings,id',
            'tanggal' => 'required|date',
            'hari' => 'required|integer|min:1',
            'tarif_sewa' => 'required|numeric|min:0',
            'vendor_cost' => 'required|numeric|min:0',
            'margin' => 'required|numeric',
        ]);

        VendorSettlementItem::create($validated);

        session()->flash('success', 'Item settlement berhasil ditambahkan.');
        return redirect()->route('vendor-settlement-items.index');
    }

    public function show(string $id)
    {
        $item = VendorSettlementItem::with(['settlement.vendor', 'booking'])->findOrFail($id);
        return view('vendor-settlement-items.show', compact('item'));
    }

    public function edit(string $id)
    {
        $item = VendorSettlementItem::findOrFail($id);
        $settlements = VendorSettlement::with('vendor')->get();
        $bookings = Booking::all();
        return view('vendor-settlement-items.edit', compact('item', 'settlements', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $item = VendorSettlementItem::findOrFail($id);

        $validated = $request->validate([
            'settlement_id' => 'required|exists:vendor_settlements,id',
            'booking_id' => 'required|exists:bookings,id',
            'tanggal' => 'required|date',
            'hari' => 'required|integer|min:1',
            'tarif_sewa' => 'required|numeric|min:0',
            'vendor_cost' => 'required|numeric|min:0',
            'margin' => 'required|numeric',
        ]);

        $item->update($validated);

        session()->flash('success', 'Item settlement berhasil diperbarui.');
        return redirect()->route('vendor-settlement-items.index');
    }

    public function destroy(string $id)
    {
        $item = VendorSettlementItem::findOrFail($id);
        $item->delete();

        session()->flash('success', 'Item settlement berhasil dihapus.');
        return redirect()->route('vendor-settlement-items.index');
    }
}
