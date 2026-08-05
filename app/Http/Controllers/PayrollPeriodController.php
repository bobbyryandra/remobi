<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollPeriodController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = PayrollPeriod::withSum('payrollItems', 'total_diterima');

        if ($search) {
            $query->where('periode', 'like', "%{$search}%");
        }

        if ($status) {
            $query->where('status', $status);
        }

        $periods = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => PayrollPeriod::count(),
            'total_paid' => \App\Models\PayrollItem::whereHas('payrollPeriod', function ($q) {
                $q->where('status', 'paid');
            })->sum('total_diterima') ?? 0,
            'draft' => PayrollPeriod::where('status', 'draft')->count(),
            'approved' => PayrollPeriod::where('status', 'approved')->count(),
        ];

        return view('payroll-periods.index', compact('periods', 'stats'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'aktif')->get();
        return view('payroll-periods.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode' => 'required|string|max:7|unique:payroll_periods,periode',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'status' => 'required|in:draft,approved,paid',
        ]);

        PayrollPeriod::create($validated);

        session()->flash('success', 'Payroll period berhasil ditambahkan.');
        return redirect()->route('payroll-periods.index');
    }

    public function show(string $id)
    {
        $period = PayrollPeriod::with('payrollItems.employee')->findOrFail($id);
        return view('payroll-periods.show', compact('period'));
    }

    public function edit(string $id)
    {
        $period = PayrollPeriod::findOrFail($id);
        $employees = Employee::where('status', 'aktif')->get();
        return view('payroll-periods.edit', compact('period', 'employees'));
    }

    public function update(Request $request, string $id)
    {
        $period = PayrollPeriod::findOrFail($id);

        $validated = $request->validate([
            'periode' => 'required|string|max:7|unique:payroll_periods,periode,' . $period->id,
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'status' => 'required|in:draft,approved,paid',
        ]);

        $period->update($validated);

        session()->flash('success', 'Payroll period berhasil diperbarui.');
        return redirect()->route('payroll-periods.index');
    }

    public function destroy(string $id)
    {
        $period = PayrollPeriod::findOrFail($id);
        $period->delete();

        session()->flash('success', 'Payroll period berhasil dihapus.');
        return redirect()->route('payroll-periods.index');
    }
}
