<?php

namespace App\Http\Controllers;

use App\Models\DailyAnalytic;
use Illuminate\Http\Request;

class DailyAnalyticController extends Controller
{
    public function index()
    {
        $query = DailyAnalytic::query();

        if ($search = request('search')) {
            $query->whereDate('date', $search);
        }
        if ($from = request('from')) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to = request('to')) {
            $query->whereDate('date', '<=', $to);
        }

        $dailyAnalytics = $query->orderBy('date', 'desc')->paginate(15)->withQueryString();

        $stats = [
            'total'        => DailyAnalytic::count(),
            'revenue_30'   => DailyAnalytic::where('date', '>=', now()->subDays(30))->sum('total_revenue') ?? 0,
            'booking_30'   => DailyAnalytic::where('date', '>=', now()->subDays(30))->sum('total_bookings') ?? 0,
            'net_profit_30' => DailyAnalytic::where('date', '>=', now()->subDays(30))->sum('net_profit') ?? 0,
        ];

        return view('daily-analytics.index', compact('dailyAnalytics', 'stats'));
    }

    public function create()
    {
        return view('daily-analytics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:daily_analytics,date',
            'total_revenue' => 'nullable|numeric|min:0',
            'total_bookings' => 'nullable|integer|min:0',
        ]);

        DailyAnalytic::create($validated);

        session()->flash('success', 'Analitik harian berhasil ditambahkan.');
        return redirect()->route('daily-analytics.index');
    }

    public function show(string $id)
    {
        $dailyAnalytic = DailyAnalytic::findOrFail($id);
        return view('daily-analytics.show', compact('dailyAnalytic'));
    }

    public function edit(string $id)
    {
        $dailyAnalytic = DailyAnalytic::findOrFail($id);
        return view('daily-analytics.edit', compact('dailyAnalytic'));
    }

    public function update(Request $request, string $id)
    {
        $dailyAnalytic = DailyAnalytic::findOrFail($id);

        $validated = $request->validate([
            'date' => 'required|date|unique:daily_analytics,date,' . $analytic->id,
            'total_revenue' => 'nullable|numeric|min:0',
            'total_bookings' => 'nullable|integer|min:0',
        ]);

        $analytic->update($validated);

        session()->flash('success', 'Analitik harian berhasil diperbarui.');
        return redirect()->route('daily-analytics.index');
    }

    public function destroy(string $id)
    {
        $dailyAnalytic = DailyAnalytic::findOrFail($id);
        $analytic->delete();

        session()->flash('success', 'Analitik harian berhasil dihapus.');
        return redirect()->route('daily-analytics.index');
    }
}
