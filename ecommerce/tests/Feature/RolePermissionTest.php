<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_can_list_roles()
    {
        Role::factory()->count(3)->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/roles');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_role_with_permissions()
    {
        $p1 = Permission::factory()->create();
        $p2 = Permission::factory()->create();

        $data = [
            'name' => 'Editor',
            'permission_ids' => [$p1->id, $p2->id]
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/roles', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Editor')
            ->assertJsonCount(2, 'data.permissions');

        $this->assertDatabaseHas('roles', ['name' => 'Editor']);
    }

    public function test_can_update_role_permissions()
    {
        $role = Role::factory()->create();
        $p = Permission::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->patchJson("/api/v1/roles/{$role->id}", [
                'permission_ids' => [$p->id]
            ]);

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data.permissions');
    }

    public function test_can_delete_role()
    {
        $role = Role::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/roles/{$role->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_can_list_permissions()
    {
        Permission::factory()->count(5)->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/permissions');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_can_create_permission()
    {
        $data = ['name' => 'edit-products'];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/permissions', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'edit-products');
    }
}
