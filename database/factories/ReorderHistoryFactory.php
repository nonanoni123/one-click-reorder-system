<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ReorderHistory;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReorderHistory>
 */
class ReorderHistoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'supplier_id' => Supplier::factory(),
            'user_id' => User::factory(),
            'status' => 'pending',
            'whatsapp_url' => 'https://wa.me/628111234567?text=test',
        ];
    }
}
