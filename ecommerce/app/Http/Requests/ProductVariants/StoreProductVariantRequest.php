<?php

namespace App\Http\Requests\ProductVariants;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductVariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $variantId = $this->variant ? $this->variant->id : null;

        return [
            'sku' => 'required|string|max:255|unique:product_variants,sku,' . $variantId,
            'price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'attributes' => 'required|array',
            'attributes.size' => 'nullable|string',
            'attributes.color' => 'nullable|string',
        ];
    }
}
