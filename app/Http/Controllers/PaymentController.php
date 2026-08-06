<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use HandlesExports;

    public function index()
    {
        $query = Payment::with('booking');

        // Filters
        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('booking', fn($bq) => $bq->where('no_booking', 'like', "%{$search}%"))
                  ->orWhere('referensi', 'like', "%{$search}%");
            });
        }
        if ($status = request('status')) {
            $query->where('tipe', $status);
        }

        $payments = $query->paginate(15)->withQueryString();

        // Stats
        $stats = [
            'total' => Payment::count(),
            'lunas' => Payment::where('tipe', 'pelunasan')->count(),
            'sebagian' => Payment::where('tipe', 'dp')->count(),
            'belum_bayar' => Booking::whereDoesntHave('payments')->count(),
        ];

        return view('payments.index', compact('payments', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('payments.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'tipe' => 'required|in:dp,pelunasan,denda,extra,refund',
            'jumlah' => 'required|numeric|min:0',
            'metode' => 'required|in:tunai,transfer,kartu,qris',
            'tgl_bayar' => 'required|date',
            'referensi' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        Payment::create($validated);

        $booking = \App\Models\Booking::with('customer')->find($validated['booking_id']);
        \App\Services\NotificationService::notifyPaymentReceived(
            Payment::latest()->first()->id,
            $booking?->no_booking ?? '-',
            (float) $validated['jumlah']
        );

        session()->flash('success', 'Pembayaran berhasil dicatat.');
        return redirect()->route('payments.index');
    }

    public function show(string $id)
    {
        $payment = Payment::with('booking')->findOrFail($id);
        return view('payments.show', compact('payment'));
    }

    public function edit(string $id)
    {
        $payment = Payment::findOrFail($id);
        $bookings = Booking::all();
        return view('payments.edit', compact('payment', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'tipe' => 'required|in:dp,pelunasan,denda,extra,refund',
            'jumlah' => 'required|numeric|min:0',
            'metode' => 'required|in:tunai,transfer,kartu,qris',
            'tgl_bayar' => 'required|date',
            'referensi' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        $payment->update($validated);

        session()->flash('success', 'Pembayaran berhasil diperbarui.');
        return redirect()->route('payments.index');
    }

    public function destroy(string $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        session()->flash('success', 'Pembayaran berhasil dihapus.');
        return redirect()->route('payments.index');
    }

    /**
     * Export payments to CSV, Excel (.xls), or PDF.
     * Usage: /payments/export?format=csv|excel|pdf
     */
    public function exportPayments(Request $request)
    {
        $format = $request->get('format', 'csv');

        $query = Payment::with('booking');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('booking', fn($bq) => $bq->where('no_booking', 'like', "%{$search}%"))
                    ->orWhere('referensi', 'like', "%{$search}%");
            });
        }
        if ($status = $request->get('status')) {
            $query->where('tipe', $status);
        }

        $payments = $query->latest()->get();

        $headers = ['No. Pembayaran', 'No. Booking', 'Tgl Bayar', 'Tipe', 'Jumlah', 'Metode', 'Referensi', 'Catatan'];

        $rows = $payments->map(fn($p) => [
            'PAY-' . str_pad($p->id, 4, '0', STR_PAD_LEFT),
            $p->booking?->no_booking ?? '-',
            $p->tgl_bayar?->format('Y-m-d') ?? '-',
            $p->tipe ?? '-',
            $p->jumlah ?? 0,
            $p->metode ?? '-',
            $p->referensi ?? '-',
            $p->catatan ?? '-',
        ])->toArray();

        $filename = 'Data-Pembayaran-' . now()->format('Ymd-His');

        return match ($format) {
            'pdf' => $this->exportPdf($filename, 'Laporan Data Pembayaran', $headers, $rows),
            'excel' => $this->exportExcel($filename, 'Data Pembayaran', $headers, $rows),
            default => $this->exportCsv($filename, $headers, $rows),
        };
    }
}