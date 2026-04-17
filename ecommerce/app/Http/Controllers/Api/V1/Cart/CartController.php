<?php

namespace App\Http\Controllers\Api\V1\Cart;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\Cart\CartResource;
use App\Models\Product;
use App\Services\Cart\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends BaseController
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request): JsonResponse
    {
        $cart = $this->cartService->getCart($request->header('X-Session-Id'));
        return $this->success(new CartResource($cart->load(['items.product', 'items.variant'])));
    }

    public function addItem(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $cart = $this->cartService->getCart($request->header('X-Session-Id'));
        $this->cartService->addItem(
            $cart,
            $request->product_id,
            $request->variant_id,
            $request->quantity ?? 1
        );

        return $this->success(new CartResource($cart->load(['items.product', 'items.variant'])), __('messages.success'));
    }

    public function updateItem(Request $request, int $itemId): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->cartService->getCart($request->header('X-Session-Id'));
        $this->cartService->updateItem($cart, $itemId, $request->quantity);

        return $this->success(new CartResource($cart->load(['items.product', 'items.variant'])));
    }

    public function removeItem(Request $request, int $itemId): JsonResponse
    {
        $cart = $this->cartService->getCart($request->header('X-Session-Id'));
        $this->cartService->removeItem($cart, $itemId);

        return $this->success(new CartResource($cart->load(['items.product', 'items.variant'])));
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->cartService->getCart($request->header('X-Session-Id'));
        $this->cartService->clearCart($cart);

        return $this->success(new CartResource($cart->load(['items.product', 'items.variant'])));
    }
}
