<?php

namespace Database\Factories;

use App\Models\TopTenItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TopTenItem>
 */
class TopTenItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rank' => fake()->numberBetween(1, 10),
            'perfume_id' => null,
            'notes' => fake()->sentence(),
        ];
    }
}
