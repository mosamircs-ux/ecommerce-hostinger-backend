<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $brands = Brand::all();
        $sellers = \App\Models\Seller::all();

        Product::factory(50)->create()->each(function ($product) use ($categories, $brands, $sellers) {
            // Assign Seller
            if ($sellers->isNotEmpty()) {
                $product->update(['seller_id' => $sellers->random()->id]);
            }

            // Add translations
            ProductTranslation::create([
                'product_id' => $product->id,
                'locale' => 'en',
                'name' => 'Product Name ' . $product->id,
                'description' => 'Detailed description for product ' . $product->id,
            ]);

            // Assign Categories and Brands
            $product->categories()->attach($categories->random(rand(1, 2))->pluck('id'));
            $product->brands()->attach($brands->random(rand(1, 2))->pluck('id'));

            // Create Variants
            ProductVariant::factory(rand(1, 3))->create([
                'product_id' => $product->id,
                'price' => $product->price,
            ]);

            // Add Images
            ProductImage::create([
                'product_id' => $product->id,
                'path' => 'products/p' . $product->id . '.jpg',
                'is_main' => true,
                'order' => 1,
            ]);
        });
    }
}
