<?php

namespace App\Http\Requests\Brands;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $brandId = $this->brand ? $this->brand->id : null;

        return [
            'name' => 'required|string|max:255|unique:brands,name,' . $brandId,
            'slug' => 'nullable|string|max:255|unique:brands,slug,' . $brandId,
            'logo' => 'nullable|string|max:255', // Path to logo
            'status' => 'nullable|in:active,inactive',
        ];
    }
}
