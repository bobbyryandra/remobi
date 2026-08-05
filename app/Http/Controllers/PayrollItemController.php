<?php

namespace App\Http\Controllers;

use App\Models\PayrollItem;
use App\Models\PayrollPeriod;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $periodId = $request->get('period_id');

        $query = PayrollItem::with(['payrollPeriod', 'employee']);

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        if ($periodId) {
            $query->where('payroll_period_id', $periodId);
        }

        $items = $query->latest()->paginate(15)->withQueryString();

        $totalItems = PayrollItem::count();
        $stats = [
            'total' => $totalItems,
            'total_pokok' => PayrollItem::sum('gaji_pokok') ?? 0,
            'total_diterima' => PayrollItem::sum('total_diterima') ?? 0,
            'avg_diterima' => $totalItems > 0 ? ((PayrollItem::sum('total_diterima') ?? 0) / $totalItems) : 0,
        ];

        $periods = PayrollPeriod::orderBy('periode', 'desc')->get();

        return view('payroll-items.index', compact('items', 'stats', 'periods'));
    }

    public function create()
    {
        $payroll_periods = PayrollPeriod::all();
        $employees = Employee::where('status', 'aktif')->get();
        return view('payroll-items.create', compact('payroll_periods', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payroll_period_id' => 'required|exists:payroll_periods,id',
            'employee_id' => 'required|exists:employees,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan' => 'nullable|numeric|min:0',
            'bpjs_kesehatan' => 'nullable|numeric|min:0',
            'bpjs_ketenagakerjaan' => 'nullable|numeric|min:0',
            'pph' => 'nullable|numeric|min:0',
            'thr' => 'nullable|numeric|min:0',
            'lembur' => 'nullable|numeric|min:0',
            'potongan' => 'nullable|numeric|min:0',
        ]);

        // Auto-calc total_diterima
        $validated['total_diterima'] = (
            ($validated['gaji_pokok'] ?? 0) +
            ($validated['tunjangan'] ?? 0) +
            ($validated['thr'] ?? 0) +
            ($validated['lembur'] ?? 0) -
            ($validated['potongan'] ?? 0) -
            ($validated['bpjs_kesehatan'] ?? 0) -
            ($validated['bpjs_ketenagakerjaan'] ?? 0) -
            ($validated['pph'] ?? 0)
        );

        PayrollItem::create($validated);

        session()->flash('success', 'Payroll item berhasil ditambahkan.');
        return redirect()->route('payroll-items.index');
    }

    public function show(string $id)
    {
        $item = PayrollItem::with(['payrollPeriod', 'employee'])->findOrFail($id);
        return view('payroll-items.show', compact('item'));
    }

    public function edit(string $id)
    {
        $item = PayrollItem::findOrFail($id);
        $payroll_periods = PayrollPeriod::all();
        $employees = Employee::where('status', 'aktif')->get();
        return view('payroll-items.edit', compact('item', 'payroll_periods', 'employees'));
    }

    public function update(Request $request, string $id)
    {
        $item = PayrollItem::findOrFail($id);

        $validated = $request->validate([
            'payroll_period_id' => 'required|exists:payroll_periods,id',
            'employee_id' => 'required|exists:employees,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan' => 'nullable|numeric|min:0',
            'bpjs_kesehatan' => 'nullable|numeric|min:0',
            'bpjs_ketenagakerjaan' => 'nullable|numeric|min:0',
            'pph' => 'nullable|numeric|min:0',
            'thr' => 'nullable|numeric|min:0',
            'lembur' => 'nullable|numeric|min:0',
            'potongan' => 'nullable|numeric|min:0',
        ]);

        // Auto-calc total_diterima
        $validated['total_diterima'] = (
            ($validated['gaji_pokok'] ?? 0) +
            ($validated['tunjangan'] ?? 0) +
            ($validated['thr'] ?? 0) +
            ($validated['lembur'] ?? 0) -
            ($validated['potongan'] ?? 0) -
            ($validated['bpjs_kesehatan'] ?? 0) -
            ($validated['bpjs_ketenagakerjaan'] ?? 0) -
            ($validated['pph'] ?? 0)
        );

        $item->update($validated);

        session()->flash('success', 'Payroll item berhasil diperbarui.');
        return redirect()->route('payroll-items.index');
    }

    public function destroy(string $id)
    {
        $item = PayrollItem::findOrFail($id);
        $item->delete();

        session()->flash('success', 'Payroll item berhasil dihapus.');
        return redirect()->route('payroll-items.index');
    }
}
