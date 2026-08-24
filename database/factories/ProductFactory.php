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
    public function definition(): array
    {
        $category = Category::inRandomOrder()->first() ?? Category::factory()->create();

        return [
            'department_id' => $category->department_id,
            'category_id' => $category->id,
            'name' => ['ar' => 'منتج تجريبي '.fake()->word(), 'en' => 'Test product '.fake()->word()],
            'short_description' => ['ar' => 'وصف قصير', 'en' => 'Short description'],
            'price' => fake()->randomFloat(2, 50000, 500000),
            'stock_tracking' => true,
            'is_active' => true,
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['published_at' => null]);
    }

    public function onSale(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'sale_price' => (float) $attributes['price'] * 0.75,
                'sale_starts_at' => now()->subDay(),
                'sale_ends_at' => now()->addWeeks(2),
            ];
        });
    }
}
