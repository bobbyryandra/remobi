<?php

namespace App\Http\Controllers;

use App\Models\FuelPolicy;
use App\Models\Booking;
use Illuminate\Http\Request;

class FuelPolicyController extends Controller
{
    public function index()
    {
        $query = FuelPolicy::with('booking');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('notes', 'like', "%{$search}%")
                  ->orWhereHas('booking', fn($bq) => $bq->where('no_booking', 'like', "%{$search}%"));
            });
        }

        $fuelPolicies = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'      => FuelPolicy::count(),
            'ada_charge' => FuelPolicy::where('fuel_charge', '>', 0)->count(),
            'total_charge' => FuelPolicy::sum('fuel_charge') ?? 0,
            'kosong'     => FuelPolicy::where('fuel_level_end', 'empty')->count(),
        ];

        return view('fuel-policies.index', compact('fuelPolicies', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('fuel-policies.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'fuel_level_start' => 'required|in:full,three_quarters,half,quarter,empty',
            'fuel_level_end' => 'required|in:full,three_quarters,half,quarter,empty',
            'fuel_charge' => 'nullable|numeric|min:0',
        ]);

        FuelPolicy::create($validated);

        session()->flash('success', 'Fuel Policy berhasil ditambahkan.');
        return redirect()->route('fuel-policies.index');
    }

    public function show(string $id)
    {
        $fuelPolicy = FuelPolicy::with('booking')->findOrFail($id);
        return view('fuel-policies.show', compact('fuelPolicy'));
    }

    public function edit(string $id)
    {
        $fuelPolicy = FuelPolicy::findOrFail($id);
        $bookings = Booking::all();
        return view('fuel-policies.edit', compact('fuelPolicy', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $fuelPolicy = FuelPolicy::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'fuel_level_start' => 'required|in:full,three_quarters,half,quarter,empty',
            'fuel_level_end' => 'required|in:full,three_quarters,half,quarter,empty',
            'fuel_charge' => 'nullable|numeric|min:0',
        ]);

        $fuelPolicy->update($validated);

        session()->flash('success', 'Fuel Policy berhasil diperbarui.');
        return redirect()->route('fuel-policies.index');
    }

    public function destroy(string $id)
    {
        $fuelPolicy = FuelPolicy::findOrFail($id);
        $fuelPolicy->delete();

        session()->flash('success', 'Fuel Policy berhasil dihapus.');
        return redirect()->route('fuel-policies.index');
    }
}
