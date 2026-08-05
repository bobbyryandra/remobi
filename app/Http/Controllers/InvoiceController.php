<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Booking;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    use HandlesExports;

    public function index()
    {
        $search = request('search');
        $status = request('status');

        $invoices = Invoice::with('booking')
            ->when($search, fn($q) => $q->where('no_invoice', 'like', "%{$search}%"))
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Invoice::count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'outstanding' => Invoice::whereIn('status', ['draft', 'sent'])->count(),
            'total_amount' => Invoice::sum('total'),
        ];

        return view('invoices.index', compact('invoices', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('invoices.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'no_invoice' => 'required|string|max:50|unique:invoices,no_invoice',
            'dpp' => 'required|numeric|min:0',
            'ppn_rate' => 'required|numeric|min:0',
            'ppn_amount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:draft,sent,paid,cancelled',
            'due_date' => 'nullable|date',
        ]);

        Invoice::create($validated);

        session()->flash('success', 'Invoice berhasil ditambahkan.');
        return redirect()->route('invoices.index');
    }

    public function show(string $id)
    {
        $invoice = Invoice::with('booking')->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    public function edit(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        $bookings = Booking::all();
        return view('invoices.edit', compact('invoice', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'no_invoice' => 'required|string|max:50|unique:invoices,no_invoice,' . $id,
            'dpp' => 'required|numeric|min:0',
            'ppn_rate' => 'required|numeric|min:0',
            'ppn_amount' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:draft,sent,paid,cancelled',
            'due_date' => 'nullable|date',
        ]);

        $invoice->update($validated);

        session()->flash('success', 'Invoice berhasil diperbarui.');
        return redirect()->route('invoices.index');
    }

    public function destroy(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        session()->flash('success', 'Invoice berhasil dihapus.');
        return redirect()->route('invoices.index');
    }

    /**
     * Export invoices to CSV, Excel (.xls), or PDF.
     * Usage: /invoices/export?format=csv|excel|pdf
     */
    public function exportInvoices(Request $request)
    {
        $format = $request->get('format', 'csv');

        $query = Invoice::with('booking');

        if ($search = $request->get('search')) {
            $query->where('no_invoice', 'like', "%{$search}%");
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $invoices = $query->latest()->get();

        $headers = ['No. Invoice', 'No. Booking', 'DPP', 'PPN Rate (%)', 'PPN Amount', 'Total', 'Jatuh Tempo', 'Status'];

        $rows = $invoices->map(fn($inv) => [
            $inv->no_invoice,
            $inv->booking?->no_booking ?? '-',
            $inv->dpp ?? 0,
            $inv->ppn_rate ?? 0,
            $inv->ppn_amount ?? 0,
            $inv->total ?? 0,
            $inv->due_date?->format('Y-m-d') ?? '-',
            $inv->status ?? '-',
        ])->toArray();

        $filename = 'Data-Invoice-' . now()->format('Ymd-His');

        return match ($format) {
            'pdf' => $this->exportPdf($filename, 'Laporan Data Invoice', $headers, $rows),
            'excel' => $this->exportExcel($filename, 'Data Invoice', $headers, $rows),
            default => $this->exportCsv($filename, $headers, $rows),
        };
    }
}
