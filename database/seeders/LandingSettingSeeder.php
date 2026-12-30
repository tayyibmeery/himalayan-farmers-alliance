<?php

namespace Database\Seeders;

use App\Models\LandingSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandingSettingSeeder extends Seeder
{
    /**
     * Maps each section_key to the real DOM id rendered by its Vue component.
     * This is the single source of truth so the navbar href always matches
     * an element that exists on the page.
     */
    private array $routePaths = [
        'hero'         => '#home-section',
        'about'        => '#about-section',
        'services'     => '#services-section',
        'whyus'        => '#why-us-section',
        'projects'     => '#projects',
        'gallery'      => '#gallery',
        'partners'     => '#partners-section',
        'testimonials' => '#testimonials-section',
        'team'         => '#team-section',
        'pricing'      => '#pricing-section',
        'faq'          => '#faq-section',
        'blog'         => '#blog',
        'contact'      => '#contact-section',
    ];

    public function run(): void
    {
        $sections = LandingSetting::getSections();
        $order = 1;

        // Remove legacy logistics sections that no longer apply
        DB::table('landing_settings')
            ->whereIn('section_key', ['stats', 'prohibited_items'])
            ->delete();

        foreach ($sections as $key => $s) {
            // Force nav/footer flags for agribusiness menu
            $navbar = in_array($key, [
                'hero',
                'about',
                'services',
                'whyus',
                'projects',
                'gallery',
                'partners',
                'team',
                'blog',
                'faq',
                'contact',
            ], true);

            $footer = in_array($key, [
                'about',
                'services',
                'projects',
                'gallery',
                'partners',
                'team',
                'blog',
                'faq',
                'contact',
            ], true);

            LandingSetting::updateOrCreate(
                ['section_key' => $key],
                [
                    'section_name'     => $s['name'],
                    'component_name'   => $s['component'],
                    'icon'             => $s['icon'],
                    'enabled'          => true,
                    'order'            => $order,
                    'section_title'    => $s['default_title'],
                    'section_subtitle' => $s['default_subtitle'],
                    'route_path'       => $this->routePaths[$key] ?? $s['route_path'],
                    'nav_label'        => $s['nav_label'],
                    'show_in_navbar'   => $navbar,
                    'show_in_footer'   => $footer,
                    'display_options'  => [],
                ]
            );
            $order++;
        }
    }
}
