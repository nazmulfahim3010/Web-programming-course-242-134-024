<?php

namespace Database\Seeders;

use App\Models\Crop;
use App\Models\Expense;
use App\Models\Harvest;
use App\Models\Plot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data for presentations: two farmers, so you can also show that records are private.
 * Login: rahim@farmledger.test / password   (second farmer: karim@farmledger.test / password)
 * Safe to run more than once: it skips farmers that already exist.
 */
class DemoFarmSeeder extends Seeder
{
    public function run(): void
    {
        $this->rahim();
        $this->karim();
    }

    private function farmer(string $name, string $email): ?User
    {
        if (User::where('email', $email)->exists()) {
            return null;
        }

        return User::create(['name' => $name, 'email' => $email, 'password' => Hash::make('password')]);
    }

    private function rahim(): void
    {
        if (! $user = $this->farmer('Rahim Uddin', 'rahim@farmledger.test')) {
            return;
        }
        $year = now()->year;

        $north = Plot::create(['user_id' => $user->id, 'name' => 'North field', 'area' => 120, 'area_unit' => 'decimal',
            'location' => 'Bogura', 'soil_type' => 'Loam']);
        $river = Plot::create(['user_id' => $user->id, 'name' => 'River side', 'area' => 2.5, 'area_unit' => 'bigha',
            'location' => 'Bogura', 'soil_type' => 'Silt', 'notes' => 'Floods in monsoon']);

        $rice = $this->crop($user, $north, 'Rice', 'BRRI dhan-29', "Boro $year", now()->subMonths(5), 'harvested');
        $potato = $this->crop($user, $river, 'Potato', 'Diamant', "Rabi $year", now()->subMonths(3), 'harvested');
        $tomato = $this->crop($user, $river, 'Tomato', null, "Rabi $year", now()->subWeeks(6), 'growing');

        foreach ([
            [$north, $rice, 'seed', 'Rice seedlings', 3500, 150],
            [$north, $rice, 'fertilizer', 'Urea and TSP', 6200, 140],
            [$north, $rice, 'labor', 'Transplanting labour', 9000, 138],
            [$north, $rice, 'irrigation', 'Pump diesel', 4800, 100],
            [$north, null, 'machinery', 'Power tiller hire', 3000, 155],
            [$river, $potato, 'seed', 'Seed potato 200 kg', 8000, 90],
            [$river, $potato, 'pesticide', 'Blight spray', 1800, 60],
            [$river, $potato, 'labor', 'Weeding', 3200, 55],
            [$river, $tomato, 'seed', 'Tomato seedlings', 1500, 42],
            [$river, $tomato, 'fertilizer', 'Compost', 2500, 35],
            [$river, $tomato, 'transport', 'Van to market', 700, 5],
        ] as [$plot, $crop, $cat, $desc, $amount, $daysAgo]) {
            Expense::create(['user_id' => $user->id, 'plot_id' => $plot->id, 'crop_id' => $crop?->id,
                'category' => $cat, 'description' => $desc, 'amount' => $amount, 'spent_on' => now()->subDays($daysAgo)]);
        }

        foreach ([
            [$rice, 1800, 'kg', 32, 'Bogura rice mill', 20],
            [$rice, 1400, 'kg', 34, 'Local trader', 12],
            [$potato, 1500, 'kg', 24, 'Hili cold storage', 25],
            [$potato, 900, 'kg', 28, 'Market buyer', 15],
            [$tomato, 60, 'kg', 55, 'Market buyer', 4],
        ] as [$crop, $qty, $unit, $price, $buyer, $daysAgo]) {
            Harvest::create(['user_id' => $user->id, 'plot_id' => $crop->plot_id, 'crop_id' => $crop->id,
                'quantity' => $qty, 'unit' => $unit, 'price_per_unit' => $price, 'buyer_name' => $buyer,
                'harvested_on' => now()->subDays($daysAgo)]);
        }
    }

    private function karim(): void
    {
        if (! $user = $this->farmer('Karim Hossain', 'karim@farmledger.test')) {
            return;
        }

        $plot = Plot::create(['user_id' => $user->id, 'name' => 'Home garden', 'area' => 30, 'area_unit' => 'decimal',
            'location' => 'Rajshahi', 'soil_type' => 'Sandy']);
        $crop = $this->crop($user, $plot, 'Mustard', null, 'Rabi '.now()->year, now()->subMonths(2), 'growing');
        Expense::create(['user_id' => $user->id, 'plot_id' => $plot->id, 'crop_id' => $crop->id, 'category' => 'seed',
            'description' => 'Mustard seed', 'amount' => 900, 'spent_on' => now()->subDays(60)]);
    }

    private function crop(User $user, Plot $plot, string $name, ?string $variety, string $season, $planted, string $status): Crop
    {
        return Crop::create(['user_id' => $user->id, 'plot_id' => $plot->id, 'name' => $name, 'variety' => $variety,
            'season' => $season, 'planted_on' => $planted, 'expected_harvest_on' => (clone $planted)->addMonths(4),
            'status' => $status]);
    }
}
