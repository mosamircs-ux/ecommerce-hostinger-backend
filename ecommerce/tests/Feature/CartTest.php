<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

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

        $response->assertStatus(201);
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 2
        ]);
    }

    public function test_can_view_cart()
    {
        $this->actingAs($this->user);
        $cart = Cart::factory()->create(['user_id' => $this->user->id]);
        CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $this->product->id,
            'quantity' => 1
        ]);

        $response = $this->getJson('/api/v1/cart');

        $response->assertStatus(200)
            ->assertJsonPath('data.total', 100)
            ->assertJsonCount(1, 'data.items');
    }

    public function test_can_update_cart_item_quantity()
    {
        $this->actingAs($this->user);
        $cart = Cart::factory()->create(['user_id' => $this->user->id]);
        $item = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $this->product->id,
            'quantity' => 1
        ]);

        $response = $this->putJson('/api/v1/cart/' . $item->id, [
            'quantity' => 5
        ]);

        $response->assertStatus(200);
        $this->assertEquals(5, $item->fresh()->quantity);
    }

    public function test_can_remove_item_from_cart()
    {
        $this->actingAs($this->user);
        $cart = Cart::factory()->create(['user_id' => $this->user->id]);
        $item = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $this->product->id
        ]);

        $response = $this->deleteJson('/api/v1/cart/' . $item->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }
}
