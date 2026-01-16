<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 1, 5000),
            'category_id' => Category::factory(),
            'in_stock' => $this->faker->boolean(70),
            'rating' => $this->faker->randomFloat(2, 0, 5),
        ];
    }
}
