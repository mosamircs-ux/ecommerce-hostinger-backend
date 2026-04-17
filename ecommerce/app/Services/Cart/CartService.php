<?php

namespace App\Services\Cart;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartService
{
    public function getCart($sessionId = null)
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function addItem(Cart $cart, int $productId, ?int $variantId = null, int $quantity = 1)
    {
        $item = $cart->items()->where('product_id', $productId)
            ->where('variant_id', $variantId)
            ->first();

        if ($item) {
            $item->increment('quantity', $quantity);
            return $item;
        }

        return $cart->items()->create([
            'product_id' => $productId,
            'variant_id' => $variantId,
            'quantity' => $quantity,
        ]);
    }

    public function updateItem(Cart $cart, int $itemId, int $quantity)
    {
        $item = $cart->items()->findOrFail($itemId);
        $item->update(['quantity' => $quantity]);
        return $item;
    }

    public function removeItem(Cart $cart, int $itemId)
    {
        return $cart->items()->where('id', $itemId)->delete();
    }

    public function clearCart(Cart $cart)
    {
        return $cart->items()->delete();
    }

    public function mergeCarts($sessionId, $userId)
    {
        $guestCart = Cart::where('session_id', $sessionId)->first();
        if (!$guestCart) return;

        $userCart = Cart::firstOrCreate(['user_id' => $userId]);

        foreach ($guestCart->items as $item) {
            $this->addItem($userCart, $item->product_id, $item->variant_id, $item->quantity);
        }

        $guestCart->delete();
    }
}
