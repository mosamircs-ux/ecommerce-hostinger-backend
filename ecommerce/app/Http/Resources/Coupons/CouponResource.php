<?php

namespace App\Http\Resources\Coupons;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CouponResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'type' => $this->type,
            'value' => $this->value,
            'min_spend' => $this->min_spend,
            'usage_limit' => $this->usage_limit,
            'usage_limit_per_user' => $this->usage_limit_per_user,
            'used_count' => $this->used_count,
            'starts_at' => $this->starts_at ? $this->starts_at->toDateTimeString() : null,
            'expires_at' => $this->expires_at ? $this->expires_at->toDateTimeString() : null,
            'is_active' => $this->is_active,
        ];
    }
}
