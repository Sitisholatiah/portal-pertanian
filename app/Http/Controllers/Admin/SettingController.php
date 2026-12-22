<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public const FIELDS = [
        'site_name' => ['Nama institusi', 'text'],
        'hero_title' => ['Judul hero', 'text'],
        'hero_subtitle' => ['Subjudul hero', 'textarea'],
        'greeting_name' => ['Nama pemberi sambutan', 'text'],
        'greeting' => ['Sambutan rektor', 'textarea'],
        'vision' => ['Visi', 'textarea'],
        'mission' => ['Misi (satu poin per baris)', 'textarea'],
        'address' => ['Alamat', 'text'],
        'phone' => ['Telepon', 'text'],
        'email' => ['Email', 'text'],
    ];

    public function edit()
    {
        return view('admin.settings', ['fields' => self::FIELDS, 'values' => Setting::allKeyed()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(collect(self::FIELDS)->map(fn () => ['nullable', 'string', 'max:5000'])->all());
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan situs disimpan.');
    }
}
