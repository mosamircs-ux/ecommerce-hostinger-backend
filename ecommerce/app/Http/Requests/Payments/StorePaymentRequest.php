<?php

namespace App\Http\Requests\Payments;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => 'required|exists:orders,id',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'provider' => 'required|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'amount' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'status' => 'nullable|in:pending,completed,failed,refunded,partially_refunded',
            'payment_response' => 'nullable|array'
        ];
    }
}
