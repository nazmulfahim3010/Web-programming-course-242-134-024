<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\Plot;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Expense> */
class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'plot_id' => Plot::factory(),
            'user_id' => fn (array $attrs) => Plot::find($attrs['plot_id'])->user_id,
            'crop_id' => null,
            'category' => fake()->randomElement(array_keys(Expense::CATEGORIES)),
            'description' => fake()->sentence(3),
            'amount' => fake()->randomFloat(2, 100, 8000),
            'spent_on' => fake()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
