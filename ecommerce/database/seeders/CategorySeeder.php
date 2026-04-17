<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryTranslation;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Electronics' => ['Computers', 'Smartphones', 'Accessories'],
            'Fashion' => ['Men', 'Women', 'Kids'],
            'Home & Garden' => ['Furniture', 'Decor', 'Kitchen'],
        ];

        foreach ($categories as $parentName => $subCategories) {
            $parent = Category::factory()->create();
            
            CategoryTranslation::create([
                'category_id' => $parent->id,
                'locale' => 'en',
                'name' => $parentName,
                'description' => "All about $parentName",
            ]);

            foreach ($subCategories as $subName) {
                $child = Category::factory()->create(['parent_id' => $parent->id]);
                
                CategoryTranslation::create([
                    'category_id' => $child->id,
                    'locale' => 'en',
                    'name' => $subName,
                    'description' => "All about $subName",
                ]);
            }
        }
    }
}
