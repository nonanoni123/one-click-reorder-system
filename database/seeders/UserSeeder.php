<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        User::insert([
            [
                'name' => 'Pemilik Toko',
                'email' => 'owner@retail.com',
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'owner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Icha Hairunisa',
                'email' => 'icha@retail.com',
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Staf Gudang',
                'email' => 'gudang@retail.com',
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'warehouse',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Staf Penjualan',
                'email' => 'sales@retail.com',
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'sales',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
