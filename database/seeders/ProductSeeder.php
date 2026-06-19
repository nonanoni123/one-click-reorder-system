<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $indofood = Supplier::where('name', 'PT Indofood CBP')->first()->id;
        $smart = Supplier::where('name', 'PT SMART Tbk')->first()->id;
        $sumber = Supplier::where('name', 'CV Sumber Pangan Lokal')->first()->id;

        $products = [
            ['supplier_id' => $indofood, 'sku' => 'BML-2L', 'name' => 'Bimoli Minyak Goreng Pouch 2L', 'price' => 36000, 'stock_quantity' => 45, 'minimum_stock' => 20],
            ['supplier_id' => $indofood, 'sku' => 'BML-1L', 'name' => 'Bimoli Spesial Botol 1L', 'price' => 21000, 'stock_quantity' => 8, 'minimum_stock' => 15],
            ['supplier_id' => $indofood, 'sku' => 'BML-5L', 'name' => 'Bimoli Klasik Jerigen 5L', 'price' => 82000, 'stock_quantity' => 30, 'minimum_stock' => 10],
            ['supplier_id' => $smart, 'sku' => 'FLM-2L', 'name' => 'Filma Minyak Goreng Pouch 2L', 'price' => 35000, 'stock_quantity' => 5, 'minimum_stock' => 15],
            ['supplier_id' => $smart, 'sku' => 'FLM-1L', 'name' => 'Filma Botol 1L', 'price' => 20500, 'stock_quantity' => 60, 'minimum_stock' => 20],
            ['supplier_id' => $smart, 'sku' => 'SNC-1L', 'name' => 'SunCo Minyak Goreng Botol 1L', 'price' => 19500, 'stock_quantity' => 3, 'minimum_stock' => 15],
            ['supplier_id' => $smart, 'sku' => 'SNC-2L', 'name' => 'SunCo Minyak Goreng Pouch 2L', 'price' => 34500, 'stock_quantity' => 40, 'minimum_stock' => 15],
            ['supplier_id' => $sumber, 'sku' => 'SNI-2L', 'name' => 'Sania Minyak Goreng Pouch 2L', 'price' => 33000, 'stock_quantity' => 55, 'minimum_stock' => 20],
            ['supplier_id' => $sumber, 'sku' => 'TRP-2L', 'name' => 'Tropical Minyak Goreng Pouch 2L', 'price' => 34000, 'stock_quantity' => 25, 'minimum_stock' => 10],
            ['supplier_id' => $sumber, 'sku' => 'TRP-1L', 'name' => 'Tropical Minyak Goreng Botol 1L', 'price' => 18500, 'stock_quantity' => 70, 'minimum_stock' => 25],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
