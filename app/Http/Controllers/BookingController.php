<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Unit;
use App\Models\Driver;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    use HandlesExports;

    public function index()
    {
        $query = Booking::with(['customer', 'unit', 'driver']);

        // Filters
        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('no_booking', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('nama', 'like', "%{$search}%"))
                  ->orWhereHas('unit', fn($qu) => $qu->where('plat_nomor', 'like', "%{$search}%"));
            });
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($tipe = request('tipe')) {
            $query->where('tipe', $tipe);
        }

        $bookings = $query->paginate(15)->withQueryString();

        // Stats
        $allBookings = \App\Models\Booking::query();
        $stats = [
            'total' => \App\Models\Booking::count(),
            'active' => \App\Models\Booking::where('status', 'active')->count(),
            'inquiry' => \App\Models\Booking::where('status', 'inquiry')->count(),
            'booked' => \App\Models\Booking::where('status', 'booked')->count(),
            'revenue' => \App\Models\Booking::whereNotIn('status', ['cancelled'])->sum('total') ?? 0,
        ];

        $title = 'Booking';
        return view('bookings.index', compact('bookings', 'stats', 'title'));
    }

    public function create()
    {
        $customers = Customer::all();
        $units = Unit::where('status', '!=', 'rented')->orderBy('plat_nomor')->get();
        $drivers = Driver::where('status', 'aktif')->get();
        $packages = Package::where('is_active', true)->get();

        return view('bookings.create', compact('customers', 'units', 'drivers', 'packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'unit_id' => 'required|exists:units,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'package_id' => 'nullable|exists:packages,id',
            'tipe' => 'required|in:short_term,long_term',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'tarif_per_hari' => 'required|numeric|min:0',
            'dp' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
            'status' => 'required|in:inquiry,booked,active,completed,cancelled',
        ]);

        $validated['no_booking'] = 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $tglMulai = \Carbon\Carbon::parse($validated['tgl_mulai']);
        $tglSelesai = \Carbon\Carbon::parse($validated['tgl_selesai']);
        $validated['durasi_hari'] = $tglMulai->diffInDays($tglSelesai) + 1;

        $validated['subtotal'] = $validated['durasi_hari'] * $validated['tarif_per_hari'];
        $validated['ppn_rate'] = 11.00;
        $validated['ppn_amount'] = $validated['subtotal'] * ($validated['ppn_rate'] / 100);
        $validated['total'] = $validated['subtotal'] + $validated['ppn_amount'];

        Booking::create($validated);

        \App\Services\NotificationService::notifyNewBooking(
            Booking::latest()->first()->id,
            $validated['no_booking'],
            \App\Models\Customer::find($validated['customer_id'])?->nama ?? '-',
            trim(($unit = \App\Models\Unit::find($validated['unit_id'])) ? "{$unit->merk} {$unit->model} {$unit->plat_nomor}" : '')
        );

        session()->flash('success', 'Booking berhasil ditambahkan.');
        return redirect()->route('bookings.index');
    }

    public function show(string $id)
    {
        $booking = Booking::with([
            'customer', 'unit', 'driver', 'package',
            'contract', 'payments', 'inspections', 'documents',
        ])->findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    public function edit(string $id)
    {
        $booking = Booking::findOrFail($id);
        $customers = Customer::all();
        $units = Unit::whereIn('status', ['available', 'rented'])->get();
        $drivers = Driver::whereIn('status', ['aktif', 'cuti'])->get();
        $packages = Package::all();

        return view('bookings.edit', compact('booking', 'customers', 'units', 'drivers', 'packages'));
    }

    public function update(Request $request, string $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'unit_id' => 'required|exists:units,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'package_id' => 'nullable|exists:packages,id',
            'tipe' => 'required|in:short_term,long_term',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'tarif_per_hari' => 'required|numeric|min:0',
            'dp' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
            'status' => 'required|in:inquiry,booked,active,completed,cancelled',
        ]);

        $tglMulai = \Carbon\Carbon::parse($validated['tgl_mulai']);
        $tglSelesai = \Carbon\Carbon::parse($validated['tgl_selesai']);
        $validated['durasi_hari'] = $tglMulai->diffInDays($tglSelesai) + 1;

        $validated['subtotal'] = $validated['durasi_hari'] * $validated['tarif_per_hari'];
        $validated['ppn_rate'] = 11.00;
        $validated['ppn_amount'] = $validated['subtotal'] * ($validated['ppn_rate'] / 100);
        $validated['total'] = $validated['subtotal'] + $validated['ppn_amount'];

        $booking->update($validated);

        session()->flash('success', 'Booking berhasil diperbarui.');
        return redirect()->route('bookings.index');
    }

    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        session()->flash('success', 'Booking berhasil dihapus.');
        return redirect()->route('bookings.index');
    }

    /**
     * Export bookings to CSV, Excel (.xls), or PDF.
     * Usage: /bookings/export?format=csv|excel|pdf
     */
    public function exportBookings(Request $request)
    {
        $format = $request->get('format', 'csv');

        $query = Booking::with(['customer', 'unit', 'driver']);

        // Apply same filters as index
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('no_booking', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn($cq) => $cq->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('unit', fn($qu) => $qu->where('plat_nomor', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($tipe = $request->get('tipe')) {
            $query->where('tipe', $tipe);
        }

        $bookings = $query->latest()->get();

        $headers = ['No. Booking', 'Customer', 'Tipe', 'Kendaraan', 'Tgl Mulai', 'Tgl Selesai', 'Durasi (hari)', 'Tarif/Hari', 'Subtotal', 'PPN', 'Total', 'DP', 'Status'];

        $rows = $bookings->map(fn($b) => [
            $b->no_booking,
            $b->customer?->nama ?? '-',
            $b->tipe ?? '-',
            trim(($b->unit?->plat_nomor ?? '') . ' ' . ($b->unit?->merk ?? '') . ' ' . ($b->unit?->model ?? '')),
            $b->tgl_mulai?->format('Y-m-d') ?? '-',
            $b->tgl_selesai?->format('Y-m-d') ?? '-',
            $b->durasi_hari ?? 0,
            $b->tarif_per_hari ?? 0,
            $b->subtotal ?? 0,
            $b->ppn_amount ?? 0,
            $b->total ?? 0,
            $b->dp ?? 0,
            $b->status ?? '-',
        ])->toArray();

        $filename = 'Data-Booking-' . now()->format('Ymd-His');

        return match ($format) {
            'pdf' => $this->exportPdf($filename, 'Laporan Data Booking', $headers, $rows),
            'excel' => $this->exportExcel($filename, 'Data Booking', $headers, $rows),
            default => $this->exportCsv($filename, $headers, $rows),
        };
    }
}
