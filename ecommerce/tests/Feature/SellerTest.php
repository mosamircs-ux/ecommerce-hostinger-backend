<?php

namespace Tests\Feature;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_register_as_seller()
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/api/v1/sellers', [
            'user_id' => $this->user->id,
            'name' => 'My Awesome Store',
            'description' => 'We sell everything.'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('sellers', [
            'name' => 'My Awesome Store',
            'user_id' => $this->user->id
        ]);
    }

    public function test_can_view_seller_profile()
    {
        $seller = Seller::factory()->create();

        $response = $this->getJson('/api/v1/sellers/' . $seller->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', $seller->name);
    }
}
