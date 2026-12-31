<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::current();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'kos_name'        => ['required', 'string', 'max:100'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'address'         => ['nullable', 'string', 'max:500'],
            'latitude'        => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'       => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        // Bersihkan karakter selain angka pada nomor WA (misal: +, spasi, -)
        if (!empty($validated['whatsapp_number'])) {
            $wa = preg_replace('/[^0-9]/', '', $validated['whatsapp_number']);
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            }
            $validated['whatsapp_number'] = $wa;
        }

        $setting = Setting::current();
        $setting->update($validated);

        return back()->with('success', 'Pengaturan kos berhasil diperbarui!');
    }
}