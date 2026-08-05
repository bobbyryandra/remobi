<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $groups = [
            'company'  => 'Profil Perusahaan',
            'tarif'    => 'Tarif & Biaya',
            'policy'   => 'Kebijakan Operasional',
            'midtrans' => 'Payment Gateway (Midtrans)',
            'whatsapp' => 'WhatsApp (Fonnte)',
            'kledo'    => 'Kledo Accounting',
        ];

        $settings = Setting::orderBy('group')->orderBy('id')->get()->groupBy('group');
        $title = 'Pengaturan';

        return view('settings.index', compact('settings', 'groups', 'title'));
    }

    public function update(Request $request)
    {
        $group = $request->input('group');

        foreach ($request->input('settings', []) as $key => $value) {
            if (is_bool($value)) {
                $value = $value ? '1' : '0';
            }
            Setting::set("{$group}.{$key}", (string) $value);
        }

        return redirect()->route('settings.index', ['tab' => $group])
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
