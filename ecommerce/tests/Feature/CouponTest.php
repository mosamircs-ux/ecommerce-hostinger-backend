<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_apply_percentage_coupon()
    {
        $this->actingAs($this->user);
        Coupon::factory()->create([
            'code' => 'DISCOUNT10',
            'type' => 'percentage',
            'value' => 10,
            'is_active' => true
        ]);

        $response = $this->postJson('/api/v1/coupons/apply', [
            'code' => 'DISCOUNT10',
            'cart_total' => 1000
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.discount_amount', 100);
    }

    public function test_cannot_apply_expired_coupon()
    {
        $this->actingAs($this->user);
        Coupon::factory()->create([
            'code' => 'EXPIRED',
            'expires_at' => now()->subDay(),
            'is_active' => true
        ]);

        $response = $this->postJson('/api/v1/coupons/apply', [
            'code' => 'EXPIRED',
            'cart_total' => 100
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', __('messages.coupon_expired'));
    }
}
