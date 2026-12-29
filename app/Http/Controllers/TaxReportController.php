<?php

namespace App\Http\Controllers;

use App\Models\TaxReport;
use Illuminate\Http\Request;

class TaxReportController extends Controller
{
    public function index()
    {
        $search = request('search');
        $status = request('status');

        $reports = TaxReport::query()
            ->when($search, fn($q) => $q->where('periode', 'like', "%{$search}%"))
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => TaxReport::count(),
            'ppn_keluaran' => TaxReport::sum('ppn_keluaran'),
            'ppn_masukan' => TaxReport::sum('ppn_masukan'),
            'selisih' => TaxReport::sum('ppn_keluaran') - TaxReport::sum('ppn_masukan'),
        ];

        return view('tax-reports.index', compact('reports', 'stats'));
    }

    public function create()
    {
        return view('tax-reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode' => 'required|string|max:7|unique:tax_reports,periode',
            'ppn_keluaran' => 'nullable|numeric|min:0',
            'ppn_masukan' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,submitted',
        ]);

        TaxReport::create($validated);

        session()->flash('success', 'Tax report berhasil ditambahkan.');
        return redirect()->route('tax_reports.index');
    }

    public function show(string $id)
    {
        $taxReport = TaxReport::findOrFail($id);
        return view('tax-reports.show', ['report' => $taxReport]);
    }

    public function edit(string $id)
    {
        $taxReport = TaxReport::findOrFail($id);
        return view('tax-reports.edit', ['report' => $taxReport]);
    }

    public function update(Request $request, string $id)
    {
        $taxReport = TaxReport::findOrFail($id);

        $validated = $request->validate([
            'periode' => 'required|string|max:7|unique:tax_reports,periode,' . $id,
            'ppn_keluaran' => 'nullable|numeric|min:0',
            'ppn_masukan' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,submitted',
        ]);

        $taxReport->update($validated);

        session()->flash('success', 'Tax report berhasil diperbarui.');
        return redirect()->route('tax_reports.index');
    }

    public function destroy(string $id)
    {
        $taxReport = TaxReport::findOrFail($id);
        $taxReport->delete();

        session()->flash('success', 'Tax report berhasil dihapus.');
        return redirect()->route('tax_reports.index');
    }
}
