<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Biarkan kode Product dari Tugas 1 Anda tetap di sini, contoh:
        \App\Models\Product::factory(100)->create();

        // Tambahkan 2 baris baru ini di bawahnya:
        \App\Models\Supplier::factory(10)->create();
        \App\Models\PurchaseOrder::factory(20)->create();
    }
}