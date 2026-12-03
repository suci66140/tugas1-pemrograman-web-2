<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CosmeticItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Brand::factory(5)->create();
        CosmeticItem::factory(20)->create();
    }
}