<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerSeeder extends Seeder
{
    /**
     * HFA corporate profile §12 lists PARTNERSHIP CATEGORIES rather than
     * named partner organizations. These are seeded as category placeholders;
     * admins should replace them with real partner records (with logos) via
     * /admin/partners once verified.
     */
    public function run(): void
    {
        DB::table('partners')->truncate();

        $now = now();

        $items = [
            [
                'name'        => 'Government Departments & Public-Sector Institutions',
                'website'     => null,
                'description' => 'Collaboration with government departments and public-sector institutions for agricultural development.',
                'order'       => 1,
                'status'      => true,
            ],
            [
                'name'        => 'National & International Development Organizations',
                'website'     => null,
                'description' => 'Partnerships with national and international development organizations.',
                'order'       => 2,
                'status'      => true,
            ],
            [
                'name'        => 'NGOs & Community-Based Organizations',
                'website'     => null,
                'description' => 'Working with NGOs and community-based organizations on rural development.',
                'order'       => 3,
                'status'      => true,
            ],
            [
                'name'        => 'Universities & Agricultural Research Institutions',
                'website'     => null,
                'description' => 'Research collaboration and agricultural innovation partnerships.',
                'order'       => 4,
                'status'      => true,
            ],
            [
                'name'        => 'Farmer Cooperatives & Producer Associations',
                'website'     => null,
                'description' => 'Cooperative development, farmer mobilization, and producer association strengthening.',
                'order'       => 5,
                'status'      => true,
            ],
            [
                'name'        => 'Agricultural Input Suppliers & Technology Providers',
                'website'     => null,
                'description' => 'Access to quality inputs, improved planting materials, and agricultural technology.',
                'order'       => 6,
                'status'      => true,
            ],
            [
                'name'        => 'Financial Institutions & Agricultural Investors',
                'website'     => null,
                'description' => 'Investment, financing, and agribusiness partnership opportunities.',
                'order'       => 7,
                'status'      => true,
            ],
            [
                'name'        => 'Food Processors, Distributors, Exporters & Commercial Buyers',
                'website'     => null,
                'description' => 'Market linkages, processing partnerships, and domestic/international trade.',
                'order'       => 8,
                'status'      => true,
            ],
            [
                'name'        => 'International Agricultural & Development Networks',
                'website'     => null,
                'description' => 'International collaboration and development network participation.',
                'order'       => 9,
                'status'      => true,
            ],
        ];

        foreach ($items as $item) {
            DB::table('partners')->insert(array_merge($item, [
                'logo'       => null, // Admin uploads real logos via /admin/partners
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
