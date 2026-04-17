<?php

namespace App\Http\Controllers\Api\V1\Brands;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Brands\StoreBrandRequest;
use App\Http\Resources\Brands\BrandResource;
use App\Models\Brand;
use App\Services\Brands\BrandService;
use Illuminate\Http\JsonResponse;

class BrandController extends BaseController
{
    protected BrandService $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->brandService = $brandService;
    }

    public function index(): JsonResponse
    {
        $brands = Brand::all();
        return $this->success(BrandResource::collection($brands));
    }

    public function store(StoreBrandRequest $request): JsonResponse
    {
        $brand = $this->brandService->createBrand($request->validated());
        return $this->success(new BrandResource($brand), __('messages.success'), 201);
    }

    public function show(Brand $brand): JsonResponse
    {
        return $this->success(new BrandResource($brand));
    }

    public function update(StoreBrandRequest $request, Brand $brand): JsonResponse
    {
        $this->brandService->updateBrand($brand, $request->validated());
        return $this->success(new BrandResource($brand->fresh()));
    }

    public function destroy(Brand $brand): JsonResponse
    {
        $brand->delete();
        return $this->success(null, __('messages.success'));
    }
}
