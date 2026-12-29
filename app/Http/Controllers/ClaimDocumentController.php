<?php

namespace App\Http\Controllers;

use App\Models\ClaimDocument;
use App\Models\InsuranceClaim;
use Illuminate\Http\Request;

class ClaimDocumentController extends Controller
{
    public function index()
    {
        $search = request('search');
        $tipe = request('tipe');

        $documents = ClaimDocument::with('insuranceClaim')
            ->when($search, fn($q) => $q->where('tipe', 'like', "%{$search}%")
                ->orWhere('file_url', 'like', "%{$search}%")
                ->orWhereHas('insuranceClaim', fn($q2) => $q2->where('claim_number', 'like', "%{$search}%")))
            ->when($tipe, fn($q) => $q->where('tipe', $tipe))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'        => ClaimDocument::count(),
            'kontrak'       => ClaimDocument::where('tipe', 'kontrak')->count(),
            'polis'         => ClaimDocument::where('tipe', 'polis')->count(),
            'lainnya'       => ClaimDocument::whereNotIn('tipe', ['kontrak', 'polis'])->count(),
        ];

        return view('claim-documents.index', compact('documents', 'stats'));
    }

    public function create()
    {
        $insuranceClaims = InsuranceClaim::all();
        return view('claim-documents.create', compact('insuranceClaims'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'claim_id' => 'required|exists:insurance_claims,id',
            'tipe' => 'required|string|max:50',
            'file_url' => 'required|string|max:255',
        ]);

        ClaimDocument::create($validated);

        session()->flash('success', 'Claim document berhasil ditambahkan.');
        return redirect()->route('claim_documents.index');
    }

    public function show(string $id)
    {
        $claimDocument = ClaimDocument::with('insuranceClaim')->findOrFail($id);
        return view('claim-documents.show', ['document' => $claimDocument]);
    }

    public function edit(string $id)
    {
        $claimDocument = ClaimDocument::findOrFail($id);
        $insuranceClaims = InsuranceClaim::all();
        return view('claim-documents.edit', compact('claimDocument', 'insuranceClaims'));
    }

    public function update(Request $request, string $id)
    {
        $claimDocument = ClaimDocument::findOrFail($id);

        $validated = $request->validate([
            'claim_id' => 'required|exists:insurance_claims,id',
            'tipe' => 'required|string|max:50',
            'file_url' => 'required|string|max:255',
        ]);

        $claimDocument->update($validated);

        session()->flash('success', 'Claim document berhasil diperbarui.');
        return redirect()->route('claim_documents.index');
    }

    public function destroy(string $id)
    {
        $claimDocument = ClaimDocument::findOrFail($id);
        $claimDocument->delete();

        session()->flash('success', 'Claim document berhasil dihapus.');
        return redirect()->route('claim_documents.index');
    }
}
