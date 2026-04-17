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
}
