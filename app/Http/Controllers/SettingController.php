<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index()
    {
        $title = 'Pengaturan Aplikasi';
        $setting = AppSetting::current();
        $fonts = AppSetting::AVAILABLE_FONTS;
        $presets = AppSetting::SIDEBAR_PRESETS;

        return view('settings.index', compact('title', 'setting', 'fonts', 'presets'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:50'],
            'sidebar_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font_accent' => ['required', 'string', Rule::in(array_keys(AppSetting::AVAILABLE_FONTS))],
        ], [
            'app_name.required' => 'Nama aplikasi wajib diisi.',
            'app_name.max' => 'Nama aplikasi maksimal 50 karakter.',
            'sidebar_color.required' => 'Warna sidebar wajib dipilih.',
            'sidebar_color.regex' => 'Format warna sidebar harus hex valid (contoh: #212529).',
            'font_accent.required' => 'Font accent wajib dipilih.',
            'font_accent.in' => 'Pilihan font accent tidak valid.',
        ]);

        $setting = AppSetting::first() ?? new AppSetting();
        $setting->fill($validated);
        $setting->save();

        AppSetting::clearCache();

        return redirect()
            ->route('settings.index')
            ->with('success', 'Pengaturan aplikasi berhasil diperbarui!');
    }
}
