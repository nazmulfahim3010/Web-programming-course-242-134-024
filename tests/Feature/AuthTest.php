<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function registration(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Rahim Uddin', 'email' => 'rahim@example.com', 'farm_name' => 'Green Acres',
            'phone' => '01712345678', 'password' => 'password123', 'password_confirmation' => 'password123',
        ], $overrides);
    }

    public function test_public_pages_render_for_guests(): void
    {
        $this->get('/')->assertOk()->assertSee('FarmLedger');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_farmer_can_register_and_is_logged_in(): void
    {
        $this->post('/register', $this->registration())->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $user = User::where('email', 'rahim@example.com')->first();
        $this->assertSame('Green Acres', $user->farm_name);
        $this->assertNotSame('password123', $user->password); // stored hashed
    }

    public function test_registration_validates_input(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', $this->registration(['email' => 'taken@example.com']))->assertSessionHasErrors('email');
        $this->post('/register', $this->registration(['phone' => '12345']))->assertSessionHasErrors('phone');
        $this->post('/register', $this->registration(['password' => 'short', 'password_confirmation' => 'short']))->assertSessionHasErrors('password');
        $this->post('/register', $this->registration(['password_confirmation' => 'different123']))->assertSessionHasErrors('password');
        $this->post('/register', $this->registration(['name' => '']))->assertSessionHasErrors('name');

        $this->assertGuest();
    }

    public function test_login_with_correct_and_wrong_password(): void
    {
        $user = User::factory()->create(['email' => 'a@example.com']);

        $this->post('/login', ['email' => 'a@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'a@example.com', 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_guests_are_redirected_to_login_from_private_pages(): void
    {
        foreach (['/dashboard', '/plots', '/crops', '/expenses', '/harvests', '/reports/season', '/tokens', '/export/expenses.csv'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_logged_in_users_are_redirected_away_from_login_and_register(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard'));
        $this->actingAs($user)->get('/register')->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_renders_for_a_new_farmer(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()->assertSee('Dashboard');
    }
}
