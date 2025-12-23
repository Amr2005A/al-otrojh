<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingsController extends Controller
{
    public function index()
    {
        // تحميل الإعدادات من ملف settings.json
        $settings = json_decode(File::get(storage_path('app/settings.json')), true);

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = [
            'app_name' => $request->app_name,
            'system_password' => $request->system_password,
            'invoice_start_number' => $request->invoice_start_number,
        ];

        // حفظ الإعدادات في ملف JSON
        File::put(storage_path('app/settings.json'), json_encode($settings, JSON_PRETTY_PRINT));

        return redirect()->route('settings.index')->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
