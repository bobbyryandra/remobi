<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $query = Report::query();

        if ($search = request('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($type = request('type')) {
            $query->where('type', $type);
        }

        $reports = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'     => Report::count(),
            'generated' => Report::where('status', 'generated')->count(),
            'draft'     => Report::where('status', 'draft')->count(),
            'failed'    => Report::where('status', 'failed')->count(),
        ];

        return view('reports.index', compact('reports', 'stats'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laba_rugi,cashflow,profit_unit,piutang,ppn,vendor_payable,custom',
            'status' => 'required|in:draft,generated,failed',
        ]);

        Report::create($validated);

        session()->flash('success', 'Laporan berhasil ditambahkan.');
        return redirect()->route('reports.index');
    }

    public function show(string $id)
    {
        $report = Report::findOrFail($id);
        return view('reports.show', compact('report'));
    }

    public function edit(string $id)
    {
        $report = Report::findOrFail($id);
        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, string $id)
    {
        $report = Report::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laba_rugi,cashflow,profit_unit,piutang,ppn,vendor_payable,custom',
            'status' => 'required|in:draft,generated,failed',
        ]);

        $report->update($validated);

        session()->flash('success', 'Laporan berhasil diperbarui.');
        return redirect()->route('reports.index');
    }

    public function destroy(string $id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        session()->flash('success', 'Laporan berhasil dihapus.');
        return redirect()->route('reports.index');
    }
}
