<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Admin ----------
        User::updateOrCreate(
            ['email' => 'info@himalayanfarmersalliance.com'],
            [
                'name'              => 'Raza Ul Haq Madani',
                'password'          => 'password',
                'avatar'            => null,
                'phone'             => '+92-000-0000000',
                'address'           => 'Gilgit-Baltistan, Pakistan',
                'bio'               => 'President of Himalayan Farmers Alliance. Executive leader across commercial business development, large-scale program management, agricultural value chains, and institutional capacity building.',
                'country'           => 'Pakistan',
                'postal_code'       => '15100',
                'tax_id'            => null,
                'source'            => 'Website',
                'role'              => 'admin',
                'status'            => 'approved',
                'email_verified_at' => now(),
            ]
        );

        // ---------- Sample users (4) — sample farmers/operators ----------
        $users = [
            [
                'name'        => 'Ahmed Khan',
                'email'       => 'ahmed.khan@example.com',
                'phone'       => '+92-300-1111111',
                'address'     => 'Gilgit, Gilgit-Baltistan',
                'bio'         => 'Orchard farmer and cooperative member.',
                'country'     => 'Pakistan',
                'postal_code' => '15100',
            ],
            [
                'name'        => 'Fatima Noor',
                'email'       => 'fatima.noor@example.com',
                'phone'       => '+92-300-2222222',
                'address'     => 'Skardu, Gilgit-Baltistan',
                'bio'         => 'Livestock and dairy producer.',
                'country'     => 'Pakistan',
                'postal_code' => '16100',
            ],
            [
                'name'        => 'Imran Hussain',
                'email'       => 'imran.hussain@example.com',
                'phone'       => '+92-300-3333333',
                'address'     => 'Hunza, Gilgit-Baltistan',
                'bio'         => 'Freshwater aquaculture operator.',
                'country'     => 'Pakistan',
                'postal_code' => '15500',
            ],
            [
                'name'        => 'Sana Malik',
                'email'       => 'sana.malik@example.com',
                'phone'       => '+92-300-4444444',
                'address'     => 'Chitral, Khyber Pakhtunkhwa',
                'bio'         => 'Agribusiness consultant and buyer.',
                'country'     => 'Pakistan',
                'postal_code' => '17200',
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                array_merge($u, [
                    'password'          => 'password',
                    'avatar'            => null,
                    'tax_id'            => null,
                    'source'            => 'Website',
                    'role'              => 'user',
                    'status'            => 'approved',
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
