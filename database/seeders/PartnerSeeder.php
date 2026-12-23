<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('partners')->truncate();

        $now = now();

        $items = [
            [
                'name'        => 'Local Cooperative Partner',
                'website'     => null,
                'description' => 'Farmer cooperative serving the Gilgit region.',
                'order'       => 1,
                'status'      => true,
            ],
            [
                'name'        => 'Mountain Agri Support',
                'website'     => 'https://example.com',
                'description' => 'Technical advisory and input supply.',
                'order'       => 2,
                'status'      => true,
            ],
            [
                'name'        => 'Regional Development Network',
                'website'     => null,
                'description' => 'Rural enterprise and capacity-building partner.',
                'order'       => 3,
                'status'      => true,
            ],
        ];

        // Placeholder logo path — admin should upload real logos via /admin/partners
        $placeholder = 'partners/placeholder.png';

        foreach ($items as $item) {
            DB::table('partners')->insert(array_merge($item, [
                'logo'       => $placeholder,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
