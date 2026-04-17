<?php

namespace App\Http\Controllers\Api\V1\Wishlist;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\Products\ProductResource;
use App\Services\Wishlist\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends BaseController
{
    protected WishlistService $wishlistService;

    public function __construct(WishlistService $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }

    public function index(): JsonResponse
    {
        $products = $this->wishlistService->getWishlist(Auth::user());
        return $this->success(ProductResource::collection($products));
    }

    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $this->wishlistService->addToWishlist(Auth::user(), $request->product_id);
        return $this->success(null, __('messages.success'));
    }

    public function remove(int $productId): JsonResponse
    {
        $this->wishlistService->removeFromWishlist(Auth::user(), $productId);
        return $this->success(null, __('messages.success'));
    }
}
