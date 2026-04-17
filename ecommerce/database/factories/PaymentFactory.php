<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'payment_method_id' => PaymentMethod::factory(),
            'provider' => $this->faker->randomElement(['stripe', 'paypal', 'bank_transfer']),
            'transaction_id' => $this->faker->uuid(),
            'amount' => $this->faker->randomFloat(4, 10, 1000),
            'currency' => 'USD',
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed']),
            'payment_response' => null,
        ];
    }
}
