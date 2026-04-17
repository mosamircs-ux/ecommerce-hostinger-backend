<?php

namespace App\Http\Resources\ProductVariants;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'sku' => $this->sku,
            'price' => $this->price,
            'stock' => $this->stock,
            'attributes' => $this->attributes,
            'created_at' => $this->created_at,
        ];
    }
}
