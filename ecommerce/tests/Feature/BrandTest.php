<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_can_list_brands()
    {
        Brand::factory()->create(['name' => 'Nike']);
        Brand::factory()->create(['name' => 'Adidas']);

        $response = $this->getJson('/api/v1/brands');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_can_create_brand()
    {
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/brands', [
            'name' => 'Apple',
            'logo' => 'logos/apple.png'
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Apple');

        $this->assertDatabaseHas('brands', ['name' => 'Apple']);
    }

    public function test_cannot_create_duplicate_brand_name()
    {
        Brand::factory()->create(['name' => 'Sony']);
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/brands', [
            'name' => 'Sony',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_can_update_brand()
    {
        $brand = Brand::factory()->create(['name' => 'Samsung']);
        $this->actingAs($this->admin);

        $response = $this->putJson("/api/v1/brands/{$brand->id}", [
            'name' => 'Samsung Electronics',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('brands', ['name' => 'Samsung Electronics']);
    }

    public function test_can_delete_brand()
    {
        $brand = Brand::factory()->create();
        $this->actingAs($this->admin);

        $response = $this->deleteJson("/api/v1/brands/{$brand->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('brands', ['id' => $brand->id]);
    }
}
