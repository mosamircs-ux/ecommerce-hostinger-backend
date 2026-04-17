<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $paymentMethods = PaymentMethod::all();

        foreach ($orders as $order) {
            if (rand(0, 1)) { // 50% chance an order has a payment
                Payment::factory()->create([
                    'order_id' => $order->id,
                    'amount' => $order->total,
                    'payment_method_id' => $paymentMethods->random()->id,
                    'provider' => $paymentMethods->random()->name,
                    'status' => 'completed',
                ]);
            }
        }
    }
}
