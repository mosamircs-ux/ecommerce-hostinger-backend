<?php

namespace App\Http\Resources\Carts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = CartItemResource::collection($this->whenLoaded('items'));
        $total = $this->items->sum(function ($item) {
            return ($item->variant ? $item->variant->price : ($item->product ? $item->product->price : 0)) * $item->quantity;
        });

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'items' => $items,
            'total' => $total,
            'items_count' => $this->items->count(),
        ];
    }
}
