<?php

namespace Database\Factories;

use App\Models\Crop;
use App\Models\Plot;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Crop> */
class CropFactory extends Factory
{
    public function definition(): array
    {
        $planted = fake()->dateTimeBetween('-3 months', '-1 week');

        return [
            // user_id is taken from the plot so a crop always belongs to the plot owner
            'plot_id' => Plot::factory(),
            'user_id' => fn (array $attrs) => Plot::find($attrs['plot_id'])->user_id,
            'name' => fake()->randomElement(['Rice', 'Potato', 'Tomato', 'Jute', 'Wheat', 'Mustard', 'Onion']),
            'variety' => null,
            'season' => 'Aman '.$planted->format('Y'),
            'planted_on' => $planted,
            'expected_harvest_on' => (clone $planted)->modify('+4 months'),
            'status' => 'growing',
            'notes' => null,
        ];
    }
}
