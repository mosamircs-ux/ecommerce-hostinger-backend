<?php

namespace App\Http\Controllers\Api\V1\ProductVariants;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\ProductVariants\StoreProductVariantRequest;
use App\Http\Resources\ProductVariants\ProductVariantResource;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ProductVariants\ProductVariantService;
use Illuminate\Http\JsonResponse;

class VariantController extends BaseController
{
    protected ProductVariantService $variantService;

    public function __construct(ProductVariantService $variantService)
    {
        $this->variantService = $variantService;
    }

    public function index(Product $product): JsonResponse
    {
        return $this->success(ProductVariantResource::collection($product->variants));
    }

    public function store(StoreProductVariantRequest $request, Product $product): JsonResponse
    {
        $variant = $this->variantService->createVariant($product, $request->validated());
        return $this->success(new ProductVariantResource($variant), __('messages.success'), 201);
    }

    public function show(Product $product, ProductVariant $variant): JsonResponse
    {
        return $this->success(new ProductVariantResource($variant));
    }

    public function update(StoreProductVariantRequest $request, Product $product, ProductVariant $variant): JsonResponse
    {
        $this->variantService->updateVariant($variant, $request->validated());
        return $this->success(new ProductVariantResource($variant->fresh()));
    }

    public function destroy(Product $product, ProductVariant $variant): JsonResponse
    {
        $variant->delete();
        return $this->success(null, __('messages.success'));
    }
}
