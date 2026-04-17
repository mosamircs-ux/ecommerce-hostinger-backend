<?php

namespace App\Services\ProductVariants;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Repositories\ProductVariants\ProductVariantRepository;
use App\Services\BaseService;

class ProductVariantService extends BaseService
{
    protected ProductVariantRepository $variantRepository;

    public function __construct(ProductVariantRepository $variantRepository)
    {
        $this->variantRepository = $variantRepository;
    }

    public function createVariant(Product $product, array $data)
    {
        $data['product_id'] = $product->id;
        return $this->variantRepository->create($data);
    }

    public function updateVariant(ProductVariant $variant, array $data)
    {
        return $this->variantRepository->update($variant->id, $data);
    }
}
