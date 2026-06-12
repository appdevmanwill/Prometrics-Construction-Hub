<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $settings = Schema::hasTable('site_settings') ? SiteSetting::first() : null;
        } catch (\Throwable $e) {
            return $next($request);
        }

        if ($settings && $settings->maintenance_mode) {
            // Allow access to admin routes even in maintenance mode
            if ($request->is('admin*') || $request->is('login') || $request->is('logout')) {
                return $next($request);
            }

            return response()->view('errors.maintenance', [
                'message' => $settings->maintenance_message,
                'siteSettings' => $settings
            ], 503);
        }

        return $next($request);
    }
}
