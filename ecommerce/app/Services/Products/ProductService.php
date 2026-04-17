<?php

namespace App\Services\Products;

use App\Models\Product;
use App\Repositories\Products\ProductRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;

class ProductService extends BaseService
{
    protected ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function listProducts(int $perPage = 10)
    {
        return $this->productRepository->getPaginated($perPage);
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

            return $product->load(['translations', 'categories', 'brands']);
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

            return $product->load(['translations', 'categories', 'brands']);
        });
    }

    public function deleteProduct(Product $product): bool
    {
        return $product->delete();
    }
}
