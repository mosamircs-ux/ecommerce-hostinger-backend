<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->words(3, true);
        $price = $this->faker->randomFloat(2, 10, 1000);
        return [
            'sku' => strtoupper($this->faker->unique()->bothify('PROD-####-????')),
            'slug' => Str::slug($name),
            'price' => $price,
            'sale_price' => $this->faker->boolean(30) ? $price * 0.8 : null,
            'stock' => $this->faker->numberBetween(0, 100),
            'status' => 'published',
        ];
    }
}
