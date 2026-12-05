<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::inRandomOrder()->first()->id ?? Supplier::factory(),
            'po_number' => 'PO-' . fake()->unique()->numberBetween(1000, 9999),
            'order_date' => fake()->date(),
            'item_name' => fake()->words(2, true),
            'quantity' => fake()->numberBetween(10, 100),
            'total_amount' => fake()->numberBetween(500000, 10000000),
            'status' => fake()->randomElement(['Pending', 'Approved', 'Completed']),
        ];
    }
}