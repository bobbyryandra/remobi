<?php

namespace App\Http\Controllers;

use App\Models\AdvancedAnalytic;
use Illuminate\Http\Request;

class AdvancedAnalyticController extends Controller
{
    public function index(Request $request)
    {
        $query = AdvancedAnalytic::query();

        // Search by metric_name
        if ($search = request('search')) {
            $query->where('metric_name', 'like', "%{$search}%");
        }
        if ($request->filled('metric_name')) {
            $query->where('metric_name', $request->get('metric_name'));
        }
        if ($from = request('from')) {
            $query->whereDate('period_start', '>=', $from);
        }
        if ($to = request('to')) {
            $query->whereDate('period_end', '<=', $to);
        }

        $advancedAnalytics = $query->latest('period_start')->paginate(30)->withQueryString();

        $stats = [
            'total'     => AdvancedAnalytic::count(),
            'avg_value' => round((float) AdvancedAnalytic::avg('metric_value'), 2),
            'sum_value' => AdvancedAnalytic::sum('metric_value') ?? 0,
            'metric_count' => AdvancedAnalytic::distinct('metric_name')->count('metric_name'),
        ];

        return view('advanced-analytics.index', compact('advancedAnalytics', 'stats'));
    }

    public function show(string $id)
    {
        $advancedAnalytic = AdvancedAnalytic::findOrFail($id);

        return view('advanced-analytics.show', compact('advancedAnalytic'));
    }

    public function create()
    {
        return view('advanced-analytics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'metric_name' => 'required|string|max:255',
            'metric_value' => 'required|numeric',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'metadata' => 'nullable|json',
        ]);

        AdvancedAnalytic::create($validated);

        session()->flash('success', 'Analytic berhasil ditambahkan.');
        return redirect()->route('advanced-analytics.index');
    }

    public function edit(string $id)
    {
        $advancedAnalytic = AdvancedAnalytic::findOrFail($id);
        return view('advanced-analytics.edit', compact('advancedAnalytic'));
    }

    public function update(Request $request, string $id)
    {
        $advancedAnalytic = AdvancedAnalytic::findOrFail($id);

        $validated = $request->validate([
            'metric_name' => 'required|string|max:255',
            'metric_value' => 'required|numeric',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'metadata' => 'nullable|json',
        ]);

        $advancedAnalytic->update($validated);

        session()->flash('success', 'Analytic berhasil diperbarui.');
        return redirect()->route('advanced-analytics.index');
    }

    public function destroy(string $id)
    {
        $advancedAnalytic = AdvancedAnalytic::findOrFail($id);
        $advancedAnalytic->delete();

        session()->flash('success', 'Analytic berhasil dihapus.');
        return redirect()->route('advanced-analytics.index');
    }
}
