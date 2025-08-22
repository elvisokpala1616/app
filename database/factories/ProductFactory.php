<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::query()->inRandomOrder()->value('id'),
            'sku' => strtoupper(fake()->unique()->bothify('SKU####')),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->optional()->sentence(),
            'cost_price' => fake()->randomFloat(2, 1, 50),
            'sell_price' => fake()->randomFloat(2, 10, 150),
            'reorder_level' => fake()->numberBetween(0, 10),
            'stock' => fake()->numberBetween(0, 200),
            'is_active' => true,
        ];
    }
}
