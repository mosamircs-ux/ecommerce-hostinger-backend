<?php

namespace App\Http\Requests\Orders;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,returned',
            'payment_status' => 'sometimes|in:pending,paid,failed,refunded',
            'shipping_status' => 'sometimes|in:pending,shipped,delivered,returned',
            'description' => 'nullable|string',
        ];
    }
}
