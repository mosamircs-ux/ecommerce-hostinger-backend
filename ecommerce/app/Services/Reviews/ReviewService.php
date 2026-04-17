<?php

namespace App\Services\Reviews;

use App\Models\Review;
use App\Repositories\Reviews\ReviewRepository;
use App\Services\BaseService;

class ReviewService extends BaseService
{
    protected ReviewRepository $reviewRepository;

    public function __construct(ReviewRepository $reviewRepository)
    {
        $this->reviewRepository = $reviewRepository;
    }

    public function submitReview(array $data)
    {
        // Add auto-approval logic if needed, or leave for moderation
        return $this->reviewRepository->create($data);
    }

    public function approveReview(Review $review)
    {
        return $review->update(['is_approved' => true]);
    }
}
