<?php

namespace App\Http\Controllers;

use App\Models\ClaimPayment;
use App\Models\InsuranceClaim;
use Illuminate\Http\Request;

class ClaimPaymentController extends Controller
{
    public function index()
    {
        $search = request('search');

        $payments = ClaimPayment::with('insuranceClaim')
            ->when($search, fn($q) => $q->where('metode', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => ClaimPayment::count(),
            'total_amount' => ClaimPayment::sum('amount'),
            'this_month_count' => ClaimPayment::whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->count(),
            'avg_amount' => ClaimPayment::avg('amount') ?? 0,
        ];

        return view('claim-payments.index', compact('payments', 'stats'));
    }

    public function create()
    {
        $insuranceClaims = InsuranceClaim::all();
        return view('claim-payments.create', compact('insuranceClaims'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'claim_id' => 'required|exists:insurance_claims,id',
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'required|date',
            'metode' => 'required|string|max:50',
        ]);

        ClaimPayment::create($validated);

        session()->flash('success', 'Claim payment berhasil ditambahkan.');
        return redirect()->route('claim_payments.index');
    }

    public function show(string $id)
    {
        $claimPayment = ClaimPayment::with('insuranceClaim')->findOrFail($id);
        return view('claim-payments.show', ['payment' => $claimPayment]);
    }

    public function edit(string $id)
    {
        $claimPayment = ClaimPayment::findOrFail($id);
        $insuranceClaims = InsuranceClaim::all();
        return view('claim-payments.edit', compact('claimPayment', 'insuranceClaims'));
    }

    public function update(Request $request, string $id)
    {
        $claimPayment = ClaimPayment::findOrFail($id);

        $validated = $request->validate([
            'claim_id' => 'required|exists:insurance_claims,id',
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'required|date',
            'metode' => 'required|string|max:50',
        ]);

        $claimPayment->update($validated);

        session()->flash('success', 'Claim payment berhasil diperbarui.');
        return redirect()->route('claim_payments.index');
    }

    public function destroy(string $id)
    {
        $claimPayment = ClaimPayment::findOrFail($id);
        $claimPayment->delete();

        session()->flash('success', 'Claim payment berhasil dihapus.');
        return redirect()->route('claim_payments.index');
    }
}
