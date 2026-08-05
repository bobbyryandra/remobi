<?php

namespace App\Http\Controllers;

use App\Models\InsurancePolicy;
use App\Models\Unit;
use Illuminate\Http\Request;

class InsurancePolicyController extends Controller
{
    public function index()
    {
        $search = request('search');
        $status = request('status');
        $coverageType = request('coverage_type');

        $insurancePolicies = InsurancePolicy::with('unit')
            ->when($search, function ($q) use ($search) {
                $q->where('policy_number', 'like', "%{$search}%")
                  ->orWhere('provider', 'like', "%{$search}%");
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($coverageType, fn($q) => $q->where('coverage_type', $coverageType))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => InsurancePolicy::count(),
            'active' => InsurancePolicy::where('status', 'active')->count(),
            'coverage_amount' => InsurancePolicy::sum('coverage_amount'),
            'expired' => InsurancePolicy::whereIn('status', ['expired', 'cancelled'])->count(),
        ];

        return view('insurance-policies.index', compact('insurancePolicies', 'stats'));
    }

    public function create()
    {
        $units = Unit::all();
        return view('insurance-policies.create', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'policy_number' => 'required|string|max:50|unique:insurance_policies,policy_number',
            'provider' => 'required|string|max:255',
            'coverage_type' => 'required|in:comprehensive,third_party,fire_theft',
            'coverage_amount' => 'required|numeric|min:0',
            'deductible' => 'nullable|numeric|min:0',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:valid_from',
            'status' => 'required|in:active,expired,cancelled',
        ]);

        InsurancePolicy::create($validated);

        session()->flash('success', 'Insurance Policy berhasil ditambahkan.');
        return redirect()->route('insurance-policies.index');
    }

    public function show(string $id)
    {
        $insurancePolicy = InsurancePolicy::with('unit')->findOrFail($id);
        return view('insurance-policies.show', compact('insurancePolicy'));
    }

    public function edit(string $id)
    {
        $insurancePolicy = InsurancePolicy::findOrFail($id);
        $units = Unit::all();
        return view('insurance-policies.edit', compact('insurancePolicy', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $insurancePolicy = InsurancePolicy::findOrFail($id);

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'policy_number' => 'required|string|max:50|unique:insurance_policies,policy_number,' . $insurancePolicy->id,
            'provider' => 'required|string|max:255',
            'coverage_type' => 'required|in:comprehensive,third_party,fire_theft',
            'coverage_amount' => 'required|numeric|min:0',
            'deductible' => 'nullable|numeric|min:0',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:valid_from',
            'status' => 'required|in:active,expired,cancelled',
        ]);

        $insurancePolicy->update($validated);

        session()->flash('success', 'Insurance Policy berhasil diperbarui.');
        return redirect()->route('insurance-policies.index');
    }

    public function destroy(string $id)
    {
        $insurancePolicy = InsurancePolicy::findOrFail($id);
        $insurancePolicy->delete();

        session()->flash('success', 'Insurance Policy berhasil dihapus.');
        return redirect()->route('insurance-policies.index');
    }
}
