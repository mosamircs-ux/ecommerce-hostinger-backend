<?php

namespace App\Services\Brands;

use App\Models\Brand;
use App\Repositories\Brands\BrandRepository;
use App\Services\BaseService;
use Illuminate\Support\Str;

class BrandService extends BaseService
{
    protected BrandRepository $brandRepository;

    public function __construct(BrandRepository $brandRepository)
    {
        $this->brandRepository = $brandRepository;
    }

    public function createBrand(array $data)
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        return $this->brandRepository->create($data);
    }

    public function updateBrand(Brand $brand, array $data)
    {
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $this->brandRepository->update($brand->id, $data);
    }
}
