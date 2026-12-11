<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\Expense;
use App\Models\Harvest;
use App\Models\Plot;
use App\Models\User;
use App\Services\ProfitService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HarvestProfitTest extends TestCase
{
    use RefreshDatabase;

    private User $farmer;
    private Plot $plot;
    private Crop $crop;

    protected function setUp(): void
    {
        parent::setUp();
        $this->farmer = User::factory()->create();
        $this->plot = Plot::factory()->for($this->farmer)->create();
        $this->crop = Crop::factory()->for($this->plot)->create(['name' => 'Tomato', 'season' => 'Rabi 2026']);
    }

    private function data(array $overrides = []): array
    {
        return array_merge([
            'crop_id' => $this->crop->id, 'quantity' => 100, 'unit' => 'kg', 'price_per_unit' => 32.5,
            'buyer_name' => 'Hasan', 'harvested_on' => '2026-12-01',
        ], $overrides);
    }

    public function test_recording_a_harvest_sets_plot_from_the_crop_and_can_mark_it_harvested(): void
    {
        $this->actingAs($this->farmer)->post('/harvests', $this->data(['mark_harvested' => 1]))->assertRedirect(route('harvests.index'));

        $harvest = Harvest::first();
        $this->assertSame($this->plot->id, $harvest->plot_id);
        $this->assertSame($this->farmer->id, $harvest->user_id);
        $this->assertSame('3250.00', $harvest->total());
        $this->assertSame('harvested', $this->crop->fresh()->status);
        $this->actingAs($this->farmer)->get('/harvests')->assertSee('3,250.00');
    }

    public function test_harvest_validation(): void
    {
        $foreignCrop = Crop::factory()->create();

        $this->actingAs($this->farmer)->post('/harvests', $this->data(['crop_id' => $foreignCrop->id]))->assertSessionHasErrors('crop_id');
        $this->actingAs($this->farmer)->post('/harvests', $this->data(['quantity' => 0]))->assertSessionHasErrors('quantity');
        $this->actingAs($this->farmer)->post('/harvests', $this->data(['price_per_unit' => -1]))->assertSessionHasErrors('price_per_unit');
        $this->actingAs($this->farmer)->post('/harvests', $this->data(['unit' => 'bag']))->assertSessionHasErrors('unit');
        $this->actingAs($this->farmer)->post('/harvests', $this->data(['harvested_on' => now()->addDay()->toDateString()]))->assertSessionHasErrors('harvested_on');
        $this->assertSame(0, Harvest::count());
    }

    public function test_only_the_owner_can_edit_or_delete_a_harvest(): void
    {
        $harvest = Harvest::factory()->for($this->crop)->create(['quantity' => 10, 'price_per_unit' => 10]);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get("/harvests/{$harvest->id}/edit")->assertForbidden();
        $this->actingAs($intruder)->delete("/harvests/{$harvest->id}")->assertForbidden();

        $this->actingAs($this->farmer)->put("/harvests/{$harvest->id}", $this->data(['quantity' => 20]))->assertRedirect(route('harvests.index'));
        $this->assertEquals(20, $harvest->fresh()->quantity);

        $this->actingAs($this->farmer)->delete("/harvests/{$harvest->id}");
        $this->assertModelMissing($harvest);
    }

    public function test_profit_service_totals_for_crop_plot_and_farm(): void
    {
        $second = Crop::factory()->for($this->plot)->create(['name' => 'Wheat', 'season' => 'Aman 2026']);
        Harvest::factory()->for($this->crop)->create(['quantity' => 100, 'price_per_unit' => 30]);
        Harvest::factory()->for($second)->create(['quantity' => 10, 'price_per_unit' => 100]);
        Expense::factory()->for($this->plot)->create(['crop_id' => $this->crop->id, 'amount' => 1000]);
        Expense::factory()->for($this->plot)->create(['amount' => 500]);
        // another farmer's money must never leak in
        Harvest::factory()->for(Crop::factory()->create())->create(['quantity' => 999, 'price_per_unit' => 999]);

        $profit = app(ProfitService::class);

        $this->assertEquals(['income' => 3000, 'expenses' => 1000, 'profit' => 2000], $profit->forCrop($this->crop));
        $this->assertEquals(['income' => 4000, 'expenses' => 1500, 'profit' => 2500], $profit->forPlot($this->plot));
        $this->assertEquals(['income' => 4000, 'expenses' => 1500, 'profit' => 2500], $profit->forUser($this->farmer));
        $this->assertSame(['Aman 2026'], array_unique(array_map(fn ($r) => $r['crop']->season, $profit->byCrop($this->farmer, 'Aman 2026'))));
    }

    public function test_profit_can_be_a_loss(): void
    {
        Expense::factory()->for($this->plot)->create(['amount' => 800]);

        $this->assertEquals(-800, app(ProfitService::class)->forUser($this->farmer)['profit']);
        $this->actingAs($this->farmer)->get('/dashboard')->assertSee('Net loss');
    }

    public function test_monthly_and_category_breakdowns(): void
    {
        Expense::factory()->for($this->plot)->create(['category' => 'seed', 'amount' => 200, 'spent_on' => now()->toDateString()]);
        Expense::factory()->for($this->plot)->create(['category' => 'seed', 'amount' => 300, 'spent_on' => now()->toDateString()]);
        Expense::factory()->for($this->plot)->create(['category' => 'labor', 'amount' => 100, 'spent_on' => now()->toDateString()]);
        Harvest::factory()->for($this->crop)->create(['quantity' => 10, 'price_per_unit' => 10, 'harvested_on' => now()->toDateString()]);

        $profit = app(ProfitService::class);

        $this->assertSame(['Seed' => 500.0, 'Labor' => 100.0], $profit->expensesByCategory($this->farmer));

        $months = $profit->monthly($this->farmer, 3);
        $this->assertCount(3, $months);
        $this->assertSame(['income' => 100.0, 'expenses' => 600.0], array_intersect_key(end($months), ['income' => 1, 'expenses' => 1]));
    }

    public function test_season_report_filters_by_season_and_rejects_unknown_ones(): void
    {
        Crop::factory()->for($this->plot)->create(['name' => 'Wheat', 'season' => 'Aman 2026']);

        $this->actingAs($this->farmer)->get('/reports/season')->assertOk()->assertSee('Tomato')->assertSee('Wheat');
        $this->actingAs($this->farmer)->get('/reports/season?season='.urlencode('Aman 2026'))->assertSee('Wheat')->assertDontSee('Tomato');
        $this->actingAs($this->farmer)->get('/reports/season?season=Nope')->assertNotFound();
    }

    public function test_harvest_and_report_csv_exports_contain_only_own_rows(): void
    {
        Harvest::factory()->for($this->crop)->create(['quantity' => 10, 'price_per_unit' => 10, 'buyer_name' => 'MyBuyer']);
        Harvest::factory()->for(Crop::factory()->create())->create(['buyer_name' => 'StrangerBuyer']);

        $harvests = $this->actingAs($this->farmer)->get('/export/harvests.csv')->streamedContent();
        $this->assertStringContainsString('MyBuyer', $harvests);
        $this->assertStringNotContainsString('StrangerBuyer', $harvests);

        $report = $this->actingAs($this->farmer)->get('/export/season-report.csv')->streamedContent();
        $this->assertStringContainsString('Tomato', $report);
        $this->actingAs($this->farmer)->get('/export/season-report.csv?season=Nope')->assertNotFound();
    }
}
