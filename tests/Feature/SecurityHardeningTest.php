<?php

namespace Tests\Feature;

use App\Models\SeoMeta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_operations_manager_cannot_access_super_admin_areas(): void
    {
        $manager = User::factory()->create(['role' => User::ROLE_OPERATIONS_MANAGER]);

        $this->actingAs($manager)->get('/admin/content')->assertStatus(200);
        $this->actingAs($manager)->get('/admin/settings')->assertStatus(403);
        $this->actingAs($manager)->get('/admin/users')->assertStatus(403);
        $this->actingAs($manager)->get('/admin/audit-logs')->assertStatus(403);
        $this->actingAs($manager)->get('/admin/seo')->assertStatus(403);
    }

    public function test_public_api_crud_routes_require_authentication(): void
    {
        $this->getJson('/api/projects')->assertStatus(401);
        $this->postJson('/api/projects', ['title' => 'Unauthorized'])->assertStatus(401);
        $this->getJson('/api/users')->assertStatus(401);
    }

    public function test_super_admin_can_access_restricted_admin_areas(): void
    {
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $this->actingAs($superAdmin)->get('/admin/settings')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/admin/users')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/admin/audit-logs')->assertStatus(200);
    }

    public function test_last_super_admin_cannot_be_demoted_or_deleted(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Primary Admin',
            'email' => 'primary@example.com',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $this->actingAs($superAdmin)
            ->put("/admin/users/{$superAdmin->id}", [
                'name' => $superAdmin->name,
                'email' => $superAdmin->email,
                'role' => User::ROLE_OPERATIONS_MANAGER,
            ])
            ->assertSessionHas('error');

        $this->assertSame(User::ROLE_SUPER_ADMIN, $superAdmin->fresh()->role);

        $this->actingAs($superAdmin)
            ->delete("/admin/users/{$superAdmin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $superAdmin->id,
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
    }

    public function test_super_admin_api_cannot_delete_self(): void
    {
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $this->actingAs($superAdmin, 'sanctum')
            ->deleteJson("/api/users/{$superAdmin->id}")
            ->assertStatus(422)
            ->assertJsonPath('message', 'You cannot delete yourself.');

        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString("frame-ancestors 'self'", $response->headers->get('Content-Security-Policy'));
    }

    public function test_public_diagnostic_file_is_not_available(): void
    {
        $this->get('/test.php')->assertStatus(404);
    }

    public function test_page_level_seo_overrides_global_metadata(): void
    {
        SeoMeta::create([
            'page_key' => 'about',
            'label' => 'About',
            'route_name' => 'about',
            'path' => '/about',
            'meta_title' => 'Custom About SEO Title',
            'meta_description' => 'Custom about page description.',
        ]);

        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('<title>Custom About SEO Title</title>', false)
            ->assertSee('content="Custom about page description."', false);
    }
}
