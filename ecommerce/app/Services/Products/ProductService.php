<?php

namespace App\Services\Products;

use App\Models\Product;
use App\Repositories\Products\ProductRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductService extends BaseService
{
    protected ProductRepository $productRepository;
    protected const CACHE_KEY = 'products_list';

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function listProducts(int $perPage = 10, array $filters = [])
    {
        $page = request()->get('page', 1);

        // Build a deterministic cache key from all active filters
        $filterKey = !empty($filters) ? '_' . md5(serialize($filters)) : '';
        $key = self::CACHE_KEY . "_page_{$page}_per_{$perPage}{$filterKey}";

        return Cache::remember($key, now()->addMinutes(30), function () use ($perPage, $filters) {
            return $this->productRepository->getPaginated($perPage, $filters);
        });
    }

    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = $this->productRepository->create([
                'slug' => $data['slug'],
                'sku' => $data['sku'] ?? 'SKU-' . uniqid(),
                'price' => $data['price'],
                'sale_price' => $data['sale_price'] ?? null,
                'stock' => $data['stock'],
                'status' => $data['status'] ?? 'draft',
            ]);

            // Handle Translations
            foreach (['en', 'ar'] as $locale) {
                if (isset($data[$locale])) {
                    $product->translations()->create([
                        'locale' => $locale,
                        'name' => $data[$locale]['name'],
                        'description' => $data[$locale]['description'],
                    ]);
                }
            }

            // Handle Categories & Brands (Many-to-Many)
            if (isset($data['category_ids'])) {
                $product->categories()->sync($data['category_ids']);
            }
            if (isset($data['brand_ids'])) {
                $product->brands()->sync($data['brand_ids']);
            }

            // Handle Variants
            if (isset($data['variants'])) {
                foreach ($data['variants'] as $variant) {
                    $product->variants()->create($variant);
                }
            }

            // Handle Images
            if (isset($data['images'])) {
                foreach ($data['images'] as $image) {
                    $product->images()->create($image);
                }
            }

            $this->clearListCache();

            return $product->load(['translations', 'categories', 'brands', 'variants', 'images']);
        });
    }

    public function updateProduct(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update([
                'slug' => $data['slug'] ?? $product->slug,
                'price' => $data['price'] ?? $product->price,
                'sale_price' => $data['sale_price'] ?? $product->sale_price,
                'stock' => $data['stock'] ?? $product->stock,
                'status' => $data['status'] ?? $product->status,
            ]);

            // Handle Translations
            foreach (['en', 'ar'] as $locale) {
                if (isset($data[$locale])) {
                    $product->translations()->updateOrCreate(
                        ['locale' => $locale],
                        [
                            'name' => $data[$locale]['name'],
                            'description' => $data[$locale]['description'],
                        ]
                    );
                }
            }

            // Handle Categories & Brands
            if (isset($data['category_ids'])) {
                $product->categories()->sync($data['category_ids']);
            }
            if (isset($data['brand_ids'])) {
                $product->brands()->sync($data['brand_ids']);
            }

            // Handle Variants (Sync)
            if (isset($data['variants'])) {
                $variantIds = collect($data['variants'])->pluck('id')->filter()->toArray();
                $product->variants()->whereNotIn('id', $variantIds)->delete();
                foreach ($data['variants'] as $variantData) {
                    if (isset($variantData['id'])) {
                        $product->variants()->where('id', $variantData['id'])->update($variantData);
                    } else {
                        $product->variants()->create($variantData);
                    }
                }
            }

            // Handle Images (Sync)
            if (isset($data['images'])) {
                $imageIds = collect($data['images'])->pluck('id')->filter()->toArray();
                $product->images()->whereNotIn('id', $imageIds)->delete();
                foreach ($data['images'] as $imageData) {
                    if (isset($imageData['id'])) {
                        $product->images()->where('id', $imageData['id'])->update($imageData);
                    } else {
                        $product->images()->create($imageData);
                    }
                }
            }

            $this->clearListCache();

            return $product->load(['translations', 'categories', 'brands', 'variants', 'images']);
        });
    }

    public function deleteProduct(Product $product): bool
    {
        $this->clearListCache();
        return $product->delete();
    }

    protected function clearListCache(): void
    {
        // For production, use Cache::tags(['products'])->flush() if using Redis/Memcached
        // For file/database driver, we might need a custom way to clear by prefix
        // For this implementation, we clear all cache to ensure consistency
        Cache::flush(); 
    }
}
