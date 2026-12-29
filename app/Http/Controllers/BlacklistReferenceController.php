<?php

namespace App\Http\Controllers;

use App\Models\BlacklistReference;
use Illuminate\Http\Request;

class BlacklistReferenceController extends Controller
{
    public function index()
    {
        $references = BlacklistReference::paginate(15);
        $stats = [
            'total' => BlacklistReference::count(),
        ];
        return view('blacklist-references.index', compact('references', 'stats'));
    }

    public function create()
    {
        return view('blacklist-references.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_ktp' => 'required|string|max:32',
            'no_sim' => 'nullable|string|max:32',
            'nama' => 'required|string|max:255',
            'reason' => 'nullable|string',
        ]);

        BlacklistReference::create($validated);

        session()->flash('success', 'Blacklist reference berhasil ditambahkan.');
        return redirect()->route('blacklist-references.index');
    }

    public function show(string $id)
    {
        $blacklistReference = BlacklistReference::findOrFail($id);
        return view('blacklist-references.show', ['reference' => $blacklistReference]);
    }

    public function edit(string $id)
    {
        $blacklistReference = BlacklistReference::findOrFail($id);
        return view('blacklist-references.edit', ['reference' => $blacklistReference]);
    }

    public function update(Request $request, string $id)
    {
        $blacklistReference = BlacklistReference::findOrFail($id);

        $validated = $request->validate([
            'no_ktp' => 'required|string|max:32',
            'no_sim' => 'nullable|string|max:32',
            'nama' => 'required|string|max:255',
            'reason' => 'nullable|string',
        ]);

        $blacklistReference->update($validated);

        session()->flash('success', 'Blacklist reference berhasil diperbarui.');
        return redirect()->route('blacklist-references.index');
    }

    public function destroy(string $id)
    {
        $blacklistReference = BlacklistReference::findOrFail($id);
        $blacklistReference->delete();

        session()->flash('success', 'Blacklist reference berhasil dihapus.');
        return redirect()->route('blacklist-references.index');
    }
}
