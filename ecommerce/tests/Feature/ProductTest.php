<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_can_list_products()
    {
        Product::factory(5)->create();

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => ['id', 'slug', 'price', 'translations']
                ]
            ]);
    }

    public function test_can_create_product()
    {
        $category = Category::factory()->create();
        $brand = Brand::factory()->create();

        $data = [
            'slug' => 'test-product',
            'price' => 100,
            'stock' => 10,
            'status' => 'published',
            'en' => [
                'name' => 'English Product',
                'description' => 'English Desc',
            ],
            'ar' => [
                'name' => 'Arabic Product',
                'description' => 'Arabic Desc',
            ],
            'category_ids' => [$category->id],
            'brand_ids' => [$brand->id],
        ];

        $response = $this->postJson('/api/v1/products', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.slug', 'test-product');

        $this->assertDatabaseHas('products', ['slug' => 'test-product', 'status' => 'published']);
        $this->assertDatabaseHas('product_translations', ['name' => 'English Product', 'locale' => 'en']);
    }

    public function test_can_show_product()
    {
        $product = Product::factory()->create();

        $response = $this->getJson('/api/v1/products/' . $product->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $product->id);
    }

    public function test_can_update_product()
    {
        $product = Product::factory()->create(['price' => 50]);

        $response = $this->putJson('/api/v1/products/' . $product->id, [
            'price' => 75
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.price', 75);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'price' => 75]);
    }

    public function test_can_delete_product()
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson('/api/v1/products/' . $product->id);

        $response->assertStatus(200);
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_can_create_product_with_variants_and_images()
    {
        $category = Category::factory()->create();
        
        $data = [
            'slug' => 'variant-product',
            'price' => 200,
            'stock' => 50,
            'status' => 'published',
            'en' => ['name' => 'V Product', 'description' => 'V Desc'],
            'ar' => ['name' => 'V Product Ar', 'description' => 'V Desc Ar'],
            'category_ids' => [$category->id],
            'variants' => [
                [
                    'sku' => 'V1-RED',
                    'price' => 210,
                    'stock' => 20,
                    'attributes' => ['color' => 'red', 'size' => 'L']
                ],
                [
                    'sku' => 'V1-BLUE',
                    'price' => 215,
                    'stock' => 30,
                    'attributes' => ['color' => 'blue', 'size' => 'M']
                ]
            ],
            'images' => [
                ['path' => 'products/p1.jpg', 'is_main' => true, 'order' => 1],
                ['path' => 'products/p2.jpg', 'is_main' => false, 'order' => 2],
            ]
        ];

        $response = $this->postJson('/api/v1/products', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('product_variants', ['sku' => 'V1-RED', 'price' => 210]);
        $this->assertDatabaseHas('product_variants', ['sku' => 'V1-BLUE', 'price' => 215]);
        $this->assertDatabaseHas('product_images', ['path' => 'products/p1.jpg', 'is_main' => 1]);
    }

    public function test_can_update_product_with_variants()
    {
        $product = Product::factory()->create();
        $variant = $product->variants()->create([
            'sku' => 'OLD-SKU',
            'price' => 10,
            'stock' => 5,
            'attributes' => ['color' => 'black']
        ]);

        $data = [
            'price' => 300,
            'variants' => [
                [
                    'id' => $variant->id,
                    'sku' => 'UPDATED-SKU',
                    'price' => 15,
                    'stock' => 10,
                    'attributes' => ['color' => 'white']
                ],
                [
                    'sku' => 'NEW-VARIANT',
                    'price' => 20,
                    'stock' => 5,
                    'attributes' => ['color' => 'blue']
                ]
            ]
        ];

        $response = $this->putJson('/api/v1/products/' . $product->id, $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'sku' => 'UPDATED-SKU']);
        $this->assertDatabaseHas('product_variants', ['sku' => 'NEW-VARIANT', 'price' => 20]);
    }
}
