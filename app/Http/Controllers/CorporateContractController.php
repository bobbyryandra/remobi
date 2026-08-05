<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Unit;
use App\Services\InvoiceScheduler;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CorporateContractController extends Controller
{
    /**
     * Display list of all corporate (tipe=perusahaan) long-term contracts.
     */
    public function index()
    {
        $query = Booking::with(['customer', 'unit', 'invoices'])
            ->where('tipe', 'long_term')
            ->whereHas('customer', fn($q) => $q->where('tipe', 'perusahaan'));

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('no_booking', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('nama', 'like', "%{$search}%")
                      ->orWhere('perusahaan', 'like', "%{$search}%"));
            });
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $contracts = $query->latest()->paginate(15)->withQueryString();

        // KPI stats
        $baseQuery = Booking::where('tipe', 'long_term')
            ->whereHas('customer', fn($q) => $q->where('tipe', 'perusahaan'));

        $totalContracts = (clone $baseQuery)->count();
        $totalAnnualValue = (clone $baseQuery)->sum('total');
        $monthlyRecurring = $totalContracts > 0 ? round($totalAnnualValue / 12) : 0;

        $overdueCount = Invoice::whereHas('booking', fn($q) => $q->where('tipe', 'long_term')
            ->whereHas('customer', fn($cq) => $cq->where('tipe', 'perusahaan')))
            ->where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('due_date', '<', Carbon::today()->toDateString())
            ->count();

        $stats = [
            'total_contracts'    => $totalContracts,
            'total_annual_value' => $totalAnnualValue,
            'monthly_recurring'  => $monthlyRecurring,
            'overdue_count'      => $overdueCount,
        ];

        $title = 'Kontrak Korporat';
        return view('corporate-contracts.index', compact('contracts', 'stats', 'title'));
    }

    /**
     * Show form to create an annual contract.
     */
    public function create()
    {
        $customers = Customer::where('tipe', 'perusahaan')->orderBy('perusahaan')->get();
        $units = Unit::where('status', 'available')->get();

        $title = 'Tambah Kontrak Korporat';
        return view('corporate-contracts.create', compact('customers', 'units', 'title'));
    }

    /**
     * Store a new corporate annual contract booking and auto-generate invoices.
     */
    public function store(Request $request, InvoiceScheduler $scheduler)
    {
        $validated = $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'unit_id'          => 'required|exists:units,id',
            'tgl_mulai'        => 'required|date',
            'monthly_rate'     => 'required|numeric|min:0',
            'billing_cycle'    => 'nullable|in:monthly,quarterly,annual',
            'billing_day'      => 'nullable|integer|min:1|max:28',
            'tarif_per_hari'   => 'nullable|numeric|min:0',
            'dp'               => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
        ]);

        $tglMulai = Carbon::parse($validated['tgl_mulai']);
        $billingCycle = $validated['billing_cycle'] ?? 'monthly';
        $contractMonths = $billingCycle === 'annual' ? 12
            : ($billingCycle === 'quarterly' ? 12 : 12); // annual contract is always 12 months
        $tglSelesai = $tglMulai->copy()->addMonths(12)->subDay();

        $monthlyRate = (float) $validated['monthly_rate'];
        $annualTotal = $monthlyRate * 12; // total = 12 x monthly
        $ppnRate = 11.00;
        $ppnAmount = round($annualTotal * ($ppnRate / 100), 2);
        $subtotal = round($annualTotal - $ppnAmount, 2);

        $tarifPerHari = isset($validated['tarif_per_hari']) && $validated['tarif_per_hari'] > 0
            ? (float) $validated['tarif_per_hari']
            : round($annualTotal / 365, 2);

        $booking = Booking::create([
            'no_booking'        => 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'customer_id'       => $validated['customer_id'],
            'unit_id'           => $validated['unit_id'],
            'tipe'              => 'long_term',
            'tgl_mulai'         => $tglMulai->toDateString(),
            'tgl_selesai'       => $tglSelesai->toDateString(),
            'durasi_hari'       => 365,
            'tarif_per_hari'    => $tarifPerHari,
            'subtotal'          => $subtotal,
            'ppn_rate'          => $ppnRate,
            'ppn_amount'        => $ppnAmount,
            'total'             => $annualTotal,
            'dp'                => $validated['dp'] ?? 0,
            'status'            => 'confirmed',
            'catatan'           => $validated['catatan'] ?? null,
            'billing_cycle'     => $billingCycle,
            'billing_day'       => $validated['billing_day'] ?? 1,
            'contract_signed_at'=> now(),
        ]);

        // Auto-generate monthly invoices
        $invoices = $scheduler->generateSchedule($booking);

        session()->flash('success', 'Kontrak korporat berhasil dibuat. ' . count($invoices) . ' invoice bulanan telah di-generate.');
        return redirect()->route('corporate-contracts.show', $booking);
    }

    /**
     * Show corporate contract detail with monthly invoice schedule.
     */
    public function show(string $id)
    {
        $booking = Booking::with([
            'customer', 'unit', 'driver', 'contract', 'payments',
            'invoices' => fn($q) => $q->orderBy('due_date'),
        ])->findOrFail($id);

        $invoices = $booking->invoices;
        $paidCount = $invoices->where('status', 'paid')->count();
        $overdueCount = $invoices->filter(fn($inv) => in_array($inv->status, ['draft', 'sent', 'overdue'])
            && $inv->due_date && $inv->due_date->isPast())->count();

        $stats = [
            'total_invoices' => $invoices->count(),
            'paid'           => $paidCount,
            'outstanding'    => $invoices->whereIn('status', ['draft', 'sent'])->count(),
            'overdue'        => $overdueCount,
            'collected'      => $invoices->where('status', 'paid')->sum('total'),
            'remaining'      => $invoices->whereIn('status', ['draft', 'sent', 'overdue'])->sum('total'),
        ];

        $title = 'Detail Kontrak Korporat';
        return view('corporate-contracts.show', compact('booking', 'invoices', 'stats', 'title'));
    }

    /**
     * Manually trigger invoice generation for a contract.
     */
    public function generateSchedule(string $id, InvoiceScheduler $scheduler)
    {
        $booking = Booking::findOrFail($id);
        $invoices = $scheduler->generateSchedule($booking);

        session()->flash('success', count($invoices) . ' invoice berhasil di-generate untuk kontrak ' . $booking->no_booking);
        return redirect()->route('corporate-contracts.show', $booking);
    }

    /**
     * AR Aging report: invoices grouped by aging bucket.
     */
    public function arAging()
    {
        $today = Carbon::today();

        $invoices = Invoice::with(['booking.customer', 'booking.unit'])
            ->where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->whereHas('booking', fn($q) => $q->where('tipe', 'long_term'))
            ->orderBy('due_date')
            ->get();

        // Build aging buckets
        $buckets = [
            'current' => ['label' => 'Belum Jatuh Tempo', 'items' => collect(), 'total' => 0],
            '1-30'    => ['label' => '1 - 30 Hari', 'items' => collect(), 'total' => 0],
            '31-60'   => ['label' => '31 - 60 Hari', 'items' => collect(), 'total' => 0],
            '61-90'   => ['label' => '61 - 90 Hari', 'items' => collect(), 'total' => 0],
            '90+'     => ['label' => 'Lebih dari 90 Hari', 'items' => collect(), 'total' => 0],
        ];

        foreach ($invoices as $inv) {
            if (!$inv->due_date || !$inv->due_date->isPast()) {
                $buckets['current']['items']->push($inv);
                $buckets['current']['total'] += (float) $inv->total;
                continue;
            }
            $daysOverdue = $inv->due_date->diffInDays($today);
            if ($daysOverdue <= 30) {
                $buckets['1-30']['items']->push($inv);
                $buckets['1-30']['total'] += (float) $inv->total;
            } elseif ($daysOverdue <= 60) {
                $buckets['31-60']['items']->push($inv);
                $buckets['31-60']['total'] += (float) $inv->total;
            } elseif ($daysOverdue <= 90) {
                $buckets['61-90']['items']->push($inv);
                $buckets['61-90']['total'] += (float) $inv->total;
            } else {
                $buckets['90+']['items']->push($inv);
                $buckets['90+']['total'] += (float) $inv->total;
            }
        }

        $totalOutstanding = $invoices->sum('total');
        $totalInvoices = $invoices->count();

        $stats = [
            'total_outstanding' => $totalOutstanding,
            'total_invoices'    => $totalInvoices,
            'overdue_total'     => $buckets['1-30']['total'] + $buckets['31-60']['total'] + $buckets['61-90']['total'] + $buckets['90+']['total'],
            'current_total'     => $buckets['current']['total'],
        ];

        $title = 'AR Aging Report';
        return view('corporate-contracts.ar-aging', compact('buckets', 'stats', 'title'));
    }

    /**
     * Edit form omitted - corporate contracts are managed via standard booking edit.
     */
    public function edit(string $id)
    {
        return redirect()->route('bookings.edit', $id);
    }

    /**
     * Update is handled by BookingController.
     */
    public function update(Request $request, string $id)
    {
        return redirect()->route('bookings.edit', $id);
    }

    /**
     * Delete corporate contract (deletes the booking).
     */
    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);
        // Delete associated invoices
        Invoice::where('booking_id', $booking->id)->delete();
        $booking->delete();

        session()->flash('success', 'Kontrak korporat berhasil dihapus.');
        return redirect()->route('corporate-contracts.index');
    }
}
