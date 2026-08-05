<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use App\Models\Booking;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    public function index()
    {
        $query = Inspection::with('booking.unit', 'booking.customer', 'checker');

        // Search by booking number or unit plate
        if ($search = request('search')) {
            $query->whereHas('booking', function ($q) use ($search) {
                $q->where('no_booking', 'like', "%{$search}%")
                  ->orWhereHas('unit', function ($q2) use ($search) {
                      $q2->where('plat_nomor', 'like', "%{$search}%")
                         ->orWhere('merk', 'like', "%{$search}%")
                         ->orWhere('model', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        // Filter by tipe
        if ($tipe = request('tipe')) {
            $query->where('tipe', $tipe);
        }

        $inspections = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Inspection::count(),
            'lulus' => Inspection::where('status', 'lulus')->count(),
            'perlu_perbaikan' => Inspection::where('status', 'perlu_perbaikan')->count(),
            'gagal' => Inspection::where('status', 'gagal')->count(),
        ];

        return view('inspections.index', compact('inspections', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('inspections.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'tipe' => 'required|in:awal,akhir',
            'status' => 'required|in:lulus,perlu_perbaikan,gagal',
            'km' => 'required|integer|min:0',
            'bbm_liter' => 'nullable|integer|min:0',
            'fuel_policy' => 'required|in:full_to_full,bayar_pemakaian',
            'fuel_denda' => 'nullable|numeric|min:0',
            'kondisi_notes' => 'nullable|string',
        ]);

        Inspection::create($validated);

        session()->flash('success', 'Inspeksi berhasil dicatat.');
        return redirect()->route('inspections.index');
    }

    public function show(string $id)
    {
        $inspection = Inspection::with('booking.unit', 'booking.customer', 'checker')->findOrFail($id);
        return view('inspections.show', compact('inspection'));
    }

    public function edit(string $id)
    {
        $inspection = Inspection::findOrFail($id);
        $bookings = Booking::all();
        return view('inspections.edit', compact('inspection', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $inspection = Inspection::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'tipe' => 'required|in:awal,akhir',
            'status' => 'required|in:lulus,perlu_perbaikan,gagal',
            'km' => 'required|integer|min:0',
            'bbm_liter' => 'nullable|integer|min:0',
            'fuel_policy' => 'required|in:full_to_full,bayar_pemakaian',
            'fuel_denda' => 'nullable|numeric|min:0',
            'kondisi_notes' => 'nullable|string',
        ]);

        $inspection->update($validated);

        session()->flash('success', 'Inspeksi berhasil diperbarui.');
        return redirect()->route('inspections.index');
    }

    public function destroy(string $id)
    {
        $inspection = Inspection::findOrFail($id);
        $inspection->delete();

        session()->flash('success', 'Inspeksi berhasil dihapus.');
        return redirect()->route('inspections.index');
    }
}