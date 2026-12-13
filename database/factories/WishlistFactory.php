<?php

namespace Database\Factories;

use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wishlist>
 */
class WishlistFactory extends Factory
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
            'type' => 'Full Bottle',
            'priority' => 'Medium',
            'status' => 'Wishlist',
            'estimated_price' => 1500000,
            'blind_buy_risk' => 'Moderate',
        ];
    }
}
