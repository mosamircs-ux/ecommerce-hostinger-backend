<?php

namespace App\Http\Controllers\Api\V1\Categories;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Categories\StoreCategoryRequest;
use App\Http\Resources\Categories\CategoryResource;
use App\Models\Category;
use App\Services\Categories\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(): JsonResponse
    {
        $categories = Category::with('translations', 'children.translations')
            ->whereNull('parent_id')
            ->get();
        return $this->success(CategoryResource::collection($categories));
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->createCategory($request->validated());
        return $this->success(new CategoryResource($category), __('messages.success'), 201);
    }

    public function show(Category $category): JsonResponse
    {
        return $this->success(new CategoryResource($category->load('translations', 'children.translations')));
    }

    public function update(StoreCategoryRequest $request, Category $category): JsonResponse
    {
        $this->categoryService->updateCategory($category, $request->validated());
        return $this->success(new CategoryResource($category));
    }

    public function destroy(Category $category): JsonResponse
    {
        $category->delete();
        return $this->success(null, __('messages.success'));
    }
}
