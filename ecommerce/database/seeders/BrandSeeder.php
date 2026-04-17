<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = ['Apple', 'Samsung', 'Nike', 'Adidas', 'Sony', 'Dell'];

        foreach ($brands as $brandName) {
            Brand::factory()->create(['name' => $brandName]);
        }
    }
}
