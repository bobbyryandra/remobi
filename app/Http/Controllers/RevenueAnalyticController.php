<?php

namespace App\Http\Controllers;

use App\Models\RevenueAnalytic;
use Illuminate\Http\Request;

class RevenueAnalyticController extends Controller
{
    public function index()
    {
        $search = request('search');

        $revenueAnalytics = RevenueAnalytic::query()
            ->when($search, fn($q) => $q->where('period', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => RevenueAnalytic::count(),
            'gross_revenue' => RevenueAnalytic::sum('gross_revenue'),
            'net_revenue' => RevenueAnalytic::sum('net_revenue'),
            'avg_margin' => RevenueAnalytic::avg('margin_percent') ?? 0,
        ];

        return view('revenue-analytics.index', compact('revenueAnalytics', 'stats'));
    }

    public function create()
    {
        return view('revenue-analytics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period' => 'required|string|max:7|unique:revenue_analytics,period',
            'gross_revenue' => 'required|numeric|min:0',
            'ppn_total' => 'nullable|numeric|min:0',
            'vendor_costs' => 'nullable|numeric|min:0',
            'payroll_costs' => 'nullable|numeric|min:0',
            'maintenance_costs' => 'nullable|numeric|min:0',
            'net_revenue' => 'required|numeric',
            'margin_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        RevenueAnalytic::create($validated);

        session()->flash('success', 'Revenue Analytic berhasil ditambahkan.');
        return redirect()->route('revenue-analytics.index');
    }

    public function show(string $id)
    {
        $revenueAnalytic = RevenueAnalytic::findOrFail($id);
        return view('revenue-analytics.show', compact('revenueAnalytic'));
    }

    public function edit(string $id)
    {
        $revenueAnalytic = RevenueAnalytic::findOrFail($id);
        return view('revenue-analytics.edit', compact('revenueAnalytic'));
    }

    public function update(Request $request, string $id)
    {
        $revenueAnalytic = RevenueAnalytic::findOrFail($id);

        $validated = $request->validate([
            'period' => 'required|string|max:7|unique:revenue_analytics,period,' . $revenueAnalytic->id,
            'gross_revenue' => 'required|numeric|min:0',
            'ppn_total' => 'nullable|numeric|min:0',
            'vendor_costs' => 'nullable|numeric|min:0',
            'payroll_costs' => 'nullable|numeric|min:0',
            'maintenance_costs' => 'nullable|numeric|min:0',
            'net_revenue' => 'required|numeric',
            'margin_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $revenueAnalytic->update($validated);

        session()->flash('success', 'Revenue Analytic berhasil diperbarui.');
        return redirect()->route('revenue-analytics.index');
    }

    public function destroy(string $id)
    {
        $revenueAnalytic = RevenueAnalytic::findOrFail($id);
        $revenueAnalytic->delete();

        session()->flash('success', 'Revenue Analytic berhasil dihapus.');
        return redirect()->route('revenue-analytics.index');
    }
}
