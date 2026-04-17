<?php

namespace App\Http\Controllers\Api\V1\Carts;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Carts\AddToCartRequest;
use App\Http\Requests\Carts\UpdateCartItemRequest;
use App\Http\Resources\Carts\CartResource;
use App\Services\Carts\CartService;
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
        $userId = auth('sanctum')->id();
        $sessionId = $request->header('X-Session-ID');

        $cart = $this->cartService->getCart($userId, $sessionId);
        
        if (!$cart) {
            return $this->success(['items' => [], 'total' => 0]);
        }

        return $this->success(new CartResource($cart));
    }

    public function store(AddToCartRequest $request): JsonResponse
    {
        $userId = auth('sanctum')->id();
        $sessionId = $request->header('X-Session-ID');

        $item = $this->cartService->addItem($request->validated(), $userId, $sessionId);
        return $this->success($item, __('messages.success'), 201);
    }

    public function update(UpdateCartItemRequest $request, int $itemId): JsonResponse
    {
        $this->cartService->updateItem($itemId, $request->quantity);
        return $this->success(null, __('messages.success'));
    }

    public function destroy(int $itemId): JsonResponse
    {
        $this->cartService->removeItem($itemId);
        return $this->success(null, __('messages.success'));
    }

    public function clear(Request $request): JsonResponse
    {
        $userId = auth('sanctum')->id();
        $sessionId = $request->header('X-Session-ID');

        $cart = $this->cartService->getCart($userId, $sessionId);
        if ($cart) {
            $this->cartService->clearCart($cart->id);
        }

        return $this->success(null, __('messages.success'));
    }
}
