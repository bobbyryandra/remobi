<?php

namespace App\Http\Controllers;

use App\Models\UtilizationReport;
use App\Models\Unit;
use Illuminate\Http\Request;

class UtilizationReportController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $rate = $request->get('rate');

        $query = UtilizationReport::with('unit');

        if ($search) {
            $query->whereHas('unit', function ($q) use ($search) {
                $q->where('plat_nomor', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($rate === 'high') {
            $query->where('utilization_rate', '>=', 80);
        } elseif ($rate === 'mid') {
            $query->whereBetween('utilization_rate', [50, 79.99]);
        } elseif ($rate === 'low') {
            $query->where('utilization_rate', '<', 50);
        }

        $utilizationReports = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => UtilizationReport::count(),
            'avg_rate' => UtilizationReport::avg('utilization_rate') ?? 0,
            'total_revenue' => UtilizationReport::sum('revenue_total') ?? 0,
            'high_util' => UtilizationReport::where('utilization_rate', '>=', 80)->count(),
        ];

        return view('utilization-reports.index', compact('utilizationReports', 'stats'));
    }

    public function create()
    {
        $units = Unit::all();
        return view('utilization-reports.create', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'total_days' => 'required|integer|min:1',
            'booked_days' => 'required|integer|min:0',
            'available_days' => 'required|integer|min:0',
            'utilization_rate' => 'required|numeric|min:0|max:100',
            'revenue_total' => 'required|numeric|min:0',
        ]);

        UtilizationReport::create($validated);

        session()->flash('success', 'Utilization Report berhasil ditambahkan.');
        return redirect()->route('utilization-reports.index');
    }

    public function show(string $id)
    {
        $utilizationReport = UtilizationReport::with('unit')->findOrFail($id);
        return view('utilization-reports.show', compact('utilizationReport'));
    }

    public function edit(string $id)
    {
        $utilizationReport = UtilizationReport::findOrFail($id);
        $units = Unit::all();
        return view('utilization-reports.edit', compact('utilizationReport', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $utilizationReport = UtilizationReport::findOrFail($id);

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'total_days' => 'required|integer|min:1',
            'booked_days' => 'required|integer|min:0',
            'available_days' => 'required|integer|min:0',
            'utilization_rate' => 'required|numeric|min:0|max:100',
            'revenue_total' => 'required|numeric|min:0',
        ]);

        $utilizationReport->update($validated);

        session()->flash('success', 'Utilization Report berhasil diperbarui.');
        return redirect()->route('utilization-reports.index');
    }

    public function destroy(string $id)
    {
        $utilizationReport = UtilizationReport::findOrFail($id);
        $utilizationReport->delete();

        session()->flash('success', 'Utilization Report berhasil dihapus.');
        return redirect()->route('utilization-reports.index');
    }
}
