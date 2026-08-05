<?php

namespace App\Http\Controllers;

use App\Models\CrmFollowup;
use App\Models\CrmLead;
use Illuminate\Http\Request;

class CrmFollowupController extends Controller
{
    public function index()
    {
        $query = CrmFollowup::with('lead');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('catatan', 'like', "%{$search}%")
                  ->orWhereHas('lead', fn($lq) => $lq->where('nama', 'like', "%{$search}%"));
            });
        }
        if ($hasil = request('hasil')) {
            $query->where('hasil', $hasil);
        }
        if ($tipe = request('tipe')) {
            $query->where('tipe', $tipe);
        }

        $followups = $query->latest('tgl_followup')->paginate(15)->withQueryString();

        $stats = [
            'total'   => CrmFollowup::count(),
            'deal'    => CrmFollowup::where('hasil', 'deal')->count(),
            'positif' => CrmFollowup::where('hasil', 'positif')->count(),
            'followup_lagi' => CrmFollowup::where('hasil', 'followup_lagi')->count(),
        ];

        return view('crm-followups.index', compact('followups', 'stats'));
    }

    public function create()
    {
        $leads = CrmLead::all();
        return view('crm-followups.create', compact('leads'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:crm_leads,id',
            'tipe' => 'required|in:telepon,whatsapp,email,visit,lainnya',
            'catatan' => 'required|string',
            'hasil' => 'required|in:positif,negatif,followup_lagi,deal',
            'tgl_followup' => 'required|date',
            'tgl_followup_berikutnya' => 'nullable|date|after_or_equal:tgl_followup',
        ]);

        CrmFollowup::create($validated);

        // Auto-update lead status if hasil = deal
        if ($validated['hasil'] === 'deal') {
            CrmLead::where('id', $validated['lead_id'])->update(['status' => 'deal']);
        }

        session()->flash('success', 'CRM followup berhasil ditambahkan.');
        return redirect()->route('crm-followups.index');
    }

    public function show(string $id)
    {
        $followup = CrmFollowup::with('lead')->findOrFail($id);
        return view('crm-followups.show', compact('followup'));
    }

    public function edit(string $id)
    {
        $followup = CrmFollowup::findOrFail($id);
        $leads = CrmLead::all();
        return view('crm-followups.edit', compact('followup', 'leads'));
    }

    public function update(Request $request, string $id)
    {
        $followup = CrmFollowup::findOrFail($id);

        $validated = $request->validate([
            'lead_id' => 'required|exists:crm_leads,id',
            'tipe' => 'required|in:telepon,whatsapp,email,visit,lainnya',
            'catatan' => 'required|string',
            'hasil' => 'required|in:positif,negatif,followup_lagi,deal',
            'tgl_followup' => 'required|date',
            'tgl_followup_berikutnya' => 'nullable|date|after_or_equal:tgl_followup',
        ]);

        $followup->update($validated);

        // Auto-update lead status if hasil = deal
        if ($validated['hasil'] === 'deal') {
            CrmLead::where('id', $validated['lead_id'])->update(['status' => 'deal']);
        }

        session()->flash('success', 'CRM followup berhasil diperbarui.');
        return redirect()->route('crm-followups.index');
    }

    public function destroy(string $id)
    {
        $followup = CrmFollowup::findOrFail($id);
        $followup->delete();

        session()->flash('success', 'CRM followup berhasil dihapus.');
        return redirect()->route('crm-followups.index');
    }
}
