<?php

namespace App\Repositories\Products;

use App\Models\Product;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $product)
    {
        parent::__construct($product);
    }

    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->with(['translations', 'categories', 'brands'])->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->model->where('slug', $slug)->with(['translations', 'categories', 'brands'])->first();
    }
}
