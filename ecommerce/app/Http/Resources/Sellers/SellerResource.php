<?php

namespace App\Http\Resources\Sellers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SellerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'logo' => $this->logo,
            'banner' => $this->banner,
            'status' => $this->status,
            'products_count' => $this->whenCounted('products'),
            'owner' => $this->whenLoaded('user'),
            'created_at' => $this->created_at,
        ];
    }
}
