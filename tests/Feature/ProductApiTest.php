<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_products_with_category(): void
    {
        $category = Category::factory()->create(['name' => 'Books']);
        Product::factory()->count(15)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'price', 'category_id', 'category' => ['id', 'name']],
                ],
                'links',
                'meta' => ['current_page', 'per_page', 'total'],
            ]);

        $this->assertCount(12, $response->json('data'));
    }

    public function test_show_returns_single_product(): void
    {
        $product = Product::factory()->for(Category::factory())->create();

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.name', $product->name);
    }

    public function test_show_returns_404_for_missing_product(): void
    {
        $this->getJson('/api/products/9999')->assertNotFound();
    }

    public function test_unauthenticated_user_cannot_create_product(): void
    {
        $category = Category::factory()->create();

        $this->postJson('/api/products', [
            'name' => 'New product',
            'price' => 10.50,
            'category_id' => $category->id,
        ])->assertUnauthorized();
    }

    public function test_authenticated_user_can_create_product(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $category = Category::factory()->create();

        $payload = [
            'name' => 'New product',
            'description' => 'Some description',
            'price' => 19.99,
            'category_id' => $category->id,
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'New product')
            ->assertJsonPath('data.price', 19.99)
            ->assertJsonPath('data.category.id', $category->id);

        $this->assertDatabaseHas('products', [
            'name' => 'New product',
            'category_id' => $category->id,
        ]);
    }

    public function test_create_validates_required_fields(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/products', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'price', 'category_id']);
    }

    public function test_create_rejects_negative_price(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $category = Category::factory()->create();

        $this->postJson('/api/products', [
            'name' => 'X',
            'price' => -5,
            'category_id' => $category->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['price']);
    }

    public function test_create_rejects_unknown_category(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/products', [
            'name' => 'X',
            'price' => 10,
            'category_id' => 999_999,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id']);
    }

    public function test_authenticated_user_can_update_product(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $product = Product::factory()->for(Category::factory())->create([
            'name' => 'Old',
            'price' => 10,
        ]);

        $this->putJson("/api/products/{$product->id}", [
            'name' => 'New',
            'price' => 25.5,
            'category_id' => $product->category_id,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'New')
            ->assertJsonPath('data.price', 25.5);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'New']);
    }

    public function test_authenticated_user_can_soft_delete_product(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $product = Product::factory()->for(Category::factory())->create();

        $this->deleteJson("/api/products/{$product->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_index_can_be_filtered_by_category(): void
    {
        $first = Category::factory()->create();
        $second = Category::factory()->create();

        Product::factory()->count(3)->create(['category_id' => $first->id]);
        Product::factory()->count(2)->create(['category_id' => $second->id]);

        $response = $this->getJson("/api/products?category_id={$first->id}")->assertOk();

        $this->assertSame(3, $response->json('meta.total'));

        foreach ($response->json('data') as $product) {
            $this->assertSame($first->id, $product['category_id']);
        }
    }
}
