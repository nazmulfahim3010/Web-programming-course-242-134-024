<?php

namespace Database\Factories;

use App\Models\Crop;
use App\Models\Harvest;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Harvest> */
class HarvestFactory extends Factory
{
    public function definition(): array
    {
        return [
            // plot and owner always follow the crop
            'crop_id' => Crop::factory(),
            'plot_id' => fn (array $attrs) => Crop::find($attrs['crop_id'])->plot_id,
            'user_id' => fn (array $attrs) => Crop::find($attrs['crop_id'])->user_id,
            'quantity' => fake()->randomFloat(2, 20, 800),
            'unit' => 'kg',
            'price_per_unit' => fake()->randomFloat(2, 15, 90),
            'buyer_name' => fake()->name(),
            'harvested_on' => fake()->dateTimeBetween('-1 month', 'now'),
            'notes' => null,
        ];
    }
}
