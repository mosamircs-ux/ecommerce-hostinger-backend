<?php

namespace App\Repositories\Categories;

use App\Models\Category;
use App\Repositories\BaseRepository;

class CategoryRepository extends BaseRepository
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function getTree()
    {
        return $this->model->with('translations', 'children.translations')
            ->whereNull('parent_id')
            ->get();
    }

    public function getBySlug(string $slug)
    {
        return $this->model->with('translations', 'children.translations')
            ->where('slug', $slug)
            ->first();
    }
}
