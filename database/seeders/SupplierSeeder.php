<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::insert([
            [
                'name' => 'PT Indofood CBP',
                'whatsapp_number' => '628111234567',
                'address' => 'Jl. Jend. Sudirman Kav. 76-78, Jakarta Selatan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PT SMART Tbk',
                'whatsapp_number' => '628129876543',
                'address' => 'Jl. MH Thamrin No. 51, Jakarta Pusat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CV Sumber Pangan Lokal',
                'whatsapp_number' => '6285233445566',
                'address' => 'Jl. Raya Pamekasan No. 12, Pamekasan, Madura',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
