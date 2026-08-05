<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $tipe = $request->get('tipe');

        $query = PromoCode::query();

        if ($search) {
            $query->where('kode', 'like', "%{$search}%");
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($tipe) {
            $query->where('tipe', $tipe);
        }

        $codes = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => PromoCode::count(),
            'active' => PromoCode::where('is_active', true)->count(),
            'inactive' => PromoCode::where('is_active', false)->count(),
            'percent' => PromoCode::where('tipe', 'persentase')->count(),
        ];

        return view('promo-codes.index', compact('codes', 'stats'));
    }

    public function create()
    {
        return view('promo-codes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:promo_codes,kode',
            'tipe' => 'required|in:persentase,nominal',
            'nilai' => 'required|numeric|min:0',
            'min_booking' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'kuota' => 'nullable|integer|min:0',
            'berlaku_mulai' => 'nullable|date',
            'berlaku_selesai' => 'nullable|date|after_or_equal:berlaku_mulai',
            'is_active' => 'nullable|boolean',
        ]);

        PromoCode::create($validated);

        session()->flash('success', 'Promo code berhasil ditambahkan.');
        return redirect()->route('promo-codes.index');
    }

    public function show(string $id)
    {
        $promoCode = PromoCode::findOrFail($id);
        return view('promo-codes.show', compact('promoCode'));
    }

    public function edit(string $id)
    {
        $promoCode = PromoCode::findOrFail($id);
        return view('promo-codes.edit', compact('promoCode'));
    }

    public function update(Request $request, string $id)
    {
        $promoCode = PromoCode::findOrFail($id);

        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:promo_codes,kode,' . $id,
            'tipe' => 'required|in:persentase,nominal',
            'nilai' => 'required|numeric|min:0',
            'min_booking' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'kuota' => 'nullable|integer|min:0',
            'berlaku_mulai' => 'nullable|date',
            'berlaku_selesai' => 'nullable|date|after_or_equal:berlaku_mulai',
            'is_active' => 'nullable|boolean',
        ]);

        $promoCode->update($validated);

        session()->flash('success', 'Promo code berhasil diperbarui.');
        return redirect()->route('promo-codes.index');
    }

    public function destroy(string $id)
    {
        $promoCode = PromoCode::findOrFail($id);
        $promoCode->delete();

        session()->flash('success', 'Promo code berhasil dihapus.');
        return redirect()->route('promo-codes.index');
    }
}
