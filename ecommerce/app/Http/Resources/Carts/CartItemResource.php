<?php

namespace App\Http\Resources\Carts;

use App\Http\Resources\Products\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'variant_id' => $this->variant_id,
            'quantity' => $this->quantity,
            'price' => $this->variant ? $this->variant->price : ($this->product ? $this->product->price : 0),
            'subtotal' => ($this->variant ? $this->variant->price : ($this->product ? $this->product->price : 0)) * $this->quantity,
            'product' => new ProductResource($this->whenLoaded('product')),
            'variant' => $this->whenLoaded('variant'),
        ];
    }
}
