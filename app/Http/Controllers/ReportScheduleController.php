<?php

namespace App\Http\Controllers;

use App\Models\ReportSchedule;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportScheduleController extends Controller
{
    public function index()
    {
        $query = ReportSchedule::with('report');

        if ($search = request('search')) {
            $query->whereHas('report', fn($rq) => $rq->where('name', 'like', "%{$search}%"));
        }
        if ($frequency = request('frequency')) {
            $query->where('frequency', $frequency);
        }
        if (request()->has('is_active')) {
            $query->where('is_active', request('is_active') === '1');
        }

        $reportSchedules = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'   => ReportSchedule::count(),
            'aktif'   => ReportSchedule::where('is_active', true)->count(),
            'nonaktif' => ReportSchedule::where('is_active', false)->count(),
            'daily'   => ReportSchedule::where('frequency', 'daily')->count(),
        ];

        return view('report-schedules.index', compact('reportSchedules', 'stats'));
    }

    public function create()
    {
        $reports = Report::all();
        return view('report-schedules.create', compact('reports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_id' => 'required|exists:reports,id',
            'frequency' => 'required|in:daily,weekly,monthly,quarterly,yearly',
            'recipients' => 'required',
            'is_active' => 'boolean',
        ]);

        ReportSchedule::create($validated);

        session()->flash('success', 'Jadwal laporan berhasil ditambahkan.');
        return redirect()->route('report-schedules.index');
    }

    public function show(string $id)
    {
        $reportSchedule = ReportSchedule::with('report')->findOrFail($id);
        return view('report-schedules.show', compact('reportSchedule'));
    }

    public function edit(string $id)
    {
        $reportSchedule = ReportSchedule::findOrFail($id);
        $reports = Report::all();
        return view('report-schedules.edit', compact('reportSchedule', 'reports'));
    }

    public function update(Request $request, string $id)
    {
        $reportSchedule = ReportSchedule::findOrFail($id);

        $validated = $request->validate([
            'report_id' => 'required|exists:reports,id',
            'frequency' => 'required|in:daily,weekly,monthly,quarterly,yearly',
            'recipients' => 'required',
            'is_active' => 'boolean',
        ]);

        $schedule->update($validated);

        session()->flash('success', 'Jadwal laporan berhasil diperbarui.');
        return redirect()->route('report-schedules.index');
    }

    public function destroy(string $id)
    {
        $reportSchedule = ReportSchedule::findOrFail($id);
        $schedule->delete();

        session()->flash('success', 'Jadwal laporan berhasil dihapus.');
        return redirect()->route('report-schedules.index');
    }
}
