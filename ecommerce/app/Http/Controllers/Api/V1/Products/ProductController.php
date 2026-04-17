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
        $filters = array_filter([
            'category_id' => $request->get('category_id'),
            'price_min'   => $request->get('price_min'),
            'price_max'   => $request->get('price_max'),
            'search'      => $request->get('search'),
            'sort'        => $request->get('sort'),
        ]);

        $products = $this->productService->listProducts(
            $request->get('per_page', 12),
            $filters
        );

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
