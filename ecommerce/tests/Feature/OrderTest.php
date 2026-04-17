<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Product $product;
    protected Address $address;
    protected PaymentMethod $paymentMethod;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->product = Product::factory()->create([
            'price' => 100,
            'sale_price' => null
        ]);
        // Create translation for product
        $this->product->translations()->create([
            'locale' => 'en',
            'name' => 'Test Product',
            'description' => 'Test Desc'
        ]);
        
        $this->address = Address::factory()->create(['user_id' => $this->user->id]);
        $this->paymentMethod = PaymentMethod::factory()->create();
    }

    public function test_user_can_place_order()
    {
        $data = [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 2
                ]
            ],
            'shipping_address_id' => $this->address->id,
            'payment_method_id' => $this->paymentMethod->id,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/v1/orders', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.total', 200);

        $this->assertDatabaseHas('orders', ['user_id' => $this->user->id, 'total' => 200]);
        $this->assertDatabaseHas('order_items', ['product_id' => $this->product->id, 'quantity' => 2]);
    }

    public function test_user_can_see_their_orders()
    {
        Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/orders/my-orders');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_can_update_order_status()
    {
        $order = Order::factory()->create();

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson("/api/v1/orders/{$order->id}/status", [
                'status' => 'processing',
                'description' => 'Started processing'
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'processing');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'processing']);
    }
}
