<?php

namespace App\Http\Resources\Payments;

use App\Http\Resources\Orders\OrderResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'payment_method_id' => $this->payment_method_id,
            'provider' => $this->provider,
            'transaction_id' => $this->transaction_id,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'payment_response' => $this->payment_response,
            'order' => new OrderResource($this->whenLoaded('order')),
            'payment_method' => $this->whenLoaded('paymentMethod'),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
