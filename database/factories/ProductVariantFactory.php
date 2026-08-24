<?php

namespace Database\Factories;

use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        $product = Product::inRandomOrder()->first() ?? Product::factory()->create();

        return [
            'product_id' => $product->id,
            'size_id' => Size::inRandomOrder()->value('id'),
            'color_id' => Color::inRandomOrder()->value('id'),
            'stock_quantity' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
