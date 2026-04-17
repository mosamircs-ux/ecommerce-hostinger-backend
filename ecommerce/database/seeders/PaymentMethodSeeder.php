<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'provider' => 'cod',
                'name' => 'Cash on Delivery',
                'is_active' => true,
            ],
            [
                'provider' => 'stripe',
                'name' => 'Credit Card (Stripe)',
                'is_active' => true,
                'settings' => ['api_key' => 'sk_test_...'],
            ],
            [
                'provider' => 'paypal',
                'name' => 'PayPal',
                'is_active' => true,
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::create($method);
        }
    }
}
