<?php

namespace App\Repositories\ProductVariants;

use App\Models\ProductVariant;
use App\Repositories\BaseRepository;

class ProductVariantRepository extends BaseRepository
{
    public function __construct(ProductVariant $model)
    {
        parent::__construct($model);
    }

    public function getByProduct(int $productId)
    {
        return $this->model->where('product_id', $productId)->get();
    }
}
