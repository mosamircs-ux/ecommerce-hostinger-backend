<?php

namespace App\Http\Resources\Cart;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Products\ProductResource;
use App\Http\Resources\ProductVariants\ProductVariantResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product' => new ProductResource($this->whenLoaded('product')),
            'variant' => new ProductVariantResource($this->whenLoaded('variant')),
            'quantity' => $this->quantity,
            'subtotal' => $this->calculateSubtotal(),
        ];
    }

    protected function calculateSubtotal()
    {
        $price = $this->variant ? ($this->variant->price ?? $this->product->price) : $this->product->price;
        return $price * $this->quantity;
    }
}
