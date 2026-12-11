<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ProfitService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seed_creates_two_farmers_with_profit_data_and_is_repeatable(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class); // second run must not duplicate

        $this->assertSame(2, User::count());
        $rahim = User::where('email', 'rahim@farmledger.test')->firstOrFail();
        $this->assertSame(2, $rahim->plots()->count());
        $this->assertSame(3, $rahim->crops()->count());

        $totals = app(ProfitService::class)->forUser($rahim);
        $this->assertGreaterThan(0, $totals['income']);
        $this->assertSame($totals['income'] - $totals['expenses'], $totals['profit']);

        $this->post('/login', ['email' => 'rahim@farmledger.test', 'password' => 'password'])->assertRedirect();
    }
}
