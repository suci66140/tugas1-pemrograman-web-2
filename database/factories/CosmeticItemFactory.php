<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;

class CosmeticItemFactory extends Factory
{
    public function definition(): array
    {
        $shades = ['Rose Velvet', 'Peach Glow', 'Berry Kiss', 'Nude Silk', 'Coral Dew'];

        return [
            'brand_id' => Brand::inRandomOrder()->first()?->id ?? Brand::factory(),
            'sku' => strtoupper(fake()->unique()->bothify('CSM-####')),
            'name' => fake()->randomElement(['Lip Tint', 'Cushion', 'Blush On', 'Serum', 'Mascara']) . ' ' . fake()->word(),
            'shade_or_variant' => fake()->randomElement($shades),
            'price' => fake()->numberBetween(25000, 350000),
            'stock' => fake()->numberBetween(5, 150),
            'expired_at' => fake()->dateTimeBetween('+6 months', '+2 years')->format('Y-m-d'),
        ];
    }
}