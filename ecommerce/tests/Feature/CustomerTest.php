<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_user_can_view_profile()
    {
        $this->actingAs($this->user);

        $response = $this->getJson('/api/v1/customer/profile');

        $response->assertStatus(200)
            ->assertJsonPath('data.email', $this->user->email);
    }

    public function test_user_can_add_address()
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/api/v1/customer/addresses', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address_line_1' => '123 Street',
            'city' => 'Dubai',
            'country' => 'AE',
            'type' => 'shipping',
            'is_default' => true
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.city', 'Dubai')
            ->assertJsonPath('data.is_default', true);

        $this->assertDatabaseHas('addresses', [
            'user_id' => $this->user->id,
            'city' => 'Dubai'
        ]);
    }

    public function test_adding_new_default_address_unsets_old_default()
    {
        $this->actingAs($this->user);

        $oldAddress = Address::create([
            'user_id' => $this->user->id,
            'first_name' => 'Old',
            'last_name' => 'Name',
            'address_line_1' => 'Old Street',
            'city' => 'Old City',
            'country' => 'AE',
            'is_default' => true
        ]);

        $this->postJson('/api/v1/customer/addresses', [
            'first_name' => 'New',
            'last_name' => 'Name',
            'address_line_1' => 'New Street',
            'city' => 'New City',
            'country' => 'AE',
            'is_default' => true
        ]);

        $this->assertFalse($oldAddress->fresh()->is_default);
    }

    public function test_user_can_update_address()
    {
        $this->actingAs($this->user);
        $address = Address::factory()->create(['user_id' => $this->user->id]);

        $response = $this->putJson("/api/v1/customer/addresses/{$address->id}", [
            'first_name' => 'Updated',
            'last_name' => 'Name',
            'address_line_1' => 'Updated Street',
            'city' => 'Updated City',
            'country' => 'AE'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.first_name', 'Updated');
    }

    public function test_user_can_delete_address()
    {
        $this->actingAs($this->user);
        $address = Address::factory()->create(['user_id' => $this->user->id]);

        $response = $this->deleteJson("/api/v1/customer/addresses/{$address->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('addresses', ['id' => $address->id]);
    }
}
