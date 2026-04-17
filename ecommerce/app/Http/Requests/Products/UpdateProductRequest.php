<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product');

        return [
            'en.name' => 'sometimes|string|max:255',
            'en.description' => 'sometimes|string',
            'ar.name' => 'sometimes|string|max:255',
            'ar.description' => 'sometimes|string',
            'slug' => 'sometimes|string|unique:products,slug,' . $productId,
            'price' => 'sometimes|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:draft,published,out_of_stock,archived',
            'category_ids' => 'sometimes|array',
            'category_ids.*' => 'exists:categories,id',
            'brand_ids' => 'sometimes|array',
            'brand_ids.*' => 'exists:brands,id',
            'variants' => 'sometimes|array',
            'variants.*.id' => 'sometimes|exists:product_variants,id',
            'variants.*.sku' => 'sometimes|string',
            'variants.*.price' => 'sometimes|numeric|min:0',
            'variants.*.stock' => 'sometimes|integer|min:0',
            'variants.*.attributes' => 'sometimes|array',
            'images' => 'sometimes|array',
            'images.*.id' => 'sometimes|exists:product_images,id',
            'images.*.path' => 'sometimes|string',
            'images.*.is_main' => 'sometimes|boolean',
            'images.*.order' => 'sometimes|integer',
        ];
    }
}
