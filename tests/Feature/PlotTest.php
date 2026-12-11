<?php

namespace Tests\Feature;

use App\Models\Plot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlotTest extends TestCase
{
    use RefreshDatabase;

    private User $farmer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->farmer = User::factory()->create();
    }

    private function data(array $overrides = []): array
    {
        return array_merge(['name' => 'North field', 'area' => 12.5, 'area_unit' => 'bigha', 'soil_type' => 'Loam', 'location' => 'Rajshahi'], $overrides);
    }

    public function test_farmer_can_create_and_see_a_plot(): void
    {
        $this->actingAs($this->farmer)->post('/plots', $this->data())->assertRedirect(route('plots.index'));

        $this->assertDatabaseHas('plots', ['user_id' => $this->farmer->id, 'name' => 'North field']);
        $this->actingAs($this->farmer)->get('/plots')->assertSee('North field')->assertSee('12.5 Bigha');
    }

    public function test_plot_validation(): void
    {
        $this->actingAs($this->farmer)->post('/plots', $this->data(['area' => -1]))->assertSessionHasErrors('area');
        $this->actingAs($this->farmer)->post('/plots', $this->data(['area_unit' => 'mile']))->assertSessionHasErrors('area_unit');
        $this->actingAs($this->farmer)->post('/plots', $this->data(['name' => '']))->assertSessionHasErrors('name');
        $this->assertSame(0, Plot::count());
    }

    public function test_plot_names_are_unique_per_farmer_only(): void
    {
        Plot::factory()->for($this->farmer)->create(['name' => 'North field']);

        $this->actingAs($this->farmer)->post('/plots', $this->data())->assertSessionHasErrors('name');

        $other = User::factory()->create();
        $this->actingAs($other)->post('/plots', $this->data())->assertSessionHasNoErrors();
        $this->assertSame(2, Plot::count());
    }

    public function test_owner_can_update_and_delete(): void
    {
        $plot = Plot::factory()->for($this->farmer)->create(['name' => 'Old']);

        $this->actingAs($this->farmer)->put("/plots/{$plot->id}", $this->data(['name' => 'New']))
            ->assertRedirect(route('plots.show', $plot));
        $this->assertSame('New', $plot->fresh()->name);

        $this->actingAs($this->farmer)->delete("/plots/{$plot->id}")->assertRedirect(route('plots.index'));
        $this->assertModelMissing($plot);
    }

    public function test_other_farmers_cannot_view_edit_or_delete_a_plot(): void
    {
        $plot = Plot::factory()->for($this->farmer)->create(['name' => 'Private']);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get("/plots/{$plot->id}")->assertForbidden();
        $this->actingAs($intruder)->get("/plots/{$plot->id}/edit")->assertForbidden();
        $this->actingAs($intruder)->put("/plots/{$plot->id}", $this->data(['name' => 'Hacked']))->assertForbidden();
        $this->actingAs($intruder)->delete("/plots/{$plot->id}")->assertForbidden();

        $this->assertSame('Private', $plot->fresh()->name);
        $this->actingAs($intruder)->get('/plots')->assertDontSee('Private');
    }

    public function test_plot_name_is_escaped_in_html(): void
    {
        $plot = Plot::factory()->for($this->farmer)->create(['name' => '<script>alert(1)</script>']);

        $this->actingAs($this->farmer)->get("/plots/{$plot->id}")
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_deleting_a_plot_removes_its_crops_expenses_and_harvests(): void
    {
        $plot = Plot::factory()->for($this->farmer)->create();
        $crop = \App\Models\Crop::factory()->for($plot)->create();
        \App\Models\Expense::factory()->for($plot)->create();
        \App\Models\Harvest::factory()->for($crop)->create();

        $this->actingAs($this->farmer)->delete("/plots/{$plot->id}");

        $this->assertSame(0, \App\Models\Crop::count() + \App\Models\Expense::count() + \App\Models\Harvest::count());
    }
}
