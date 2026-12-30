<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleQuoteRequestSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('quote_requests')->truncate();
        DB::table('quote_requests')->insert([
            [
                'name'       => 'Ahmed Khan',
                'email'      => 'ahmed.khan@example.com',
                'mobile'     => '+92-300-1111111',
                'service'    => 'Climate-Resilient Agriculture & Horticulture',
                'note'       => 'Interested in tunnel farming for apricots. Please share pricing and timelines.',
                'status'     => 'pending',
                'created_at' => $now->copy()->subDays(1),
                'updated_at' => $now->copy()->subDays(1),
            ],
            [
                'name'       => 'Fatima Noor',
                'email'      => 'fatima.noor@example.com',
                'mobile'     => '+92-300-2222222',
                'service'    => 'Livestock, Dairy & Poultry Development',
                'note'       => 'Looking to expand dairy herd. Need breed improvement advice.',
                'status'     => 'contacted',
                'created_at' => $now->copy()->subDays(3),
                'updated_at' => $now->copy()->subDays(2),
            ],
            [
                'name'       => 'Imran Hussain',
                'email'      => 'imran.hussain@example.com',
                'mobile'     => '+92-300-3333333',
                'service'    => 'Aquaculture & Seafood Processing',
                'note'       => 'Setting up a small freshwater fish farm. Need help with processing and packaging.',
                'status'     => 'completed',
                'created_at' => $now->copy()->subDays(10),
                'updated_at' => $now->copy()->subDays(5),
            ],
            [
                'name'       => 'Sana Malik',
                'email'      => 'sana.malik@example.com',
                'mobile'     => '+92-300-4444444',
                'service'    => 'Agricultural Value Chains & Market Linkages',
                'note'       => 'Consultant looking for partnership on export market linkages.',
                'status'     => 'pending',
                'created_at' => $now->copy()->subHours(4),
                'updated_at' => $now->copy()->subHours(4),
            ],
            [
                'name'       => 'Bilal Ahmed',
                'email'      => 'bilal.ahmed@example.com',
                'mobile'     => '+92-300-5555555',
                'service'    => 'Technical, Forestry & Agricultural Consultancy',
                'note'       => 'NGO interested in feasibility study for rural enterprise development.',
                'status'     => 'contacted',
                'created_at' => $now->copy()->subDays(7),
                'updated_at' => $now->copy()->subDays(6),
            ],
        ]);
    }
}
