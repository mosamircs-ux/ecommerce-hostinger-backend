<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_can_list_categories()
    {
        $category = Category::factory()->create();
        $category->translations()->create(['locale' => 'en', 'name' => 'Electronics']);
        $category->translations()->create(['locale' => 'ar', 'name' => 'إلكترونيات']);

        $response = $this->getJson('/api/v1/categories');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Electronics')
            ->assertJsonPath('data.0.translations.ar.name', 'إلكترونيات');
    }

    public function test_can_create_category()
    {
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/categories', [
            'en' => ['name' => 'Laptops', 'description' => 'Laptop category'],
            'ar' => ['name' => 'لاب توب', 'description' => 'قسم اللاب توب'],
            'slug' => 'laptops-slug'
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.slug', 'laptops-slug');

        $this->assertDatabaseHas('categories', ['slug' => 'laptops-slug']);
        $this->assertDatabaseHas('category_translations', ['name' => 'Laptops', 'locale' => 'en']);
        $this->assertDatabaseHas('category_translations', ['name' => 'لاب توب', 'locale' => 'ar']);
    }

    public function test_can_create_nested_category()
    {
        $parent = Category::factory()->create();
        $this->actingAs($this->admin);

        $response = $this->postJson('/api/v1/categories', [
            'parent_id' => $parent->id,
            'en' => ['name' => 'Gaming Laptops'],
            'ar' => ['name' => 'لاب توب جيمنج'],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('categories', [
            'parent_id' => $parent->id,
        ]);
    }

    public function test_can_update_category()
    {
        $category = Category::factory()->create();
        $category->translations()->create(['locale' => 'en', 'name' => 'Old Name']);
        
        $this->actingAs($this->admin);

        $response = $this->putJson("/api/v1/categories/{$category->id}", [
            'en' => ['name' => 'New Name'],
            'ar' => ['name' => 'اسم جديد'],
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('category_translations', [
            'category_id' => $category->id,
            'name' => 'New Name',
            'locale' => 'en'
        ]);
    }

    public function test_can_delete_category()
    {
        $category = Category::factory()->create();
        $this->actingAs($this->admin);

        $response = $this->deleteJson("/api/v1/categories/{$category->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('categories', ['id' => $category->id]);
    }
}
