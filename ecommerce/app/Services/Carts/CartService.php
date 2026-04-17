<?php

namespace App\Services\Carts;

use App\Models\Cart;
use App\Models\CartItem;
use App\Repositories\Carts\CartRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;

class CartService extends BaseService
{
    protected CartRepository $cartRepository;

    public function __construct(CartRepository $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    public function getCart(?int $userId = null, ?string $sessionId = null)
    {
        if ($userId) {
            return $this->cartRepository->getCartByUserId($userId);
        }
        return $this->cartRepository->getCartBySessionId($sessionId);
    }

    public function addItem(array $data, ?int $userId = null, ?string $sessionId = null)
    {
        $cart = $this->cartRepository->findOrCreateCart($userId, $sessionId);

        return DB::transaction(function () use ($cart, $data) {
            $item = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $data['product_id'])
                ->where('variant_id', $data['variant_id'] ?? null)
                ->first();

            if ($item) {
                $item->increment('quantity', $data['quantity'] ?? 1);
            } else {
                $item = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $data['product_id'],
                    'variant_id' => $data['variant_id'] ?? null,
                    'quantity' => $data['quantity'] ?? 1,
                ]);
            }

            return $item;
        });
    }

    public function updateItem(int $cartItemId, int $quantity)
    {
        $item = CartItem::findOrFail($cartItemId);
        if ($quantity <= 0) {
            return $item->delete();
        }
        return $item->update(['quantity' => $quantity]);
    }

    public function removeItem(int $cartItemId)
    {
        return CartItem::destroy($cartItemId);
    }

    public function clearCart(int $cartId)
    {
        return CartItem::where('cart_id', $cartId)->delete();
    }

    public function mergeCarts(string $sessionId, int $userId)
    {
        $guestCart = $this->cartRepository->getCartBySessionId($sessionId);
        if (!$guestCart) return;

        $userCart = $this->cartRepository->findOrCreateCart($userId);

        DB::transaction(function () use ($guestCart, $userCart) {
            foreach ($guestCart->items as $guestItem) {
                $existingItem = CartItem::where('cart_id', $userCart->id)
                    ->where('product_id', $guestItem->product_id)
                    ->where('variant_id', $guestItem->variant_id)
                    ->first();

                if ($existingItem) {
                    $existingItem->increment('quantity', $guestItem->quantity);
                    $guestItem->delete();
                } else {
                    $guestItem->update(['cart_id' => $userCart->id]);
                }
            }
            $guestCart->delete();
        });
    }
}
