<?php

namespace App\Http\Resources\Cart;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'items' => CartItemResource::collection($this->whenLoaded('items')),
            'total_items' => $this->items->sum('quantity'),
            'total_amount' => $this->calculateTotal(),
        ];
    }

    protected function calculateTotal()
    {
        return $this->items->reduce(function ($total, $item) {
            $price = $item->variant ? ($item->variant->price ?? $item->product->price) : $item->product->price;
            return $total + ($price * $item->quantity);
        }, 0);
    }
}
