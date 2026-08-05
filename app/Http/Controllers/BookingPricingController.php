<?php

namespace App\Http\Controllers;

use App\Models\BookingPricing;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingPricingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = BookingPricing::with('booking');

        if ($search) {
            $query->whereHas('booking', function ($q) use ($search) {
                $q->where('no_booking', 'like', "%{$search}%");
            });
        }

        $pricings = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => BookingPricing::count(),
            'avg_final_rate' => BookingPricing::avg('final_rate') ?? 0,
            'total_promo' => BookingPricing::sum('promo_discount') ?? 0,
            'grand_total' => BookingPricing::sum('total') ?? 0,
        ];

        return view('booking-pricing.index', compact('pricings', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('booking-pricing.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id|unique:booking_pricing,booking_id',
            'base_rate' => 'required|numeric|min:0',
            'seasonal_multiplier' => 'nullable|numeric|min:0',
            'promo_discount' => 'nullable|numeric|min:0',
            'corporate_rate' => 'nullable|numeric|min:0',
            'final_rate' => 'required|numeric|min:0',
            'ppn' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        BookingPricing::create($validated);

        session()->flash('success', 'Booking pricing berhasil ditambahkan.');
        return redirect()->route('booking-pricing.index');
    }

    public function show(string $id)
    {
        $bookingPricing = BookingPricing::with('booking')->findOrFail($id);
        return view('booking-pricing.show', compact('bookingPricing'));
    }

    public function edit(string $id)
    {
        $bookingPricing = BookingPricing::findOrFail($id);
        $bookings = Booking::all();
        return view('booking-pricing.edit', compact('bookingPricing', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $bookingPricing = BookingPricing::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id|unique:booking_pricing,booking_id,' . $id,
            'base_rate' => 'required|numeric|min:0',
            'seasonal_multiplier' => 'nullable|numeric|min:0',
            'promo_discount' => 'nullable|numeric|min:0',
            'corporate_rate' => 'nullable|numeric|min:0',
            'final_rate' => 'required|numeric|min:0',
            'ppn' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        $bookingPricing->update($validated);

        session()->flash('success', 'Booking pricing berhasil diperbarui.');
        return redirect()->route('booking-pricing.index');
    }

    public function destroy(string $id)
    {
        $bookingPricing = BookingPricing::findOrFail($id);
        $bookingPricing->delete();

        session()->flash('success', 'Booking pricing berhasil dihapus.');
        return redirect()->route('booking-pricing.index');
    }
}
