<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Str;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->product = Product::factory()->create(['price' => 100]);
    }

    public function test_can_add_item_to_cart()
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/api/v1/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.total_items', 2)
            ->assertJsonPath('data.total_amount', 200);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 2
        ]);
    }

    public function test_cannot_add_duplicate_items_increments_quantity()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 1
        ]);

        $response = $this->postJson('/api/v1/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.total_items', 3);
    }

    public function test_guest_can_use_cart_with_session_id()
    {
        $sessionId = (string) Str::uuid();

        $response = $this->withHeaders(['X-Session-Id' => $sessionId])
            ->postJson('/api/v1/cart/add', [
                'product_id' => $this->product->id,
                'quantity' => 1
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('carts', ['session_id' => $sessionId]);
    }

    public function test_can_update_cart_item_quantity()
    {
        $this->actingAs($this->user);
        $cart = Cart::create(['user_id' => $this->user->id]);
        $item = $cart->items()->create(['product_id' => $this->product->id, 'quantity' => 1]);

        $response = $this->putJson("/api/v1/cart/items/{$item->id}", [
            'quantity' => 5
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.total_items', 5);
        
        $this->assertEquals(5, $item->fresh()->quantity);
    }

    public function test_can_remove_item_from_cart()
    {
        $this->actingAs($this->user);
        $cart = Cart::create(['user_id' => $this->user->id]);
        $item = $cart->items()->create(['product_id' => $this->product->id, 'quantity' => 1]);

        $response = $this->deleteJson("/api/v1/cart/items/{$item->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.total_items', 0);
        
        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_can_clear_cart()
    {
        $this->actingAs($this->user);
        $cart = Cart::create(['user_id' => $this->user->id]);
        $cart->items()->create(['product_id' => $this->product->id, 'quantity' => 1]);

        $response = $this->deleteJson("/api/v1/cart/clear");

        $response->assertStatus(200)
            ->assertJsonPath('data.total_items', 0);
    }
}
