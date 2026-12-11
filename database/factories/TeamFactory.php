<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Team>
 */

class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'players' => json_encode([fake()->name(), fake()->name(), fake()->name(), fake()->name(), fake()->name()]),
            'points' => fake()->randomNumber(),
            'wins' => fake()->randomNumber(),
        ];
    }
}
