<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->product = Product::factory()->create();
    }

    public function test_user_can_add_product_to_wishlist()
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/api/v1/wishlist/add', [
            'product_id' => $this->product->id
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('wishlists', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id
        ]);
    }

    public function test_user_cannot_add_duplicate_product_to_wishlist()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/wishlist/add', [
            'product_id' => $this->product->id
        ]);

        $this->postJson('/api/v1/wishlist/add', [
            'product_id' => $this->product->id
        ]);

        $this->assertEquals(1, $this->user->wishlistProducts()->count());
    }

    public function test_user_can_view_wishlist()
    {
        $this->actingAs($this->user);
        $this->user->wishlistProducts()->attach($this->product->id);

        $response = $this->getJson('/api/v1/wishlist');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_user_can_remove_product_from_wishlist()
    {
        $this->actingAs($this->user);
        $this->user->wishlistProducts()->attach($this->product->id);

        $response = $this->deleteJson("/api/v1/wishlist/{$this->product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id
        ]);
    }
}
