<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapRobotsTest extends TestCase
{
    use RefreshDatabase;

    private function enableAllPublicSections(): void
    {
        SiteSetting::current()->update([
            'show_projects' => true,
            'show_services' => true,
            'show_rentals' => true,
            'show_estimator' => true,
        ]);
    }

    public function test_sitemap_lists_public_pages_and_project_details(): void
    {
        $this->enableAllPublicSections();

        $project = Project::create([
            'title' => 'Lagos Tower',
            'slug' => 'lagos-tower',
            'description' => 'A commercial high-rise.',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $base = rtrim(config('app.url'), '/');
        $xml = $response->getContent();
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xml);

        foreach (['/', '/about', '/services', '/projects', '/rentals', '/calculators', '/contact', '/quote'] as $path) {
            $this->assertStringContainsString("<loc>{$base}{$path}</loc>", $xml);
        }

        $this->assertStringContainsString("<loc>{$base}/projects/{$project->id}</loc>", $xml);
    }

    public function test_hidden_sections_are_excluded_from_sitemap(): void
    {
        SiteSetting::current()->update([
            'show_projects' => false,
            'show_rentals' => false,
        ]);

        $project = Project::create([
            'title' => 'Hidden Project',
            'slug' => 'hidden-project',
        ]);

        $base = rtrim(config('app.url'), '/');
        $xml = $this->get('/sitemap.xml')->getContent();

        $this->assertStringNotContainsString("<loc>{$base}/projects</loc>", $xml);
        $this->assertStringNotContainsString("<loc>{$base}/rentals</loc>", $xml);
        $this->assertStringNotContainsString("/projects/{$project->id}</loc>", $xml);
        $this->assertStringContainsString("<loc>{$base}/contact</loc>", $xml);
    }

    public function test_robots_txt_disallows_admin_and_links_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Disallow: /admin/', $content);
        $this->assertStringContainsString('Sitemap: ' . route('sitemap'), $content);
    }
}
