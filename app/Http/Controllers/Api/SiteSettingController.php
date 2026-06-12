<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    /**
     * Display the site settings.
     */
    public function index()
    {
        return response()->json(SiteSetting::current());
    }

    /**
     * Update the site settings.
     */
    public function update(Request $request)
    {
        foreach (['navigation_links', 'social_links'] as $jsonField) {
            if ($request->has($jsonField) && is_string($request->input($jsonField))) {
                $decoded = json_decode($request->input($jsonField), true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    return response()->json([
                        'message' => "The {$jsonField} field must be valid JSON.",
                        'errors' => [$jsonField => ['Invalid JSON payload.']],
                    ], 422);
                }

                $request->merge([$jsonField => $decoded]);
            }
        }

        $settings = SiteSetting::current();
        $data = $request->validate([
            'show_hero' => 'sometimes|boolean',
            'show_estimator' => 'sometimes|boolean',
            'show_projects' => 'sometimes|boolean',
            'show_services' => 'sometimes|boolean',
            'show_rentals' => 'sometimes|boolean',
            'show_team' => 'sometimes|boolean',
            'show_testimonials' => 'sometimes|boolean',
            'show_contact_form' => 'sometimes|boolean',
            'show_footer' => 'sometimes|boolean',
            'registration_open' => 'sometimes|boolean',
            'maintenance_mode' => 'sometimes|boolean',
            'site_name' => 'sometimes|nullable|string|max:255',
            'primary_color' => 'sometimes|nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'sometimes|nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'accent_color' => 'sometimes|nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'font_family' => 'sometimes|nullable|string|in:Inter,Outfit,Roboto,Space Grotesk',
            'navigation_links' => 'sometimes|nullable|array',
            'social_links' => 'sometimes|nullable|array',
            'hero_title' => 'sometimes|nullable|string|max:255',
            'hero_subtitle' => 'sometimes|nullable|string|max:1000',
            'hero_cta_text' => 'sometimes|nullable|string|max:255',
            'hero_cta_link' => 'sometimes|nullable|string|max:255',
            'login_welcome_title' => 'sometimes|nullable|string|max:255',
            'login_welcome_message' => 'sometimes|nullable|string|max:1000',
            'contact_email' => 'sometimes|nullable|email|max:255',
            'contact_phone' => 'sometimes|nullable|string|max:50',
            'contact_address' => 'sometimes|nullable|string|max:1000',
            'google_maps_link' => 'sometimes|nullable|url|max:2048',
            'meta_title' => 'sometimes|nullable|string|max:255',
            'meta_description' => 'sometimes|nullable|string|max:500',
            'meta_keywords' => 'sometimes|nullable|string|max:255',
            'analytics_id' => 'sometimes|nullable|string|max:50',
            'currency_symbol' => 'sometimes|nullable|string|max:10',
            'timezone' => 'sometimes|nullable|string|in:Africa/Lagos,UTC',
            'about_title' => 'sometimes|nullable|string|max:255',
            'about_description' => 'sometimes|nullable|string|max:1000',
            'footer_copyright' => 'sometimes|nullable|string|max:500',
            'maintenance_message' => 'sometimes|nullable|string|max:1000',
        ]);

        $settings->update($data);

        return response()->json([
            'message' => 'Settings updated successfully',
            'data' => $settings
        ]);
    }
}
