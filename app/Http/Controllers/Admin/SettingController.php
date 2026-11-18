<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'fields' => Setting::FIELDS,
            'values' => Setting::values(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'brand'      => ['required', 'string', 'max:40'],
            'domain'     => ['required', 'string', 'max:80', 'regex:/^[a-z0-9.\-]+\.[a-z]{2,}$/i'],
            'wa'         => ['required', 'regex:/^62[0-9]{8,13}$/'],
            'instagram'  => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9._]+$/'],
            'price_from' => ['required', 'string', 'max:30'],
            'duration'   => ['required', 'string', 'max:40'],
            'active'     => ['required', 'string', 'max:40'],
        ], [
            'domain.regex'    => 'Domain tidak valid. Contoh: kenira.id (tanpa https://).',
            'wa.regex'        => 'Nomor harus berformat 62 diikuti angka, tanpa + atau spasi. Contoh: 6281234567890.',
            'instagram.regex' => 'Hanya boleh huruf, angka, titik, dan garis bawah (tanpa @).',
        ]);

        foreach (array_keys(Setting::FIELDS) as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? '']);
        }

        return redirect()->route('admin.settings')->with('status', 'Pengaturan disimpan.');
    }
}