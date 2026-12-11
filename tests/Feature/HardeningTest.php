<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Crop;
use App\Models\Expense;
use App\Models\Harvest;
use App\Models\Plot;
use App\Models\User;
use App\Services\ProfitService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_responses_carry_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_login_is_rate_limited(): void
    {
        User::factory()->create(['email' => 'a@example.com']);

        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => 'a@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        }

        // the 11th attempt in a minute is refused, even with the right password
        $this->post('/login', ['email' => 'a@example.com', 'password' => 'password'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_moving_a_crop_to_another_plot_moves_its_sales_and_expenses(): void
    {
        $farmer = User::factory()->create();
        $oldPlot = Plot::factory()->for($farmer)->create();
        $newPlot = Plot::factory()->for($farmer)->create();
        $crop = Crop::factory()->for($oldPlot)->create();
        $harvest = Harvest::factory()->for($crop)->create(['quantity' => 10, 'price_per_unit' => 10]);
        $expense = Expense::factory()->for($oldPlot)->create(['crop_id' => $crop->id, 'amount' => 40]);
        $generalExpense = Expense::factory()->for($oldPlot)->create(['amount' => 25]);

        $this->actingAs($farmer)->put("/crops/{$crop->id}", [
            'plot_id' => $newPlot->id, 'name' => $crop->name, 'season' => $crop->season,
            'planted_on' => $crop->planted_on->toDateString(), 'status' => 'growing',
        ])->assertRedirect();

        $this->assertSame($newPlot->id, $harvest->fresh()->plot_id);
        $this->assertSame($newPlot->id, $expense->fresh()->plot_id);
        $this->assertSame($oldPlot->id, $generalExpense->fresh()->plot_id); // plot-level cost stays

        $profit = app(ProfitService::class);
        $this->assertEquals(['income' => 100, 'expenses' => 40, 'profit' => 60], $profit->forPlot($newPlot));
        $this->assertEquals(['income' => 0, 'expenses' => 25, 'profit' => -25], $profit->forPlot($oldPlot));
    }

    public function test_updating_a_crop_without_changing_its_plot_leaves_records_alone(): void
    {
        $farmer = User::factory()->create();
        $plot = Plot::factory()->for($farmer)->create();
        $crop = Crop::factory()->for($plot)->create();
        $expense = Expense::factory()->for($plot)->create(['crop_id' => $crop->id]);

        $this->actingAs($farmer)->put("/crops/{$crop->id}", [
            'plot_id' => $plot->id, 'name' => 'Renamed', 'season' => $crop->season,
            'planted_on' => $crop->planted_on->toDateString(), 'status' => 'failed',
        ]);

        $this->assertSame('Renamed', $crop->fresh()->name);
        $this->assertSame($plot->id, $expense->fresh()->plot_id);
    }

    public function test_a_farmer_cannot_move_a_crop_onto_someone_elses_plot(): void
    {
        $farmer = User::factory()->create();
        $crop = Crop::factory()->for(Plot::factory()->for($farmer)->create())->create();
        $foreignPlot = Plot::factory()->create();

        $this->actingAs($farmer)->put("/crops/{$crop->id}", [
            'plot_id' => $foreignPlot->id, 'name' => $crop->name, 'season' => $crop->season,
            'planted_on' => $crop->planted_on->toDateString(), 'status' => 'growing',
        ])->assertSessionHasErrors('plot_id');

        $this->assertNotSame($foreignPlot->id, $crop->fresh()->plot_id);
    }

    public function test_tokens_page_shows_the_plain_token_only_once_and_scopes_revoking(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)->post('/tokens', ['name' => 'Claude'])->assertRedirect(route('tokens.index'));
        $this->actingAs($owner)->get('/tokens')->assertSee('flk_')->assertSee('Copy your new token now');
        $this->actingAs($owner)->get('/tokens')->assertDontSee('flk_');

        $token = $owner->apiTokens()->first();
        $this->actingAs($other)->delete("/tokens/{$token->id}")->assertNotFound();
        $this->assertModelExists($token);

        $this->actingAs($owner)->delete("/tokens/{$token->id}")->assertRedirect(route('tokens.index'));
        $this->assertModelMissing($token);
    }

    public function test_a_revoked_token_stops_working_on_the_mcp_endpoint(): void
    {
        $owner = User::factory()->create();
        [$token, $plain] = ApiToken::issue($owner, 'temp');
        $call = fn () => $this->postJson('/mcp/farmledger', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'], [
            'Accept' => 'application/json, text/event-stream', 'Authorization' => 'Bearer '.$plain,
        ]);

        $call()->assertOk();
        $token->delete();
        $call()->assertUnauthorized();
    }

    public function test_token_limit_per_farmer(): void
    {
        $owner = User::factory()->create();
        ApiToken::factory()->count(10)->for($owner)->create();

        $this->actingAs($owner)->post('/tokens', ['name' => 'one too many'])->assertSessionHasErrors('name');
        $this->assertSame(10, $owner->apiTokens()->count());
    }
}
