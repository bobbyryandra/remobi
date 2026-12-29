<?php

namespace App\Http\Controllers;

use App\Models\ClaimEstimate;
use App\Models\InsuranceClaim;
use Illuminate\Http\Request;

class ClaimEstimateController extends Controller
{
    public function index()
    {
        $search = request('search');
        $approved = request('approved');

        $estimates = ClaimEstimate::with('insuranceClaim')
            ->when($search, fn($q) => $q->where('item', 'like', "%{$search}%")
                ->orWhereHas('insuranceClaim', fn($q2) => $q2->where('claim_number', 'like', "%{$search}%")))
            ->when($approved !== null && $approved !== '', fn($q) => $q->where('approved', $approved))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'     => ClaimEstimate::count(),
            'approved'  => ClaimEstimate::where('approved', true)->count(),
            'pending'   => ClaimEstimate::where('approved', false)->count(),
            'total_biaya' => ClaimEstimate::sum('biaya'),
        ];

        return view('claim-estimates.index', compact('estimates', 'stats'));
    }

    public function create()
    {
        $insuranceClaims = InsuranceClaim::all();
        return view('claim-estimates.create', compact('insuranceClaims'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'claim_id' => 'required|exists:insurance_claims,id',
            'item' => 'required|string|max:255',
            'biaya' => 'required|numeric|min:0',
            'approved' => 'nullable|boolean',
        ]);

        ClaimEstimate::create($validated);

        session()->flash('success', 'Claim estimate berhasil ditambahkan.');
        return redirect()->route('claim_estimates.index');
    }

    public function show(string $id)
    {
        $claimEstimate = ClaimEstimate::with('insuranceClaim')->findOrFail($id);
        return view('claim-estimates.show', ['estimate' => $claimEstimate]);
    }

    public function edit(string $id)
    {
        $claimEstimate = ClaimEstimate::findOrFail($id);
        $insuranceClaims = InsuranceClaim::all();
        return view('claim-estimates.edit', compact('claimEstimate', 'insuranceClaims'));
    }

    public function update(Request $request, string $id)
    {
        $claimEstimate = ClaimEstimate::findOrFail($id);

        $validated = $request->validate([
            'claim_id' => 'required|exists:insurance_claims,id',
            'item' => 'required|string|max:255',
            'biaya' => 'required|numeric|min:0',
            'approved' => 'nullable|boolean',
        ]);

        $claimEstimate->update($validated);

        session()->flash('success', 'Claim estimate berhasil diperbarui.');
        return redirect()->route('claim_estimates.index');
    }

    public function destroy(string $id)
    {
        $claimEstimate = ClaimEstimate::findOrFail($id);
        $claimEstimate->delete();

        session()->flash('success', 'Claim estimate berhasil dihapus.');
        return redirect()->route('claim_estimates.index');
    }
}
