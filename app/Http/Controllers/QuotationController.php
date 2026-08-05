<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\Customer;
use App\Models\Unit;
use App\Models\Booking;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function index()
    {
        $search = request('search');
        $status = request('status');

        $quotations = Quotation::with(['customer', 'unit', 'booking'])
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('no_quotation', 'like', "%{$search}%")
                        ->orWhere('nama_customer', 'like', "%{$search}%")
                        ->orWhere('perusahaan', 'like', "%{$search}%");
                });
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'          => Quotation::count(),
            'draft'          => Quotation::where('status', 'draft')->count(),
            'sent'           => Quotation::where('status', 'sent')->count(),
            'accepted'       => Quotation::where('status', 'accepted')->count(),
            'total_value'    => Quotation::whereIn('status', ['sent', 'accepted'])->sum('total'),
        ];

        return view('quotations.index', compact('quotations', 'stats'));
    }

    public function create()
    {
        $customers = Customer::orderBy('nama')->get();
        $units     = Unit::where('status', 'available')->orderBy('merk')->get();
        $noQuotation = Quotation::generateNumber();

        return view('quotations.create', compact('customers', 'units', 'noQuotation'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateQuotation($request);

        // Auto-fill customer snapshot if customer_id selected
        if (!empty($validated['customer_id'])) {
            $customer = Customer::find($validated['customer_id']);
            if ($customer) {
                $validated['nama_customer']  = $validated['nama_customer'] ?? $customer->nama;
                $validated['perusahaan']     = $validated['perusahaan'] ?? $customer->perusahaan;
                $validated['telp_customer']  = $validated['telp_customer'] ?? $customer->telp;
            }
        }

        // Auto-fill unit snapshot if unit_id selected
        if (!empty($validated['unit_id'])) {
            $unit = Unit::find($validated['unit_id']);
            if ($unit) {
                $validated['nama_unit']  = $validated['nama_unit'] ?? trim(($unit->merk ?? '') . ' ' . ($unit->model ?? ''));
                $validated['plat_nomor'] = $validated['plat_nomor'] ?? $unit->plat_nomor;
            }
        }

        // Auto-calc durasi, subtotal, ppn, total
        $validated = $this->recalculate($validated);

        Quotation::create($validated);

        session()->flash('success', 'Penawaran harga berhasil dibuat.');
        return redirect()->route('quotations.index');
    }

    public function show(string $id)
    {
        $quotation = Quotation::with(['customer', 'unit', 'booking'])->findOrFail($id);
        return view('quotations.show', compact('quotation'));
    }

    public function edit(string $id)
    {
        $quotation = Quotation::findOrFail($id);
        $customers = Customer::orderBy('nama')->get();
        $units     = Unit::orderBy('merk')->get();

        return view('quotations.edit', compact('quotation', 'customers', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $quotation = Quotation::findOrFail($id);
        $validated = $this->validateQuotation($request, $id);

        $validated = $this->recalculate($validated);

        $quotation->update($validated);

        session()->flash('success', 'Penawaran harga berhasil diperbarui.');
        return redirect()->route('quotations.index');
    }

    public function destroy(string $id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation->delete();

        session()->flash('success', 'Penawaran harga berhasil dihapus.');
        return redirect()->route('quotations.index');
    }

    /**
     * Download quotation as PDF (matches kontrak.blade.php style).
     */
    public function pdf(string $id)
    {
        $quotation = Quotation::with(['customer', 'unit'])->findOrFail($id);

        $company = [
            'nama_perusahaan' => Setting::get('company.nama_perusahaan') ?? 'Remobi',
            'nama_legal'      => Setting::get('company.nama_legal') ?? 'PT Remobi Indonesia',
            'npwp'            => Setting::get('company.npwp'),
            'alamat'          => Setting::get('company.alamat'),
            'telp'            => Setting::get('company.telp'),
            'email'           => Setting::get('company.email'),
            'logo'            => Setting::get('company.logo'),
        ];

        $pdf = Pdf::loadView('documents.quotation', compact('quotation', 'company'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Penawaran-' . $quotation->no_quotation . '.pdf');
    }

    /**
     * Convert an accepted quotation into a booking.
     */
    public function convertToBooking(string $id)
    {
        $quotation = Quotation::findOrFail($id);

        if ($quotation->status !== 'accepted') {
            session()->flash('error', 'Hanya penawaran dengan status "accepted" yang dapat dikonversi menjadi booking.');
            return redirect()->route('quotations.show', $quotation);
        }

        if ($quotation->booking_id) {
            session()->flash('error', 'Penawaran ini sudah dikonversi menjadi booking.');
            return redirect()->route('quotations.show', $quotation);
        }

        // If quotation has no linked customer, auto-create one from snapshot data
        $customerId = $quotation->customer_id;
        if (!$customerId && $quotation->nama_customer) {
            $customer = Customer::create([
                'nama'       => $quotation->nama_customer,
                'no_ktp'     => 'PENDING-' . strtoupper(uniqid()),
                'perusahaan' => $quotation->perusahaan,
                'telp'       => $quotation->telp_customer,
                'tipe'       => $quotation->perusahaan ? 'perusahaan' : 'individual',
            ]);
            $customerId = $customer->id;
            $quotation->update(['customer_id' => $customerId]);
        }

        if (!$customerId) {
            session()->flash('error', 'Tidak dapat membuat booking: data customer tidak lengkap.');
            return redirect()->route('quotations.show', $quotation);
        }

        // If quotation has no linked unit, auto-create one from snapshot data
        $unitId = $quotation->unit_id;
        if (!$unitId && $quotation->plat_nomor) {
            $unit = Unit::firstOrCreate(
                ['plat_nomor' => $quotation->plat_nomor],
                ['merk'       => $quotation->nama_unit],
            );
            $unitId = $unit->id;
            $quotation->update(['unit_id' => $unitId]);
        }

        if (!$unitId) {
            session()->flash('error', 'Tidak dapat membuat booking: data kendaraan tidak lengkap.');
            return redirect()->route('quotations.show', $quotation);
        }

        $noBooking = 'BK-' . now()->format('Ym') . '-' . str_pad((string) (Booking::count() + 1), 4, '0', STR_PAD_LEFT);

        $booking = Booking::create([
            'no_booking'           => $noBooking,
            'customer_id'          => $customerId,
            'unit_id'              => $unitId,
            'driver_id'            => null,
            'package_id'           => null,
            'tipe'                 => $quotation->tipe,
            'tgl_mulai'            => $quotation->tgl_mulai,
            'tgl_selesai'          => $quotation->tgl_selesai,
            'durasi_hari'          => $quotation->durasi_hari,
            'tarif_per_hari'       => $quotation->tarif_per_hari,
            'subtotal'             => $quotation->subtotal,
            'ppn_rate'             => $quotation->ppn_rate,
            'ppn_amount'           => $quotation->ppn_amount,
            'total'                => $quotation->total,
            'dp'                   => 0,
            'denda'                => 0,
            'extra_charge'         => $quotation->extra_charge,
            'vendor_cost'          => 0,
            'vendor_margin'        => 0,
            'is_vendor_unit'       => false,
            'vendor_settlement_id' => null,
            'status'               => 'pending',
            'catatan'              => $quotation->catatan,
        ]);

        $quotation->update(['booking_id' => $booking->id]);

        session()->flash('success', "Penawaran dikonversi menjadi booking {$noBooking}.");
        return redirect()->route('bookings.show', $booking);
    }

    // -----------------------------------------------------------------------
    // Private helpers
    // -----------------------------------------------------------------------

    private function validateQuotation(Request $request, ?string $id = null): array
    {
        return $request->validate([
            'no_quotation'       => 'required|string|max:50|unique:quotations,no_quotation' . ($id ? ",{$id}" : ''),
            'customer_id'        => 'nullable|exists:customers,id',
            'unit_id'            => 'nullable|exists:units,id',
            'nama_customer'      => 'nullable|string|max:255',
            'perusahaan'         => 'nullable|string|max:255',
            'telp_customer'      => 'nullable|string|max:50',
            'email_customer'     => 'nullable|email|max:255',
            'nama_unit'          => 'nullable|string|max:255',
            'plat_nomor'         => 'nullable|string|max:50',
            'tipe'               => 'required|in:short_term,long_term',
            'tgl_mulai'          => 'required|date',
            'tgl_selesai'        => 'required|date|after_or_equal:tgl_mulai',
            'durasi_hari'        => 'nullable|integer|min:1',
            'tarif_per_hari'     => 'required|numeric|min:0',
            'subtotal'           => 'nullable|numeric|min:0',
            'ppn_rate'           => 'required|numeric|min:0|max:100',
            'ppn_amount'         => 'nullable|numeric|min:0',
            'extra_charge'       => 'nullable|numeric|min:0',
            'extra_charge_desc'  => 'nullable|string|max:500',
            'discount'           => 'nullable|numeric|min:0',
            'total'              => 'nullable|numeric|min:0',
            'status'             => 'required|in:draft,sent,accepted,rejected,expired',
            'valid_until'        => 'nullable|date',
            'catatan'            => 'nullable|string|max:1000',
            'syarat_ketentuan'   => 'nullable|string|max:3000',
        ]);
    }

    /**
     * Auto-calculate durasi_hari, subtotal, ppn_amount, and total.
     */
    private function recalculate(array $data): array
    {
        $tglMulai   = \Carbon\Carbon::parse($data['tgl_mulai']);
        $tglSelesai = \Carbon\Carbon::parse($data['tgl_selesai']);
        $data['durasi_hari'] = max(1, (int) $tglMulai->diffInDays($tglSelesai) + 1);

        $tarif      = (float) ($data['tarif_per_hari'] ?? 0);
        $data['subtotal'] = round($tarif * $data['durasi_hari'], 2);

        $ppnRate    = (float) ($data['ppn_rate'] ?? 0);
        $extra      = (float) ($data['extra_charge'] ?? 0);
        $discount   = (float) ($data['discount'] ?? 0);

        $netBeforePpn = $data['subtotal'] + $extra - $discount;
        $data['ppn_amount'] = round($netBeforePpn * ($ppnRate / 100), 2);
        $data['total']      = round($netBeforePpn + $data['ppn_amount'], 2);

        return $data;
    }
}
