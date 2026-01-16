<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'Смартфоны',
            'Ноутбуки',
            'Аксессуары',
            'Техника для дома',
            'Игровые товары',
        ])->map(fn (string $name) => Category::factory()->create(['name' => $name]));

        $categories->each(function (Category $category): void {
            Product::factory()->count(10)->create([
                'category_id' => $category->id,
            ]);
        });

        Product::factory()->create([
            'name' => 'Super Phone X',
            'price' => 799.99,
            'category_id' => $categories->first()->id,
            'in_stock' => true,
            'rating' => 4.7,
        ]);

        Product::factory()->create([
            'name' => 'Budget Phone Y',
            'price' => 149.90,
            'category_id' => $categories->first()->id,
            'in_stock' => true,
            'rating' => 3.8,
        ]);
    }
}
