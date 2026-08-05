<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Download rental contract (Kontrak) PDF for a booking.
     */
    public function generateKontrak(Booking $booking)
    {
        $booking->load(['customer', 'unit', 'driver']);

        $company = [
            'nama_perusahaan' => Setting::get('company.nama_perusahaan') ?? 'Remobi',
            'nama_legal'      => Setting::get('company.nama_legal') ?? 'PT Remobi Indonesia',
            'npwp'            => Setting::get('company.npwp'),
            'alamat'          => Setting::get('company.alamat'),
            'telp'            => Setting::get('company.telp'),
            'email'           => Setting::get('company.email'),
            'logo'            => Setting::get('company.logo'),
        ];

        $pdf = Pdf::loadView('documents.kontrak', compact('booking', 'company'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Kontrak-' . $booking->no_booking . '.pdf');
    }

    /**
     * Download invoice PDF.
     */
    public function generateInvoice(Invoice $invoice)
    {
        $invoice->load('booking.customer', 'booking.unit');

        $company = [
            'nama_perusahaan' => Setting::get('company.nama_perusahaan') ?? 'Remobi',
            'nama_legal'      => Setting::get('company.nama_legal') ?? 'PT Remobi Indonesia',
            'npwp'            => Setting::get('company.npwp'),
            'alamat'          => Setting::get('company.alamat'),
            'telp'            => Setting::get('company.telp'),
            'email'           => Setting::get('company.email'),
            'logo'            => Setting::get('company.logo'),
        ];

        $pdf = Pdf::loadView('documents.invoice', compact('invoice', 'company'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $invoice->no_invoice . '.pdf');
    }

    public function index()
    {
        $query = Document::with('booking');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('original_name', 'like', "%{$search}%")
                  ->orWhereHas('booking', fn($bq) => $bq->where('no_booking', 'like', "%{$search}%"));
            });
        }
        if ($tipe = request('tipe')) {
            $query->where('tipe', $tipe);
        }

        $documents = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'   => Document::count(),
            'ktp'     => Document::where('tipe', 'ktp')->count(),
            'kontrak' => Document::where('tipe', 'kontrak')->count(),
            'lainnya' => Document::whereNotIn('tipe', ['ktp', 'kontrak'])->count(),
        ];

        return view('documents.index', compact('documents', 'stats'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('documents.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'tipe' => 'required|in:ktp,sim,kontrak,foto_unit,jaminan,lainnya',
            'original_name' => 'required|string|max:255',
            'file_url' => 'required|string|max:255',
        ]);

        Document::create($validated);

        session()->flash('success', 'Dokumen berhasil ditambahkan.');
        return redirect()->route('documents.index');
    }

    public function show(string $id)
    {
        $document = Document::with('booking')->findOrFail($id);
        return view('documents.show', compact('document'));
    }

    public function edit(string $id)
    {
        $document = Document::findOrFail($id);
        $bookings = Booking::all();
        return view('documents.edit', compact('document', 'bookings'));
    }

    public function update(Request $request, string $id)
    {
        $document = Document::findOrFail($id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'tipe' => 'required|in:ktp,sim,kontrak,foto_unit,jaminan,lainnya',
            'original_name' => 'required|string|max:255',
            'file_url' => 'required|string|max:255',
        ]);

        $document->update($validated);

        session()->flash('success', 'Dokumen berhasil diperbarui.');
        return redirect()->route('documents.index');
    }

    public function destroy(string $id)
    {
        $document = Document::findOrFail($id);
        $document->delete();

        session()->flash('success', 'Dokumen berhasil dihapus.');
        return redirect()->route('documents.index');
    }

    /**
     * Download amortization schedule PDF for a corporate annual contract.
     * Shows the 12-month payment schedule with status per invoice.
     */
    public function generateAmortization(Booking $booking)
    {
        $booking->load(['customer', 'unit', 'invoices' => fn($q) => $q->orderBy('due_date')]);

        $company = [
            'nama_perusahaan' => Setting::get('company.nama_perusahaan') ?? 'Remobi',
            'nama_legal'      => Setting::get('company.nama_legal') ?? 'PT Remobi Indonesia',
            'npwp'            => Setting::get('company.npwp'),
            'alamat'          => Setting::get('company.alamat'),
            'telp'            => Setting::get('company.telp'),
            'email'           => Setting::get('company.email'),
            'logo'            => Setting::get('company.logo'),
        ];

        $invoices = $booking->invoices;

        // If invoices not generated yet, return with empty collection
        if ($invoices->isEmpty()) {
            return redirect()->back()->with('error', 'Jadwal invoice belum di-generate untuk kontrak ini.');
        }

        $pdf = Pdf::loadView('documents.amortization', compact('booking', 'invoices', 'company'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Jadwal-Pembayaran-' . $booking->no_booking . '.pdf');
    }
}
