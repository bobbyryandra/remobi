<?php

namespace App\Http\Controllers;

use App\Models\InsuranceClaim;
use App\Models\Booking;
use App\Models\Unit;
use Illuminate\Http\Request;

class InsuranceClaimController extends Controller
{
    public function index()
    {
        $search = request('search');
        $status = request('status');

        $claims = InsuranceClaim::with(['booking', 'unit'])
            ->when($search, function ($q) use ($search) {
                $q->where('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('unit', fn($qu) => $qu->where('plat_nomor', 'like', "%{$search}%"))
                  ->orWhereHas('booking', fn($qb) => $qb->where('no_booking', 'like', "%{$search}%"));
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => InsuranceClaim::count(),
            'pending' => InsuranceClaim::whereIn('status', ['draft', 'submitted', 'survey'])->count(),
            'approved' => InsuranceClaim::whereIn('status', ['approved', 'paid'])->count(),
            'rejected' => InsuranceClaim::where('status', 'rejected')->count(),
        ];

        return view('insurance-claims.index', compact('claims', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::all();
        $units = Unit::all();
        return view('insurance-claims.create', compact('bookings', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'unit_id' => 'required|exists:units,id',
            'policy_id' => 'nullable|string|max:255',
            'tgl_kejadian' => 'required|date',
            'deskripsi' => 'required|string',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:draft,submitted,survey,approved,rejected,paid',
        ]);

        InsuranceClaim::create($validated);

        session()->flash('success', 'Insurance claim berhasil ditambahkan.');
        return redirect()->route('insurance_claims.index');
    }

    public function show(string $id)
    {
        $insuranceClaim = InsuranceClaim::with([
            'booking', 'unit', 'claimDocuments', 'claimEstimates', 'claimPayments',
        ])->findOrFail($id);

        return view('insurance-claims.show', ['claim' => $insuranceClaim]);
    }

    public function edit(string $id)
    {
        $insuranceClaim = InsuranceClaim::findOrFail($id);
        $bookings = Booking::all();
        $units = Unit::all();
        return view('insurance-claims.edit', compact('insuranceClaim', 'bookings', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $insuranceClaim = InsuranceClaim::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'unit_id' => 'required|exists:units,id',
            'policy_id' => 'nullable|string|max:255',
            'tgl_kejadian' => 'required|date',
            'deskripsi' => 'required|string',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:draft,submitted,survey,approved,rejected,paid',
        ]);

        $insuranceClaim->update($validated);

        session()->flash('success', 'Insurance claim berhasil diperbarui.');
        return redirect()->route('insurance_claims.index');
    }

    public function destroy(string $id)
    {
        $insuranceClaim = InsuranceClaim::findOrFail($id);
        $insuranceClaim->delete();

        session()->flash('success', 'Insurance claim berhasil dihapus.');
        return redirect()->route('insurance_claims.index');
    }
}
