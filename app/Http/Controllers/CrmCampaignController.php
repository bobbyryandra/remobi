<?php

namespace App\Http\Controllers;

use App\Models\CrmCampaign;
use Illuminate\Http\Request;

class CrmCampaignController extends Controller
{
    public function index()
    {
        $query = CrmCampaign::query();

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($tipe = request('tipe')) {
            $query->where('tipe', $tipe);
        }

        $campaigns = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'   => CrmCampaign::count(),
            'aktif'   => CrmCampaign::where('status', 'aktif')->count(),
            'deal'    => CrmCampaign::sum('leads_deal') ?? 0,
            'anggaran' => CrmCampaign::sum('anggaran') ?? 0,
        ];

        return view('crm-campaigns.index', compact('campaigns', 'stats'));
    }

    public function create()
    {
        return view('crm-campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:promo,event,email,whatsapp,telepon,lainnya',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'anggaran' => 'nullable|numeric|min:0',
            'target_leads' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,aktif,selesai,dibatalkan',
        ]);

        CrmCampaign::create($validated);

        session()->flash('success', 'CRM campaign berhasil ditambahkan.');
        return redirect()->route('crm-campaigns.index');
    }

    public function show(string $id)
    {
        $campaign = CrmCampaign::findOrFail($id);
        return view('crm-campaigns.show', compact('campaign'));
    }

    public function edit(string $id)
    {
        $campaign = CrmCampaign::findOrFail($id);
        return view('crm-campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, string $id)
    {
        $campaign = CrmCampaign::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:promo,event,email,whatsapp,telepon,lainnya',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'anggaran' => 'nullable|numeric|min:0',
            'target_leads' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,aktif,selesai,dibatalkan',
        ]);

        $campaign->update($validated);

        session()->flash('success', 'CRM campaign berhasil diperbarui.');
        return redirect()->route('crm-campaigns.index');
    }

    public function destroy(string $id)
    {
        $campaign = CrmCampaign::findOrFail($id);
        $campaign->delete();

        session()->flash('success', 'CRM campaign berhasil dihapus.');
        return redirect()->route('crm-campaigns.index');
    }
}
