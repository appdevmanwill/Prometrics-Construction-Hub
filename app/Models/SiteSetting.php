<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'show_hero' => 'boolean',
        'show_estimator' => 'boolean',
        'show_projects' => 'boolean',
        'show_services' => 'boolean',
        'show_rentals' => 'boolean',
        'show_team' => 'boolean',
        'show_testimonials' => 'boolean',
        'show_contact_form' => 'boolean',
        'show_footer' => 'boolean',
        'registration_open' => 'boolean',
        'maintenance_mode' => 'boolean',
        'navigation_links' => 'array',
        'social_links' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create();
    }
}
