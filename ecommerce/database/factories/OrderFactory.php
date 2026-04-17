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
            'total' => 0, // Will be updated by seeder
            'currency' => 'USD',
            'exchange_rate' => 1.0,
            'payment_status' => $this->faker->randomElement(['pending', 'paid', 'failed']),
            'shipping_status' => $this->faker->randomElement(['pending', 'processing', 'shipped', 'delivered']),
        ];
    }
}
