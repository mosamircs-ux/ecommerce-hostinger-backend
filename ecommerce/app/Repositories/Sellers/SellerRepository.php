<?php

namespace App\Repositories\Sellers;

use App\Models\Seller;
use App\Repositories\BaseRepository;

class SellerRepository extends BaseRepository
{
    public function __construct(Seller $model)
    {
        parent::__construct($model);
    }

    public function getBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function getActiveSellers()
    {
        return $this->model->where('status', 'active')->get();
    }
}
