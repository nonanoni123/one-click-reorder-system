<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $products = Product::all();
        $salesCount = rand(25, 30);

        for ($i = 0; $i < $salesCount; $i++) {
            $saleDate = now()->subDays(rand(0, 30))->subHours(rand(8, 20));
            $selectedProducts = $products->random(rand(1, 3));

            $totalAmount = 0;
            $items = [];

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 5);
                $unitPrice = $product->price;
                $totalAmount += $quantity * $unitPrice;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'created_at' => $saleDate,
                    'updated_at' => $saleDate,
                ];
            }

            $sale = Sale::create([
                'user_id' => $admin->id,
                'total_amount' => $totalAmount,
                'created_at' => $saleDate,
                'updated_at' => $saleDate,
            ]);

            foreach ($items as $item) {
                $sale->items()->create($item);
            }
        }
    }
}
