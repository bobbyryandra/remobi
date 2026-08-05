<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(15);
        $stats = [
            'total' => Customer::count(),
            'active' => Customer::where('risk_score', 'good')->count(),
            'corporate' => Customer::where('tipe', 'perusahaan')->count(),
            'blacklisted' => Customer::where('risk_score', 'blacklist')->count(),
        ];
        $title = 'Customer';
        return view('customers.index', compact('customers', 'stats', 'title'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:32|unique:customers,no_ktp',
            'no_sim' => 'nullable|string|max:32',
            'alamat' => 'nullable|string',
            'telp' => 'nullable|string|max:20',
            'tipe' => 'required|in:individual,perusahaan',
            'perusahaan' => 'nullable|string|max:255',
            'risk_score' => 'required|in:good,flagged,blacklist',
        ]);

        Customer::create($validated);

        session()->flash('success', 'Customer berhasil ditambahkan.');
        return redirect()->route('customers.index');
    }

    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.show', compact('customer'));
    }

    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:32|unique:customers,no_ktp,' . $customer->id,
            'no_sim' => 'nullable|string|max:32',
            'alamat' => 'nullable|string',
            'telp' => 'nullable|string|max:20',
            'tipe' => 'required|in:individual,perusahaan',
            'perusahaan' => 'nullable|string|max:255',
            'risk_score' => 'required|in:good,flagged,blacklist',
        ]);

        $customer->update($validated);

        session()->flash('success', 'Customer berhasil diperbarui.');
        return redirect()->route('customers.index');
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        session()->flash('success', 'Customer berhasil dihapus.');
        return redirect()->route('customers.index');
    }
}
