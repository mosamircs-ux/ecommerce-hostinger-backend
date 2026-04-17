<?php

namespace Database\Factories;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentMethodFactory extends Factory
{
    protected $model = PaymentMethod::class;

    public function definition(): array
    {
        return [
            'provider' => $this->faker->randomElement(['stripe', 'paypal', 'cod']),
            'name' => $this->faker->word,
            'is_active' => true,
            'settings' => [],
        ];
    }
}
