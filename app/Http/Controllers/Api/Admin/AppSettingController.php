<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function index()
    {
        return response()->json([
            'site_name'    => AppSetting::get('site_name', 'Himalayan Farmers Alliance'),
            'contact_email' => AppSetting::get('contact_email', 'info@himalayanfarmersalliance.com'),
            'contact_phone' => AppSetting::get('contact_phone', ''),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name'     => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
        ]);

        foreach ($validated as $key => $value) {
            AppSetting::set($key, $value);
        }

        return response()->json([
            'message' => 'Settings saved.',
            'data' => [
                'site_name'    => AppSetting::get('site_name'),
                'contact_email' => AppSetting::get('contact_email'),
                'contact_phone' => AppSetting::get('contact_phone'),
            ],
        ]);
    }
}
