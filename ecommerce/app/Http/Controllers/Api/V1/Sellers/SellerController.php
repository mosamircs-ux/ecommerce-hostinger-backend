<?php

namespace App\Http\Controllers\Api\V1\Sellers;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Sellers\StoreSellerRequest;
use App\Http\Resources\Sellers\SellerResource;
use App\Models\Seller;
use App\Services\Sellers\SellerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SellerController extends BaseController
{
    protected SellerService $sellerService;

    public function __construct(SellerService $sellerService)
    {
        $this->sellerService = $sellerService;
    }

    public function index(): JsonResponse
    {
        $sellers = Seller::paginate();
        return $this->success(SellerResource::collection($sellers));
    }

    public function store(StoreSellerRequest $request): JsonResponse
    {
        $seller = $this->sellerService->createSeller($request->validated());
        return $this->success(new SellerResource($seller), __('messages.success'), 201);
    }

    public function show(Seller $seller): JsonResponse
    {
        return $this->success(new SellerResource($seller->load('products')));
    }

    public function update(StoreSellerRequest $request, Seller $seller): JsonResponse
    {
        $this->sellerService->updateSeller($seller, $request->validated());
        return $this->success(new SellerResource($seller));
    }

    public function destroy(Seller $seller): JsonResponse
    {
        $seller->delete();
        return $this->success(null, __('messages.success'));
    }
}
