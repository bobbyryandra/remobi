<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $search = request('search');
        $tipe = request('tipe');
        $status = request('status');

        $employees = Employee::query()
            ->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            })
            ->when($tipe, fn($q) => $q->where('tipe', $tipe))
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Employee::count(),
            'aktif' => Employee::where('status', 'aktif')->count(),
            'supir' => Employee::where('tipe', 'supir')->count(),
            'staff' => Employee::where('tipe', 'staff')->count(),
        ];

        return view('employees.index', compact('employees', 'stats'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:50|unique:employees,nik',
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:100',
            'tipe' => 'required|in:staff,supir,mekanik',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan' => 'nullable|numeric|min:0',
            'bpjs_kesehatan' => 'nullable|numeric|min:0',
            'bpjs_ketenagakerjaan' => 'nullable|numeric|min:0',
            'pph_per_bulan' => 'nullable|numeric|min:0',
            'npwp' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
            'tgl_masuk' => 'required|date',
            'tgl_keluar' => 'nullable|date|after_or_equal:tgl_masuk',
        ]);

        Employee::create($validated);

        session()->flash('success', 'Employee berhasil ditambahkan.');
        return redirect()->route('employees.index');
    }

    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'nik' => 'required|string|max:50|unique:employees,nik,' . $employee->id,
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:100',
            'tipe' => 'required|in:staff,supir,mekanik',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan' => 'nullable|numeric|min:0',
            'bpjs_kesehatan' => 'nullable|numeric|min:0',
            'bpjs_ketenagakerjaan' => 'nullable|numeric|min:0',
            'pph_per_bulan' => 'nullable|numeric|min:0',
            'npwp' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
            'tgl_masuk' => 'required|date',
            'tgl_keluar' => 'nullable|date|after_or_equal:tgl_masuk',
        ]);

        $employee->update($validated);

        session()->flash('success', 'Employee berhasil diperbarui.');
        return redirect()->route('employees.index');
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        session()->flash('success', 'Employee berhasil dihapus.');
        return redirect()->route('employees.index');
    }
}
