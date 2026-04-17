<?php

namespace App\Services\Categories;

use App\Models\Category;
use App\Repositories\Categories\CategoryRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryService extends BaseService
{
    protected CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function createCategory(array $data)
    {
        return DB::transaction(function () use ($data) {
            $category = $this->categoryRepository->create([
                'parent_id' => $data['parent_id'] ?? null,
                'slug' => $data['slug'] ?? Str::slug($data['en']['name']),
                'status' => $data['status'] ?? 'active',
            ]);

            foreach (['en', 'ar'] as $locale) {
                if (isset($data[$locale])) {
                    $category->translations()->create([
                        'locale' => $locale,
                        'name' => $data[$locale]['name'],
                        'description' => $data[$locale]['description'] ?? null,
                    ]);
                }
            }

            return $category;
        });
    }

    public function updateCategory(Category $category, array $data)
    {
        return DB::transaction(function () use ($category, $data) {
            $category->update([
                'parent_id' => $data['parent_id'] ?? $category->parent_id,
                'slug' => $data['slug'] ?? $category->slug,
                'status' => $data['status'] ?? $category->status,
            ]);

            foreach (['en', 'ar'] as $locale) {
                if (isset($data[$locale])) {
                    $category->translations()->updateOrCreate(
                        ['locale' => $locale],
                        [
                            'name' => $data[$locale]['name'],
                            'description' => $data[$locale]['description'] ?? null,
                        ]
                    );
                }
            }

            return $category;
        });
    }
}
