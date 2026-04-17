<?php

namespace App\Http\Resources\Reviews;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'is_approved' => $this->is_approved,
            'user' => [
                'id' => $this->user->id ?? null,
                'name' => $this->user->name ?? 'Anonymous',
            ],
            'created_at' => $this->created_at,
        ];
    }
}
