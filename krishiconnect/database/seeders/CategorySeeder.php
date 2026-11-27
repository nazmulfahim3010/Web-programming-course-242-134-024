<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Vegetables' => 'Fresh seasonal vegetables',
            'Fruits' => 'Mangoes, bananas, litchi and other fruits',
            'Grains and Rice' => 'Paddy, rice, wheat and maize',
            'Pulses' => 'Lentils, chickpeas, mung beans',
            'Spices' => 'Chilli, turmeric, onion, garlic, ginger',
            'Fish' => 'Freshwater and cultured fish',
            'Dairy' => 'Milk, ghee and dairy products',
            'Poultry' => 'Eggs and poultry',
        ];

        foreach ($categories as $name => $description) {
            Category::firstOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}
