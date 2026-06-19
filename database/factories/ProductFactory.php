<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'sku' => strtoupper(fake()->unique()->bothify('??-####')),
            'name' => fake()->words(3, true),
            'price' => fake()->randomFloat(2, 5000, 500000),
            'stock_quantity' => fake()->numberBetween(10, 200),
            'minimum_stock' => fake()->numberBetween(5, 30),
        ];
    }

    public function belowMinimumStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => max(0, ($attributes['minimum_stock'] ?? 10) - 1),
        ]);
    }
}
