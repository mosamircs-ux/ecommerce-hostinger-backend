<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVariantTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->product = Product::factory()->create();
    }

    public function test_can_list_product_variants()
    {
        ProductVariant::factory()->count(3)->create(['product_id' => $this->product->id]);

        $response = $this->getJson("/api/v1/products/{$this->product->id}/variants");

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_product_variant()
    {
        $this->actingAs($this->admin);

        $response = $this->postJson("/api/v1/products/{$this->product->id}/variants", [
            'sku' => 'PROD-1-RED-L',
            'price' => 150.00,
            'stock' => 50,
            'attributes' => ['color' => 'Red', 'size' => 'L']
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.sku', 'PROD-1-RED-L');

        $this->assertDatabaseHas('product_variants', [
            'product_id' => $this->product->id,
            'sku' => 'PROD-1-RED-L',
            'price' => 150.00,
        ]);
    }

    public function test_can_update_product_variant()
    {
        $variant = ProductVariant::factory()->create(['product_id' => $this->product->id]);
        $this->actingAs($this->admin);

        $response = $this->putJson("/api/v1/products/{$this->product->id}/variants/{$variant->id}", [
            'sku' => 'UPDATED-SKU',
            'stock' => 100,
            'attributes' => ['color' => 'Blue', 'size' => 'M']
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('product_variants', [
            'id' => $variant->id,
            'sku' => 'UPDATED-SKU',
            'stock' => 100,
        ]);
    }

    public function test_can_delete_product_variant()
    {
        $variant = ProductVariant::factory()->create(['product_id' => $this->product->id]);
        $this->actingAs($this->admin);

        $response = $this->deleteJson("/api/v1/products/{$this->product->id}/variants/{$variant->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('product_variants', ['id' => $variant->id]);
    }
}
