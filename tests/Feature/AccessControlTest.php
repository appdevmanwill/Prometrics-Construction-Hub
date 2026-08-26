<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_cannot_access_admin_portal(): void
    {
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);

        $this->actingAs($operator)->get('/admin')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/projects')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/inquiries')->assertStatus(403);
    }

    public function test_operator_blocked_from_operational_api_endpoints(): void
    {
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);

        $this->actingAs($operator, 'sanctum')->getJson('/api/projects')->assertStatus(403);
        $this->actingAs($operator, 'sanctum')->getJson('/api/inquiries')->assertStatus(403);
    }

    public function test_operations_manager_blocked_from_super_admin_api_endpoints(): void
    {
        $manager = User::factory()->create(['role' => User::ROLE_OPERATIONS_MANAGER]);

        $this->actingAs($manager, 'sanctum')->getJson('/api/users')->assertStatus(403);
        $this->actingAs($manager, 'sanctum')->getJson('/api/site-settings')->assertStatus(403);
    }
}
