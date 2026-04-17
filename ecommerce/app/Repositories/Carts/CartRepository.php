<?php

namespace App\Repositories\Carts;

use App\Models\Cart;
use App\Models\CartItem;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

class CartRepository extends BaseRepository
{
    public function __construct(Cart $model)
    {
        parent::__construct($model);
    }

    public function getCartByUserId(int $userId)
    {
        return $this->model->where('user_id', $userId)->with('items.product', 'items.variant')->first();
    }

    public function getCartBySessionId(string $sessionId)
    {
        return $this->model->where('session_id', $sessionId)->with('items.product', 'items.variant')->first();
    }

    public function findOrCreateCart(?int $userId = null, ?string $sessionId = null)
    {
        if ($userId) {
            return $this->model->firstOrCreate(['user_id' => $userId]);
        }
        return $this->model->firstOrCreate(['session_id' => $sessionId]);
    }

    public function addItem(int $cartId, array $data)
    {
        return CartItem::updateOrCreate(
            [
                'cart_id' => $cartId,
                'product_id' => $data['product_id'],
                'variant_id' => $data['variant_id'] ?? null
            ],
            [
                'quantity' => DB::raw("quantity + " . ($data['quantity'] ?? 1))
            ]
        );
    }
}
