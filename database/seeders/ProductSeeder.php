<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            return;
        }

        Product::factory()
            ->count(40)
            ->state(fn () => ['category_id' => $categories->random()->id])
            ->create();
    }
}
