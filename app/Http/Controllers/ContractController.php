<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContractController extends Controller
{
    public function index()
    {
        $search = request('search');
        $jenisJaminan = request('jenis_jaminan');

        $contracts = Contract::with('booking.customer')
            ->when($search, function ($q) use ($search) {
                $q->where('no_kontrak', 'like', "%{$search}%")
                  ->orWhereHas('booking.customer', fn($qc) => $qc->where('nama', 'like', "%{$search}%"));
            })
            ->when($jenisJaminan, fn($q) => $q->where('jenis_jaminan', $jenisJaminan))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Contract::count(),
            'this_month' => Contract::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'jaminan_ktp' => Contract::where('jenis_jaminan', 'ktp')->count(),
            'jaminan_deposit' => Contract::where('jenis_jaminan', 'deposit_tunai')->count(),
        ];

        return view('contracts.index', compact('contracts', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::doesntHave('contract')->get();
        return view('contracts.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id|unique:contracts,booking_id',
            'tgl_mulai' => 'required|date',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_mulai',
            'jenis_jaminan' => 'required|in:ktp,bpkb,deposit_tunai',
            'nomor_jaminan' => 'nullable|string|max:100',
            'syarat' => 'nullable|string',
        ]);

        $validated['no_kontrak'] = 'KTR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        Contract::create($validated);

        session()->flash('success', 'Kontrak berhasil dibuat.');
        return redirect()->route('contracts.index');
    }

    public function show(string $id)
    {
        $contract = Contract::with('booking')->findOrFail($id);
        return view('contracts.show', compact('contract'));
    }

    public function edit(string $id)
    {
        $contract = Contract::findOrFail($id);
        $bookings = Booking::doesntHave('contract')->orWhere('id', $contract->booking_id)->get();
        return view('contracts.edit', compact('contract', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $contract = Contract::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id|unique:contracts,booking_id,' . $contract->id,
            'tgl_mulai' => 'required|date',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_mulai',
            'jenis_jaminan' => 'required|in:ktp,bpkb,deposit_tunai',
            'nomor_jaminan' => 'nullable|string|max:100',
            'syarat' => 'nullable|string',
        ]);

        $contract->update($validated);

        session()->flash('success', 'Kontrak berhasil diperbarui.');
        return redirect()->route('contracts.index');
    }

    public function destroy(string $id)
    {
        $contract = Contract::findOrFail($id);
        $contract->delete();

        session()->flash('success', 'Kontrak berhasil dihapus.');
        return redirect()->route('contracts.index');
    }
}
