<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_can_list_users()
    {
        User::factory()->count(5)->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/users');

        $response->assertStatus(200)
            ->assertJsonCount(6, 'data'); // 1 admin + 5 new users
    }

    public function test_can_create_user_with_roles()
    {
        $role1 = Role::factory()->create();
        $role2 = Role::factory()->create();

        $data = [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_ids' => [$role1->id, $role2->id]
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/users', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'New User')
            ->assertJsonCount(2, 'data.roles');

        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
        $this->assertDatabaseHas('model_has_roles', [
            'role_id' => $role1->id,
            'model_id' => $response->json('data.id')
        ]);
    }

    public function test_can_update_user_roles()
    {
        $user = User::factory()->create();
        $role = Role::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->patchJson("/api/v1/users/{$user->id}", [
                'role_ids' => [$role->id]
            ]);

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data.roles');
            
        $this->assertDatabaseHas('model_has_roles', [
            'role_id' => $role->id,
            'model_id' => $user->id
        ]);
    }

    public function test_can_assign_roles_separately()
    {
        $user = User::factory()->create();
        $role = Role::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/users/{$user->id}/roles", [
                'role_ids' => [$role->id]
            ]);

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data.roles');
    }

    public function test_can_delete_user()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/users/{$user->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
