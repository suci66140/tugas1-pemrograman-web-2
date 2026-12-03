<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BrandFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company() . ' Cosmetics',
            'code' => strtoupper(fake()->unique()->bothify('BRD-###')),
            'country' => fake()->country(),
            'is_active' => true,
        ];
    }
}