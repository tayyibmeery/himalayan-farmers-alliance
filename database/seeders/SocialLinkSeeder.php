<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('social_links')->truncate();

        $now = now();
        $rows = [
            [
                'platform'       => 'facebook',
                'label'          => 'Facebook',
                'url'            => 'https://www.facebook.com/himalayanfarmersalliance',
                'icon'           => 'fab fa-facebook-f',
                'color'          => '#1877f2',
                'show_in_widget' => true,
                'order'          => 1,
                'status'         => true,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'platform'       => 'youtube',
                'label'          => 'YouTube',
                'url'            => 'https://www.youtube.com/@himalayanfarmersalliance',
                'icon'           => 'fab fa-youtube',
                'color'          => '#ff0000',
                'show_in_widget' => true,
                'order'          => 2,
                'status'         => true,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'platform'       => 'whatsapp',
                'label'          => 'WhatsApp',
                'url'            => '923015579810',
                'icon'           => 'fab fa-whatsapp',
                'color'          => '#25d366',
                'show_in_widget' => true,
                'order'          => 3,
                'status'         => true,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        DB::table('social_links')->insert($rows);
    }
}
