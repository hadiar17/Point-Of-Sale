<?php
// app/Http/Controllers/SettingController.php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function update(Request $request)
    {
        $settings = [
            'cafe_name', 'cafe_address', 'cafe_phone', 'cafe_email',
            'tax_percentage', 'service_charge', 'receipt_footer',
        ];

        foreach ($settings as $key) {
            if ($request->has($key)) {
                Setting::setValue($key, $request->input($key));
            }
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}