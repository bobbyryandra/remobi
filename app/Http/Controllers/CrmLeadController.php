<?php

namespace App\Http\Controllers;

use App\Models\CrmLead;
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
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($sumber = request('sumber')) {
            $query->where('sumber', $sumber);
        }

        $leads = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'   => CrmLead::count(),
            'baru'    => CrmLead::where('status', 'baru')->count(),
            'deal'    => CrmLead::where('status', 'deal')->count(),
            'nilai_pipeline' => CrmLead::whereNotIn('status', ['batal'])->sum('estimasi_nilai') ?? 0,
        ];

        return view('crm-leads.index', compact('leads', 'stats'));
    }

    public function create()
    {
        return view('crm-leads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'perusahaan' => 'nullable|string|max:255',
            'sumber' => 'required|in:walk_in,referral,telepon,whatsapp,instagram,website,lainnya',
            'status' => 'required|in:baru,dihubungi,negosiasi,deal,batal',
            'estimasi_nilai' => 'nullable|numeric|min:0',
        ]);

        CrmLead::create($validated);

        session()->flash('success', 'CRM lead berhasil ditambahkan.');
        return redirect()->route('crm-leads.index');
    }

    public function show(string $id)
    {
        $lead = CrmLead::with('followups')->findOrFail($id);
        return view('crm-leads.show', compact('lead'));
    }

    public function edit(string $id)
    {
        $lead = CrmLead::findOrFail($id);
        return view('crm-leads.edit', compact('lead'));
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
            'status' => 'required|in:baru,dihubungi,negosiasi,deal,batal',
            'estimasi_nilai' => 'nullable|numeric|min:0',
        ]);

        $lead->update($validated);

        session()->flash('success', 'CRM lead berhasil diperbarui.');
        return redirect()->route('crm-leads.index');
    }

    public function destroy(string $id)
    {
        $lead = CrmLead::findOrFail($id);
        $lead->delete();

        session()->flash('success', 'CRM lead berhasil dihapus.');
        return redirect()->route('crm-leads.index');
    }
}
