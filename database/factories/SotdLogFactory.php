<?php

namespace Database\Factories;

use App\Models\SotdLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SotdLog>
 */
class SotdLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'perfume_name' => fake()->words(2, true),
            'brand' => fake()->company(),
            'is_layering' => false,
            'date' => now()->toDateString(),
            'sprays' => 4,
            'compliments_count' => 0,
        ];
    }
}
