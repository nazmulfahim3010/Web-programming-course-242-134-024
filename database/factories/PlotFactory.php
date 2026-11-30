<?php

namespace Database\Factories;

use App\Models\Plot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Plot> */
class PlotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->words(2, true).' field',
            'area' => fake()->randomFloat(2, 5, 200),
            'area_unit' => fake()->randomElement(array_keys(Plot::AREA_UNITS)),
            'location' => fake()->city(),
            'soil_type' => fake()->randomElement(Plot::SOIL_TYPES),
            'notes' => null,
        ];
    }
}
