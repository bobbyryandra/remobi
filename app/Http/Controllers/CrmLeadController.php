<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CrmLead;
use App\Models\Customer;
use App\Models\Quotation;
use App\Models\Unit;
use Illuminate\Http\Request;

class CrmLeadController extends Controller
{
    public function index()
    {
        $query = CrmLead::withCount('followups');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%")
                  ->orWhere('perusahaan', 'like', "%{$search}%");
            });
        }
        // Filter by pipeline_stage (new) OR legacy status (backward-compat for old bookmarks)
        if ($stage = request('status')) {
            if (in_array($stage, CrmLead::STAGES, true)) {
                $query->where('pipeline_stage', $stage);
            } else {
                $query->where('status', $stage);
            }
        }
        if ($sumber = request('sumber')) {
            $query->where('sumber', $sumber);
        }

        $leads = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'   => CrmLead::count(),
            'baru'    => CrmLead::where('pipeline_stage', 'prospect')->orWhere('status', 'baru')->count(),
            'deal'    => CrmLead::where('pipeline_stage', 'deal')->count(),
            'nilai_pipeline' => CrmLead::whereNotIn('pipeline_stage', ['lost'])->sum('estimasi_nilai') ?? 0,
        ];

        return view('crm-leads.index', compact('leads', 'stats'));
    }

    /**
     * Kanban pipeline board: leads grouped by pipeline stage.
     */
    public function kanban()
    {
        $stageLabels = [
            'prospect'       => 'Prospect',
            'qualified'      => 'Qualified',
            'quotation_sent' => 'Quotation Sent',
            'negotiation'    => 'Negotiation',
            'deal'           => 'Deal',
            'lost'           => 'Lost',
        ];

        $leadsByStage = [];
        foreach (CrmLead::STAGES as $stage) {
            $leadsByStage[$stage] = CrmLead::with(['quotation', 'booking', 'creator'])
                ->pipeline($stage)
                ->latest()
                ->get();
        }

        $stageTotals = [];
        foreach ($leadsByStage as $stage => $leads) {
            $stageTotals[$stage] = [
                'count' => $leads->count(),
                'value' => $leads->sum(fn ($l) => (float) ($l->estimasi_nilai ?? 0)),
            ];
        }

        $overallStats = [
            'total_leads'   => CrmLead::count(),
            'active_value'  => CrmLead::whereNotIn('pipeline_stage', ['lost', 'deal'])->sum('estimasi_nilai') ?? 0,
            'won_value'     => CrmLead::where('pipeline_stage', 'deal')->sum('estimasi_nilai') ?? 0,
            'won_count'     => CrmLead::where('pipeline_stage', 'deal')->count(),
            'lost_count'    => CrmLead::where('pipeline_stage', 'lost')->count(),
        ];

        return view('crm-leads.kanban', compact('leadsByStage', 'stageLabels', 'stageTotals', 'overallStats'));
    }

    public function create()
    {
        $stages = array_combine(CrmLead::STAGES, [
            'Prospect',
            'Qualified',
            'Quotation Sent',
            'Negotiation',
            'Deal',
            'Lost',
        ]);

        return view('crm-leads.create', compact('stages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'perusahaan' => 'nullable|string|max:255',
            'sumber' => 'required|in:walk_in,referral,telepon,whatsapp,instagram,website,lainnya',
            'status' => 'nullable|in:baru,dihubungi,negosiasi,deal,batal',
            'pipeline_stage' => 'nullable|in:' . implode(',', CrmLead::STAGES),
            'estimasi_nilai' => 'nullable|numeric|min:0',
            'kebutuhan' => 'nullable|string',
        ]);

        // Default pipeline_stage from status if not explicitly set
        if (empty($validated['pipeline_stage'])) {
            $status = $validated['status'] ?? 'baru';
            $validated['pipeline_stage'] = CrmLead::STATUS_TO_STAGE[$status] ?? 'prospect';
        }

        // Keep legacy status in sync
        $stage = $validated['pipeline_stage'];
        $validated['status'] = match ($stage) {
            'prospect'       => 'baru',
            'qualified'      => 'dihubungi',
            'quotation_sent' => 'dihubungi',
            'negotiation'    => 'negosiasi',
            'deal'           => 'deal',
            'lost'           => 'batal',
            default          => 'baru',
        };

        CrmLead::create($validated);

        session()->flash('success', 'CRM lead berhasil ditambahkan.');
        return redirect()->route('crm-leads.index');
    }

    public function show(string $id)
    {
        $lead = CrmLead::with(['followups.follower', 'quotation', 'booking', 'creator'])->findOrFail($id);
        $timeline = $lead->buildTimeline();
        $nextStage = $lead->nextStage();
        $quotations = Quotation::orderBy('created_at', 'desc')->limit(50)->get(['id', 'no_quotation', 'nama_customer']);

        return view('crm-leads.show', compact('lead', 'timeline', 'nextStage', 'quotations'));
    }

    public function edit(string $id)
    {
        $lead = CrmLead::findOrFail($id);
        $stages = array_combine(CrmLead::STAGES, [
            'Prospect',
            'Qualified',
            'Quotation Sent',
            'Negotiation',
            'Deal',
            'Lost',
        ]);
        return view('crm-leads.edit', compact('lead', 'stages'));
    }

    public function update(Request $request, string $id)
    {
        $lead = CrmLead::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'perusahaan' => 'nullable|string|max:255',
            'sumber' => 'required|in:walk_in,referral,telepon,whatsapp,instagram,website,lainnya',
            'status' => 'nullable|in:baru,dihubungi,negosiasi,deal,batal',
            'pipeline_stage' => 'nullable|in:' . implode(',', CrmLead::STAGES),
            'estimasi_nilai' => 'nullable|numeric|min:0',
            'kebutuhan' => 'nullable|string',
        ]);

        // Keep legacy status in sync with pipeline_stage
        if (! empty($validated['pipeline_stage'])) {
            $stage = $validated['pipeline_stage'];
            $validated['status'] = match ($stage) {
                'prospect'       => 'baru',
                'qualified'      => 'dihubungi',
                'quotation_sent' => 'dihubungi',
                'negotiation'    => 'negosiasi',
                'deal'           => 'deal',
                'lost'           => 'batal',
                default          => $validated['status'] ?? 'baru',
            };

            if ($stage === 'deal' && ! $lead->won_at) {
                $validated['won_at'] = now();
            }
        }

        $lead->update($validated);

        session()->flash('success', 'CRM lead berhasil diperbarui.');
        return redirect()->route('crm-leads.show', $lead);
    }

    public function destroy(string $id)
    {
        $lead = CrmLead::findOrFail($id);
        $lead->delete();

        session()->flash('success', 'CRM lead berhasil dihapus.');
        return redirect()->route('crm-leads.index');
    }

    /**
     * Advance a lead to the next pipeline stage.
     */
    public function advanceStage(Request $request, CrmLead $lead)
    {
        $target = $request->input('stage');

        if ($target && in_array($target, CrmLead::STAGES, true)) {
            $lead->advanceTo($target);
        } else {
            $next = $lead->nextStage();
            if (! $next) {
                return back()->withErrors(['stage' => 'Lead sudah berada di tahap akhir.']);
            }
            $lead->advanceTo($next);
        }

        session()->flash('success', 'Lead "' . $lead->nama . '" dimajukan ke tahap: ' . ucfirst(str_replace('_', ' ', $lead->pipeline_stage)));
        return back();
    }

    /**
     * Link a Quotation to a Lead.
     */
    public function linkQuotation(Request $request, string $id)
    {
        $lead = CrmLead::findOrFail($id);

        $validated = $request->validate([
            'quotation_id' => 'required|exists:quotations,id',
        ]);

        $lead->quotation_id = $validated['quotation_id'];

        // Auto-advance to quotation_sent if currently in earlier stage
        if (in_array($lead->pipeline_stage, ['prospect', 'qualified'], true)) {
            $lead->advanceTo('quotation_sent');
        } else {
            $lead->save();
        }

        session()->flash('success', 'Quotation berhasil di-link ke lead.');
        return back();
    }

    /**
     * Convert a deal-ready lead into an actual Booking record.
     * Creates a Customer (if missing), Quotation stub (if missing), and Booking.
     */
    public function convertToBooking(Request $request, string $id)
    {
        $lead = CrmLead::findOrFail($id);

        $validated = $request->validate([
            'unit_id'        => 'required|exists:units,id',
            'tgl_mulai'      => 'required|date',
            'tgl_selesai'    => 'required|date|after_or_equal:tgl_mulai',
            'tarif_per_hari' => 'required|numeric|min:0',
            'package_id'     => 'nullable|exists:packages,id',
            'driver_id'      => 'nullable|exists:drivers,id',
            'tipe'           => 'nullable|in:short_term,long_term',
        ]);

        // 1. Resolve / create Customer from the lead
        $customer = null;
        if ($lead->perusahaan) {
            $customer = Customer::where('perusahaan', $lead->perusahaan)->first();
        }
        if (! $customer && $lead->nama) {
            $customer = Customer::where('nama', $lead->nama)->first();
        }
        if (! $customer) {
            $customer = Customer::create([
                'nama'       => $lead->nama,
                'telp'       => $lead->telepon,
                'tipe'       => $lead->perusahaan ? 'perusahaan' : 'individual',
                'perusahaan' => $lead->perusahaan,
                'risk_score' => 'good',
            ]);
        }

        $tglMulai = \Carbon\Carbon::parse($validated['tgl_mulai']);
        $tglSelesai = \Carbon\Carbon::parse($validated['tgl_selesai']);
        $durasi = max(1, $tglMulai->diffInDays($tglSelesai));
        $subtotal = $validated['tarif_per_hari'] * $durasi;
        $ppnRate = 11;
        $ppnAmount = round($subtotal * $ppnRate / 100);
        $total = $subtotal + $ppnAmount;

        // 2. Generate booking number
        $prefix = 'BK-' . now()->format('Ymd') . '-';
        $latestBooking = Booking::where('no_booking', 'like', $prefix . '%')
            ->orderBy('no_booking', 'desc')->first();
        $nextSeq = 1;
        if ($latestBooking) {
            $nextSeq = (int) substr($latestBooking->no_booking, strlen($prefix)) + 1;
        }
        $noBooking = $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

        // 3. Create the booking
        $booking = Booking::create([
            'no_booking'      => $noBooking,
            'customer_id'     => $customer->id,
            'unit_id'         => $validated['unit_id'],
            'driver_id'       => $validated['driver_id'] ?? null,
            'package_id'      => $validated['package_id'] ?? null,
            'tipe'            => $validated['tipe'] ?? 'short_term',
            'tgl_mulai'       => $validated['tgl_mulai'],
            'tgl_selesai'     => $validated['tgl_selesai'],
            'durasi_hari'     => $durasi,
            'tarif_per_hari'  => $validated['tarif_per_hari'],
            'subtotal'        => $subtotal,
            'ppn_rate'        => $ppnRate,
            'ppn_amount'      => $ppnAmount,
            'total'           => $total,
            'status'          => 'active',
        ]);

        // 4. Optionally create quotation stub if not already linked
        $quotationId = $lead->quotation_id;
        if (! $quotationId) {
            $quotation = Quotation::create([
                'customer_id'   => $customer->id,
                'unit_id'       => $validated['unit_id'],
                'booking_id'    => $booking->id,
                'no_quotation'  => Quotation::generateNumber(),
                'nama_customer' => $customer->nama,
                'perusahaan'    => $customer->perusahaan,
                'telp_customer' => $customer->telp,
                'email_customer'=> $lead->email,
                'nama_unit'     => optional($booking->unit)->merk . ' ' . optional($booking->unit)->model,
                'tipe'          => $validated['tipe'] ?? 'short_term',
                'tgl_mulai'     => $validated['tgl_mulai'],
                'tgl_selesai'   => $validated['tgl_selesai'],
                'durasi_hari'   => $durasi,
                'tarif_per_hari'=> $validated['tarif_per_hari'],
                'subtotal'      => $subtotal,
                'ppn_rate'      => $ppnRate,
                'ppn_amount'    => $ppnAmount,
                'total'         => $total,
                'status'        => 'accepted',
                'valid_until'   => now()->addDays(7),
            ]);
            $quotationId = $quotation->id;
        }

        // 5. Mark as deal
        $lead->markAsDeal($booking->id, $quotationId);

        session()->flash('success', "Lead berhasil dikonversi jadi booking {$noBooking}.");
        return redirect()->route('bookings.show', $booking);
    }

    /**
     * Mark a lead as lost with a reason.
     */
    public function lostLead(Request $request, string $id)
    {
        $lead = CrmLead::findOrFail($id);

        $validated = $request->validate([
            'lost_reason' => 'required|string|max:1000',
        ]);

        $lead->markAsLost($validated['lost_reason']);

        session()->flash('success', 'Lead ditandai sebagai Lost.');
        return back();
    }

    /**
     * Record a customer satisfaction score (1-5) plus notes for a deal-stage lead.
     */
    public function satisfactionSurvey(Request $request, string $id)
    {
        $lead = CrmLead::findOrFail($id);

        $validated = $request->validate([
            'satisfaction_score' => 'required|integer|min:1|max:5',
            'satisfaction_notes' => 'nullable|string|max:1000',
        ]);

        $lead->recordSatisfaction($validated['satisfaction_score'], $validated['satisfaction_notes'] ?? null);

        session()->flash('success', 'Terima kasih, survei kepuasan berhasil disimpan.');
        return back();
    }

    /**
     * Show the standalone satisfaction-survey form.
     */
    public function satisfactionForm(string $id)
    {
        $lead = CrmLead::findOrFail($id);
        return view('crm-leads.satisfaction', compact('lead'));
    }
}
