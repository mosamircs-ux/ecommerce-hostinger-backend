<?php

namespace App\Http\Controllers\Api\V1\Reviews;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Reviews\StoreReviewRequest;
use App\Http\Resources\Reviews\ReviewResource;
use App\Models\Product;
use App\Models\Review;
use App\Services\Reviews\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends BaseController
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function index(Product $product): JsonResponse
    {
        $reviews = $product->reviews()->where('is_approved', true)->with('user')->paginate();
        return $this->success(ReviewResource::collection($reviews));
    }

    public function store(StoreReviewRequest $request, Product $product): JsonResponse
    {
        $data = $request->validated();
        $data['product_id'] = $product->id;
        $data['user_id'] = auth()->id();

        $review = $this->reviewService->submitReview($data);
        return $this->success(new ReviewResource($review), __('messages.success'), 201);
    }

    public function approve(Review $review): JsonResponse
    {
        $this->reviewService->approveReview($review);
        return $this->success(null, __('messages.success'));
    }

    public function destroy(Review $review): JsonResponse
    {
        $review->delete();
        return $this->success(null, __('messages.success'));
    }
}
