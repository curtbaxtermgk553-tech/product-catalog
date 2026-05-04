<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_categories_sorted_by_name(): void
    {
        Category::factory()->create(['name' => 'Books']);
        Category::factory()->create(['name' => 'Apparel']);
        Category::factory()->create(['name' => 'Electronics']);

        $names = $this->getJson('/api/categories')
            ->assertOk()
            ->json('data.*.name');

        $this->assertSame(['Apparel', 'Books', 'Electronics'], $names);
    }
}
