<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->product = Product::factory()->create();
    }

    public function test_can_submit_product_review()
    {
        $this->actingAs($this->user);

        $response = $this->postJson("/api/v1/products/{$this->product->id}/reviews", [
            'rating' => 5,
            'comment' => 'Great product!'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('reviews', [
            'product_id' => $this->product->id,
            'rating' => 5,
            'comment' => 'Great product!'
        ]);
    }

    public function test_can_view_approved_reviews()
    {
        Review::factory()->create([
            'product_id' => $this->product->id,
            'is_approved' => true
        ]);
        Review::factory()->create([
            'product_id' => $this->product->id,
            'is_approved' => false
        ]);

        $response = $this->getJson("/api/v1/products/{$this->product->id}/reviews");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
