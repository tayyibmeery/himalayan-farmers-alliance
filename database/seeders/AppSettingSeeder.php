<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class AppSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name',       'value' => 'Himalayan Farmers Alliance',                          'description' => 'Public site name'],
            ['key' => 'site_tagline',    'value' => 'Rooted in the Mountains. Growing for the Future.',     'description' => 'Site tagline'],
            ['key' => 'contact_email',   'value' => 'info@himalayanfarmersalliance.com',                    'description' => 'Public contact email'],
            ['key' => 'contact_phone',   'value' => '+92-000-0000000',                                      'description' => 'Public contact phone'],
            ['key' => 'whatsapp_number', 'value' => '923015579810',                                         'description' => 'WhatsApp number (digits only)'],
        ];

        foreach ($settings as $s) {
            AppSetting::updateOrCreate(
                ['key' => $s['key']],
                ['value' => $s['value'], 'description' => $s['description']]
            );
        }
    }
}
