<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'order_number' => 'ORD-' . strtoupper($this->faker->bothify('??#?#?##??')),
            'total' => $this->faker->randomFloat(4, 10, 1000),
            'currency' => 'USD',
            'exchange_rate' => 1.0,
            'status' => 'pending',
            'payment_status' => 'pending',
            'shipping_status' => 'pending',
        ];
    }
}
