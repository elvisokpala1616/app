<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $settings = [
            'store.name' => Setting::get('store.name', ''),
            'store.address' => Setting::get('store.address', ''),
            'store.phone' => Setting::get('store.phone', ''),
            'store.email' => Setting::get('store.email', ''),
            'local.currency_symbol' => Setting::get('local.currency_symbol', '$'),
            'local.timezone' => Setting::get('local.timezone', 'UTC'),
            'local.date_format' => Setting::get('local.date_format', 'Y-m-d H:i'),
            'tax.rate' => Setting::get('tax.rate', 0),
            'pos.receipt_header' => Setting::get('pos.receipt_header', ''),
            'pos.receipt_footer' => Setting::get('pos.receipt_footer', ''),
        ];
        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store.name' => ['nullable','string','max:255'],
            'store.address' => ['nullable','string','max:1000'],
            'store.phone' => ['nullable','string','max:255'],
            'store.email' => ['nullable','email','max:255'],
            'local.currency_symbol' => ['required','string','max:5'],
            'local.timezone' => ['required','string','max:100'],
            'local.date_format' => ['required','string','max:50'],
            'tax.rate' => ['required','numeric','min:0'],
            'pos.receipt_header' => ['nullable','string','max:2000'],
            'pos.receipt_footer' => ['nullable','string','max:2000'],
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('status', 'Settings updated');
    }
}
