<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $settings = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                $settings = \App\Models\SiteSetting::current();
            }
        } catch (\Exception $e) {
            // Ignore database connection exceptions during migrations/bootstrapping
        }

        if (!$settings) {
            $settings = new \App\Models\SiteSetting();
        }

        view()->share('siteSettings', $settings);

        View::composer('components.layouts.app', function ($view) use ($settings) {
            $seoMeta = \App\Models\SeoMeta::resolveForRequest(request());
            $view->with('currentSeoMeta', $seoMeta);
        });
    }
}
