<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Address;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        $orderCount = 1;
        foreach ($users as $user) {
            // Create a shipping address for the user
            $address = Address::factory()->create(['user_id' => $user->id]);

            // Create 1-3 orders per user
            $orderCountPerUser = rand(1, 3);
            for ($i = 0; $i < $orderCountPerUser; $i++) {
                $order = Order::factory()->create([
                    'user_id' => $user->id,
                    'shipping_address_id' => $address->id,
                    'billing_address_id' => $address->id,
                    'order_number' => 'ORD-' . str_pad($orderCount++, 8, '0', STR_PAD_LEFT),
                ]);

                // Add 1-5 items to each order
                $selectedProducts = $products->random(rand(1, 5));
                $total = 0;

                foreach ($selectedProducts as $product) {
                    $qty = rand(1, 3);
                    $subtotal = $product->price * $qty;
                    $total += $subtotal;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'sku' => $product->sku,
                        'product_name' => 'Product ' . $product->id,
                        'unit_price' => $product->price,
                        'quantity' => $qty,
                        'total' => $subtotal,
                    ]);
                }

                $order->update(['total' => $total]);
            }
        }
    }
}
