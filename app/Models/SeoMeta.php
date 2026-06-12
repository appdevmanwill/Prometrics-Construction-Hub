<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SeoMeta extends Model
{
    protected $fillable = [
        'page_key',
        'label',
        'route_name',
        'path',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image_path',
    ];

    public static function pageDefinitions(): array
    {
        return [
            'home' => ['label' => 'Home', 'route_name' => 'home', 'path' => '/'],
            'about' => ['label' => 'About', 'route_name' => 'about', 'path' => '/about'],
            'services' => ['label' => 'Services', 'route_name' => 'services', 'path' => '/services'],
            'projects' => ['label' => 'Projects Index', 'route_name' => 'projects', 'path' => '/projects'],
            'project_detail' => ['label' => 'Project Detail Pages', 'route_name' => 'projects.show', 'path' => '/projects/{project}'],
            'rentals' => ['label' => 'Rentals', 'route_name' => 'rentals', 'path' => '/rentals'],
            'calculators' => ['label' => 'Calculators', 'route_name' => 'calculators', 'path' => '/calculators'],
            'contact' => ['label' => 'Contact', 'route_name' => 'contact', 'path' => '/contact'],
            'quote' => ['label' => 'Quote', 'route_name' => 'quote', 'path' => '/quote'],
        ];
    }

    public static function keyForRoute(?string $routeName): ?string
    {
        foreach (self::pageDefinitions() as $key => $definition) {
            if (($definition['route_name'] ?? null) === $routeName) {
                return $key;
            }
        }

        return null;
    }

    public static function resolveForRequest(Request $request): ?self
    {
        try {
            if (!Schema::hasTable('seo_metas')) {
                return null;
            }
        } catch (\Throwable $e) {
            return null;
        }

        $key = self::keyForRoute($request->route()?->getName());

        return $key ? self::query()->where('page_key', $key)->first() : null;
    }
}
