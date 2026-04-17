<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Order $order;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->order = Order::factory()->create(['user_id' => $this->user->id, 'total' => 100]);
    }

    public function test_can_list_payments()
    {
        $this->actingAs($this->user);
        Payment::factory()->create(['order_id' => $this->order->id]);

        $response = $this->getJson('/api/v1/payments');

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'amount', 'status']]]);
    }

    public function test_can_process_payment()
    {
        $this->actingAs($this->user);
        $paymentMethod = PaymentMethod::factory()->create(['provider' => 'stripe']);

        $data = [
            'order_id' => $this->order->id,
            'payment_method_id' => $paymentMethod->id,
            'provider' => 'stripe',
            'transaction_id' => 'ch_123456',
            'amount' => 100,
            'currency' => 'USD',
            'status' => 'completed'
        ];

        $response = $this->postJson('/api/v1/payments', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('payments', ['transaction_id' => 'ch_123456', 'status' => 'completed']);
        
        // Check if order status updated
        $this->assertEquals('paid', $this->order->fresh()->payment_status);
    }

    public function test_can_update_payment_status()
    {
        $this->actingAs($this->user);
        $payment = Payment::factory()->create(['order_id' => $this->order->id, 'status' => 'pending']);

        $response = $this->putJson('/api/v1/payments/' . $payment->id, [
            'status' => 'completed',
            'payment_response' => ['gateway_msg' => 'Success']
        ]);

        $response->assertStatus(200);
        $this->assertEquals('completed', $payment->fresh()->status);
        $this->assertEquals('paid', $this->order->fresh()->payment_status);
    }
}
