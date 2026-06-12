<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\SiteSetting::updateOrCreate(
            ['site_name' => 'Prometrics Construction Hub'],
            [
                'primary_color' => '#EAB308',
                'secondary_color' => '#F97316',
                'accent_color' => '#0F172A',
                'font_family' => 'Inter',
                'glass_intensity' => 0.15,
                'hero_title' => 'Prometrics Construction Hub',
                'hero_subtitle' => 'Defining the Skyline with Precision Engineering and Unmatched Quality.',
                'hero_cta_text' => 'Explore Our Services',
                'hero_cta_link' => '#services',
                'login_welcome_title' => 'Portal Login',
                'login_welcome_message' => 'Enter your credentials to manage the foundations of Prometrics Construction Hub.',
                'contact_email' => 'operations@prometricsconstructionhub.com',
                'contact_phone' => '+234 (0) 803 456 7890',
                'contact_address' => "44/46, Commercial Avenue, Sabo-Yaba, Lagos.",
                'currency_symbol' => 'NGN',
                'timezone' => 'Africa/Lagos',
                'meta_title' => 'Prometrics Construction Hub | Engineering Precision in Nigeria',
                'meta_description' => 'Prometrics Construction Hub is a leading Nigerian engineering and construction firm specializing in high-end structural development, infrastructure, and industrial projects.',
                'meta_keywords' => 'construction, engineering, lagos, nigeria, infrastructure, structural integrity, project management, prometrics',
                'show_hero' => true,
                'show_estimator' => true,
                'show_projects' => false,
                'show_services' => true,
                'show_rentals' => true,
                'show_team' => false,
                'show_testimonials' => true,
                'show_contact_form' => true,
                'show_footer' => true,
                'registration_open' => false,
                'navigation_links' => [
                    ['name' => 'Home', 'link' => '/'],
                    ['name' => 'Services', 'link' => '/services'],
                    ['name' => 'Projects', 'link' => '/projects'],
                    ['name' => 'Rentals', 'link' => '/rentals'],
                    ['name' => 'About', 'link' => '/about'],
                    ['name' => 'Contact', 'link' => '/contact'],
                ],
                'social_links' => [
                    ['platform' => 'Instagram', 'url' => 'https://instagram.com/prometrics_ng'],
                    ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/company/prometrics-ng'],
                    ['platform' => 'Twitter', 'url' => 'https://twitter.com/prometrics_ng'],
                ],
            ]
        );
    }
}
