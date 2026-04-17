<?php

namespace App\Http\Requests\Categories;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parent_id' => 'nullable|exists:categories,id',
            'slug' => 'nullable|string|unique:categories,slug,' . ($this->category->id ?? 'NULL'),
            'status' => 'nullable|in:active,inactive',
            'en.name' => 'required|string|max:255',
            'en.description' => 'nullable|string',
            'ar.name' => 'required|string|max:255',
            'ar.description' => 'nullable|string',
        ];
    }
}
