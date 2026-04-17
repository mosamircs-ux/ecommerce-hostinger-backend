<?php

namespace App\Http\Resources\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'price' => $this->price,
            'sale_price' => $this->sale_price,
            'stock' => $this->stock,
            'status' => $this->status,
            'translations' => $this->translations->mapWithKeys(function ($translation) {
                return [$translation->locale => [
                    'name' => $translation->name,
                    'description' => $translation->description,
                ]];
            }),
            'categories' => $this->categories->map(function ($category) {
                return ['id' => $category->id, 'name' => $category->name];
            }),
            'brands' => $this->brands->map(function ($brand) {
                return ['id' => $brand->id, 'name' => $brand->name];
            }),
            'variants' => $this->variants->map(function ($variant) {
                return [
                    'id' => $variant->id,
                    'sku' => $variant->sku,
                    'price' => $variant->price,
                    'stock' => $variant->stock,
                    'attributes' => $variant->attributes,
                ];
            }),
            'images' => $this->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => $image->path,
                    'is_main' => (bool)$image->is_main,
                    'order' => $image->order,
                ];
            }),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
