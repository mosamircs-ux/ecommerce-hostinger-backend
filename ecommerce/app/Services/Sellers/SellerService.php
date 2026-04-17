<?php

namespace App\Services\Sellers;

use App\Models\Seller;
use App\Repositories\Sellers\SellerRepository;
use App\Services\BaseService;
use Illuminate\Support\Str;

class SellerService extends BaseService
{
    protected SellerRepository $sellerRepository;

    public function __construct(SellerRepository $sellerRepository)
    {
        $this->sellerRepository = $sellerRepository;
    }

    public function createSeller(array $data)
    {
        if (!isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $this->sellerRepository->create($data);
    }

    public function updateSeller(Seller $seller, array $data)
    {
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return $seller->update($data);
    }
}
