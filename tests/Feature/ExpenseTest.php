<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\Expense;
use App\Models\Plot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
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
        $this->crop = Crop::factory()->for($this->plot)->create();
    }

    private function data(array $overrides = []): array
    {
        return array_merge([
            'plot_id' => $this->plot->id, 'category' => 'seed', 'amount' => 1500.5, 'spent_on' => '2026-11-20', 'description' => 'Rice seed',
        ], $overrides);
    }

    public function test_farmer_can_record_an_expense_with_and_without_a_crop(): void
    {
        $this->actingAs($this->farmer)->post('/expenses', $this->data(['crop_id' => $this->crop->id]))->assertRedirect(route('expenses.index'));
        $this->actingAs($this->farmer)->post('/expenses', $this->data(['category' => 'labor', 'amount' => 800]));

        $this->assertSame(2, $this->farmer->expenses()->count());
        $this->actingAs($this->farmer)->get('/expenses')->assertSee('2,300.50');
    }

    public function test_expense_must_use_own_plot_and_a_crop_from_that_plot(): void
    {
        $foreignPlot = Plot::factory()->create();
        $otherPlot = Plot::factory()->for($this->farmer)->create();
        $cropElsewhere = Crop::factory()->for($otherPlot)->create();

        $this->actingAs($this->farmer)->post('/expenses', $this->data(['plot_id' => $foreignPlot->id]))->assertSessionHasErrors('plot_id');
        $this->actingAs($this->farmer)->post('/expenses', $this->data(['crop_id' => $cropElsewhere->id]))->assertSessionHasErrors('crop_id');
        $this->assertSame(0, Expense::count());
    }

    public function test_expense_validation(): void
    {
        $this->actingAs($this->farmer)->post('/expenses', $this->data(['amount' => 0]))->assertSessionHasErrors('amount');
        $this->actingAs($this->farmer)->post('/expenses', $this->data(['category' => 'gold']))->assertSessionHasErrors('category');
        $this->actingAs($this->farmer)->post('/expenses', $this->data(['spent_on' => now()->addDay()->toDateString()]))->assertSessionHasErrors('spent_on');
        $this->assertSame(0, Expense::count());
    }

    public function test_filters_change_the_list_and_the_total(): void
    {
        Expense::factory()->for($this->plot)->create(['category' => 'labor', 'amount' => 500, 'spent_on' => '2026-10-05', 'description' => 'octo']);
        Expense::factory()->for($this->plot)->create(['category' => 'labor', 'amount' => 700, 'spent_on' => '2026-11-10', 'description' => 'novo']);
        Expense::factory()->for($this->plot)->create(['category' => 'seed', 'amount' => 300, 'spent_on' => '2026-11-12', 'description' => 'seedy']);

        $page = $this->actingAs($this->farmer)->get('/expenses?category=labor&from=2026-11-01&to=2026-11-30');

        $page->assertSee('novo')->assertDontSee('octo')->assertDontSee('seedy')->assertSee('700.00');
        $this->actingAs($this->farmer)->get('/expenses')->assertSee('1,500.00');
        $this->actingAs($this->farmer)->get('/expenses?category=bogus')->assertSessionHasErrors('category');
    }

    public function test_filters_never_expose_another_farmers_expenses(): void
    {
        $stranger = Plot::factory()->create();
        Expense::factory()->for($stranger)->create(['amount' => 9999, 'description' => 'secret-spend']);

        $this->actingAs($this->farmer)->get('/expenses?plot_id='.$stranger->id)->assertDontSee('secret-spend');
        $this->actingAs($this->farmer)->get('/export/expenses.csv?plot_id='.$stranger->id)->assertDontSee('secret-spend');
    }

    public function test_owner_can_edit_and_delete_but_others_cannot(): void
    {
        $expense = Expense::factory()->for($this->plot)->create(['amount' => 100]);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get("/expenses/{$expense->id}/edit")->assertForbidden();
        $this->actingAs($intruder)->delete("/expenses/{$expense->id}")->assertForbidden();

        $this->actingAs($this->farmer)->put("/expenses/{$expense->id}", $this->data(['amount' => 250]))->assertRedirect(route('expenses.index'));
        $this->assertEquals(250, $expense->fresh()->amount);

        $this->actingAs($this->farmer)->delete("/expenses/{$expense->id}");
        $this->assertModelMissing($expense);
    }

    public function test_deleting_a_crop_keeps_the_expense_on_the_plot(): void
    {
        $expense = Expense::factory()->for($this->plot)->create(['crop_id' => $this->crop->id]);

        $this->crop->delete();

        $this->assertNull($expense->fresh()->crop_id);
        $this->assertModelExists($expense);
    }

    public function test_csv_export_neutralises_spreadsheet_formulas(): void
    {
        Expense::factory()->for($this->plot)->create(['description' => '=HYPERLINK("http://evil")', 'amount' => 10]);

        $response = $this->actingAs($this->farmer)->get('/export/expenses.csv')->assertOk();

        $this->assertStringContainsString("'=HYPERLINK", $response->streamedContent());
        $this->assertStringStartsWith('text/csv', $response->headers->get('Content-Type'));
    }
}
