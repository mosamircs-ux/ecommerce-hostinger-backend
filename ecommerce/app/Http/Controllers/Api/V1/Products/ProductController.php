<?php

namespace App\Http\Controllers\Api\V1\Products;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Products\StoreProductRequest;
use App\Http\Requests\Products\UpdateProductRequest;
use App\Http\Resources\Products\ProductResource;
use App\Models\Product;
use App\Services\Products\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request): JsonResponse
    {
        $products = $this->productService->listProducts($request->get('per_page', 10));
        return $this->success(ProductResource::collection($products));
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->createProduct($request->validated());
        return $this->success(new ProductResource($product), __('messages.success'), 201);
    }

    public function show(Product $product): JsonResponse
    {
        return $this->success(new ProductResource($product->load(['translations', 'categories', 'brands', 'variants', 'images'])));
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $updatedProduct = $this->productService->updateProduct($product, $request->validated());
        return $this->success(new ProductResource($updatedProduct));
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->productService->deleteProduct($product);
        return $this->success(null, __('messages.success'));
    }
}
