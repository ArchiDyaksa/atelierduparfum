<?php

namespace Database\Factories;

use App\Models\Perfume;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Perfume>
 */
class PerfumeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'brand' => fake()->company(),
            'concentration' => 'Eau de Parfum',
            'category' => 'Daily Driver',
            'size_ml' => 100,
            'remaining_ml' => 100,
            'season' => 'All Season',
            'rating' => 4.5,
        ];
    }
}
