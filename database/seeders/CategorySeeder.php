<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Электроника', 'description' => 'Смартфоны, ноутбуки, аксессуары и другая техника.'],
            ['name' => 'Книги', 'description' => 'Художественная и техническая литература.'],
            ['name' => 'Одежда', 'description' => 'Мужская и женская одежда, обувь.'],
            ['name' => 'Дом и сад', 'description' => 'Товары для дома, мебель, инструменты.'],
            ['name' => 'Спорт', 'description' => 'Спортивный инвентарь и одежда для активного отдыха.'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']],
            );
        }
    }
}
