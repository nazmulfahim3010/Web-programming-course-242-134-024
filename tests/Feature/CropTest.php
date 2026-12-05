<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\Plot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CropTest extends TestCase
{
    use RefreshDatabase;

    private User $farmer;
    private Plot $plot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->farmer = User::factory()->create();
        $this->plot = Plot::factory()->for($this->farmer)->create();
    }

    private function data(array $overrides = []): array
    {
        return array_merge([
            'plot_id' => $this->plot->id, 'name' => 'Rice', 'season' => 'Aman 2026', 'planted_on' => '2026-10-01',
            'expected_harvest_on' => '2027-02-01', 'status' => 'growing',
        ], $overrides);
    }

    public function test_farmer_can_add_a_crop_to_own_plot(): void
    {
        $this->actingAs($this->farmer)->post('/crops', $this->data())->assertRedirect(route('crops.index'));

        $this->assertDatabaseHas('crops', ['user_id' => $this->farmer->id, 'plot_id' => $this->plot->id, 'name' => 'Rice']);
        $this->actingAs($this->farmer)->get('/crops')->assertSee('Rice')->assertSee('Aman 2026');
    }

    public function test_crop_cannot_be_added_to_another_farmers_plot(): void
    {
        $foreignPlot = Plot::factory()->create();

        $this->actingAs($this->farmer)->post('/crops', $this->data(['plot_id' => $foreignPlot->id]))->assertSessionHasErrors('plot_id');
        $this->assertSame(0, Crop::count());
    }

    public function test_crop_validation(): void
    {
        $this->actingAs($this->farmer)->post('/crops', $this->data(['planted_on' => now()->addDay()->toDateString()]))->assertSessionHasErrors('planted_on');
        $this->actingAs($this->farmer)->post('/crops', $this->data(['expected_harvest_on' => '2026-01-01']))->assertSessionHasErrors('expected_harvest_on');
        $this->actingAs($this->farmer)->post('/crops', $this->data(['status' => 'dead']))->assertSessionHasErrors('status');
        $this->actingAs($this->farmer)->post('/crops', $this->data(['name' => '', 'season' => '']))->assertSessionHasErrors(['name', 'season']);
    }

    public function test_adding_a_crop_without_plots_redirects_to_create_a_plot(): void
    {
        $this->actingAs(User::factory()->create())->get('/crops/create')->assertRedirect(route('plots.create'));
    }

    public function test_owner_can_update_and_delete_a_crop(): void
    {
        $crop = Crop::factory()->for($this->plot)->create(['name' => 'Old']);

        $this->actingAs($this->farmer)->put("/crops/{$crop->id}", $this->data(['name' => 'New', 'status' => 'harvested']))
            ->assertRedirect(route('crops.show', $crop));
        $this->assertSame('harvested', $crop->fresh()->status);

        $this->actingAs($this->farmer)->delete("/crops/{$crop->id}");
        $this->assertModelMissing($crop);
    }

    public function test_other_farmers_cannot_touch_a_crop(): void
    {
        $crop = Crop::factory()->for($this->plot)->create(['name' => 'Mine']);
        $intruder = User::factory()->create();
        $theirPlot = Plot::factory()->for($intruder)->create();

        $this->actingAs($intruder)->get("/crops/{$crop->id}")->assertForbidden();
        $this->actingAs($intruder)->put("/crops/{$crop->id}", $this->data(['plot_id' => $theirPlot->id, 'name' => 'Hacked']))->assertForbidden();
        $this->actingAs($intruder)->delete("/crops/{$crop->id}")->assertForbidden();

        $this->assertSame('Mine', $crop->fresh()->name);
    }
}
