<?php

namespace App\Services\Orders;

use App\Models\Order;
use App\Models\Product;
use App\Repositories\Orders\OrderRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService extends BaseService
{
    protected OrderRepository $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        $this->repository = $orderRepository;
        $this->orderRepository = $orderRepository;
    }

    public function createOrder(int $userId, array $data): Order
    {
        return DB::transaction(function () use ($userId, $data) {
            $total = 0;
            $orderItems = [];

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                // In a real app, check variant price if exists
                $price = $product->sale_price ?? $product->price;
                $itemTotal = $price * $item['quantity'];
                $total += $itemTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'variant_id' => $item['variant_id'] ?? null,
                    'product_name' => $product->translations()->where('locale', 'en')->first()->name ?? $product->slug,
                    'sku' => $product->sku,
                    'unit_price' => $price,
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal,
                ];
            }

            // Apply coupon logic here if needed

            $order = $this->orderRepository->create([
                'user_id' => $userId,
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
                'shipping_address_id' => $data['shipping_address_id'],
                'billing_address_id' => $data['billing_address_id'] ?? $data['shipping_address_id'],
                'payment_method_id' => $data['payment_method_id'],
            ]);

            $order->items()->createMany($orderItems);

            return $order->load(['items', 'user']);
        });
    }

    public function updateStatus(Order $order, array $data): Order
    {
        $order->update([
            'status' => $data['status'] ?? $order->status,
            'payment_status' => $data['payment_status'] ?? $order->payment_status,
            'shipping_status' => $data['shipping_status'] ?? $order->shipping_status,
        ]);

        if (isset($data['description'])) {
            $order->statusHistory()->create([
                'status' => $order->status,
                'description' => $data['description'],
            ]);
        }

        return $order;
    }
}
