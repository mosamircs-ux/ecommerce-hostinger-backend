<?php

namespace App\Repositories\Reviews;

use App\Models\Review;
use App\Repositories\BaseRepository;

class ReviewRepository extends BaseRepository
{
    public function __construct(Review $model)
    {
        parent::__construct($model);
    }

    public function getProductReviews(int $productId, bool $approvedOnly = true)
    {
        $query = $this->model->where('product_id', $productId);
        if ($approvedOnly) {
            $query->where('is_approved', true);
        }
        return $query->with('user')->latest()->get();
    }
}
