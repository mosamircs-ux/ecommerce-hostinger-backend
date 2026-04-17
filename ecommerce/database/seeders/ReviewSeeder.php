<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        foreach ($products as $product) {
            // Randomly assign 0-5 reviews per product
            $count = rand(0, 5);
            for ($i = 0; $i < $count; $i++) {
                Review::factory()->create([
                    'product_id' => $product->id,
                    'user_id' => $users->random()->id,
                ]);
            }
        }
    }
}
