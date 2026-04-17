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

    /**
     * Paginate products with optional filters.
     *
     * Supported filters:
     *  - category_id (int)   → whereHas('categories', ...)
     *  - price_min   (float) → where('price', '>=', ...)
     *  - price_max   (float) → where('price', '<=', ...)
     *  - search      (string)→ whereHas('translations', LIKE)
     *  - sort        (string)→ price_asc | price_desc | newest
     */
    public function getPaginated(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model
            ->with(['translations', 'categories', 'brands', 'images']);

        // ── Category filter ──────────────────────────────────────────────────
        if (!empty($filters['category_id'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->where('categories.id', $filters['category_id']);
            });
        }

        // ── Price range ──────────────────────────────────────────────────────
        if (!empty($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }
        if (!empty($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        // ── Search (name translation) ────────────────────────────────────────
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('translations', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            });
        }

        // ── Sort ─────────────────────────────────────────────────────────────
        match ($filters['sort'] ?? null) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest'     => $query->latest(),
            default      => $query->latest(),
        };

        return $query->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->model
            ->where('slug', $slug)
            ->with(['translations', 'categories', 'brands', 'variants', 'images'])
            ->first();
    }
}
