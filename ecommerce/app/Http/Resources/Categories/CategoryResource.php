<?php

namespace App\Http\Resources\Categories;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $translations = $this->translations->keyBy('locale');
        
        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'slug' => $this->slug,
            'status' => $this->status,
            'name' => $translations['en']->name ?? null,
            'translations' => [
                'en' => [
                    'name' => $translations['en']->name ?? null,
                    'description' => $translations['en']->description ?? null,
                ],
                'ar' => [
                    'name' => $translations['ar']->name ?? null,
                    'description' => $translations['ar']->description ?? null,
                ],
            ],
            'children' => CategoryResource::collection($this->whenLoaded('children')),
            'created_at' => $this->created_at,
        ];
    }
}
