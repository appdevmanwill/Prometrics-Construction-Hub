<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            
            // Toggles (ON/OFF Switches)
            $table->boolean('show_hero')->default(true);
            $table->boolean('show_estimator')->default(true);
            $table->boolean('show_projects')->default(true);
            $table->boolean('show_services')->default(true);
            $table->boolean('show_rentals')->default(true);
            $table->boolean('show_team')->default(true);
            $table->boolean('show_testimonials')->default(true);
            $table->boolean('show_contact_form')->default(true);
            $table->boolean('show_footer')->default(true);
            $table->boolean('registration_open')->default(false); // New: Registration Toggle

            // Theme Configuration
            $table->string('primary_color')->default('#EAB308'); // PCH Gold
            $table->string('secondary_color')->default('#F97316'); // Industrial Orange
            $table->string('accent_color')->default('#0F172A'); // Matte Charcoal
            $table->string('font_family')->default('Inter');
            $table->decimal('glass_intensity', 3, 2)->default(0.1); // Glassmorphism strength
            $table->boolean('dark_mode_default')->default(true);

            // Branding & General
            $table->string('site_name')->default('Prometrics Construction Hub');
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->json('navigation_links')->nullable();
            $table->json('social_links')->nullable();

            // Hero Section Content
            $table->string('hero_title')->default('Prometrics Construction Hub');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_cta_text')->default('Explore Services');
            $table->string('hero_cta_link')->default('#services');
            $table->string('hero_image_path')->nullable();

            // Login Page Content
            $table->string('login_welcome_title')->default('Welcome Back');
            $table->text('login_welcome_message')->nullable();
            $table->string('login_image_path')->nullable();

            // Contact Information
            $table->string('contact_email')->default('operations@prometricsconstructionhub.com');
            $table->string('contact_phone')->default('+234 800 000 0000');
            $table->text('contact_address')->default('44/46, Commercial Avenue, Sabo-Yaba, Lagos.');
            $table->string('google_maps_link')->nullable();

            // SEO Assistant
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_image_path')->nullable();
            $table->string('analytics_id')->nullable(); // Google Analytics

            // Operational Parameters
            $table->string('currency_symbol')->default('NGN');
            $table->string('timezone')->default('Africa/Lagos');

            // Additional Sections
            $table->string('about_title')->default('Excellence in Construction');
            $table->text('about_description')->nullable();
            $table->string('about_image_path')->nullable();
            $table->text('footer_copyright')->default('(c) 2026 Prometrics Construction Hub. All rights reserved.');
            $table->string('maintenance_message')->default('We are currently performing scheduled maintenance.');
            $table->boolean('maintenance_mode')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
