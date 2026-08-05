<?php

namespace App\Http\Controllers;

use App\Models\CorporateRate;
use App\Models\Customer;
use Illuminate\Http\Request;

class CorporateRateController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = CorporateRate::with('customer');

        if ($search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $rates = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => CorporateRate::count(),
            'active' => CorporateRate::where('is_active', true)->count(),
            'inactive' => CorporateRate::where('is_active', false)->count(),
            'avg_rate' => CorporateRate::avg('rate_khusus') ?? 0,
        ];

        return view('corporate-rates.index', compact('rates', 'stats'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('corporate-rates.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'unit_type' => 'nullable|string|max:255',
            'rate_khusus' => 'required|numeric|min:0',
            'min_booking_per_bulan' => 'nullable|integer|min:0',
            'credit_term' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        CorporateRate::create($validated);

        session()->flash('success', 'Corporate rate berhasil ditambahkan.');
        return redirect()->route('corporate-rates.index');
    }

    public function show(string $id)
    {
        $corporateRate = CorporateRate::with('customer')->findOrFail($id);
        return view('corporate-rates.show', compact('corporateRate'));
    }

    public function edit(string $id)
    {
        $corporateRate = CorporateRate::findOrFail($id);
        $customers = Customer::all();
        return view('corporate-rates.edit', compact('corporateRate', 'customers'));
    }

    public function update(Request $request, string $id)
    {
        $corporateRate = CorporateRate::findOrFail($id);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'unit_type' => 'nullable|string|max:255',
            'rate_khusus' => 'required|numeric|min:0',
            'min_booking_per_bulan' => 'nullable|integer|min:0',
            'credit_term' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $corporateRate->update($validated);

        session()->flash('success', 'Corporate rate berhasil diperbarui.');
        return redirect()->route('corporate-rates.index');
    }

    public function destroy(string $id)
    {
        $corporateRate = CorporateRate::findOrFail($id);
        $corporateRate->delete();

        session()->flash('success', 'Corporate rate berhasil dihapus.');
        return redirect()->route('corporate-rates.index');
    }
}
