<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test Farmer',
            'email' => 'farmer@example.com',
            'phone' => '01712345678',
            'role' => 'farmer',
            'division' => 'Dhaka',
            'district' => 'Gazipur',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], $overrides);
    }

    public function test_tc01_register_as_farmer_redirects_to_farmer_dashboard(): void
    {
        $this->post('/register', $this->payload())->assertRedirect(route('farmer.dashboard'));

        $user = User::where('email', 'farmer@example.com')->first();
        $this->assertSame('farmer', $user->role);
        $this->assertNotSame('password123', $user->password); // stored hashed
        $this->assertAuthenticatedAs($user);
    }

    public function test_tc02_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'farmer@example.com']);

        $this->post('/register', $this->payload())->assertSessionHasErrors('email');
        $this->assertSame(1, User::count());
    }

    public function test_admin_role_cannot_be_registered_publicly(): void
    {
        $this->post('/register', $this->payload(['role' => 'admin']))->assertSessionHasErrors('role');
        $this->assertSame(0, User::where('role', 'admin')->count());
    }

    public function test_tc03_wrong_password_fails(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_redirects_to_role_dashboard(): void
    {
        $buyer = User::factory()->buyer()->create();

        $this->post('/login', ['email' => $buyer->email, 'password' => 'password'])
            ->assertRedirect(route('buyer.dashboard'));
    }

    public function test_tc04_deactivated_user_cannot_log_in(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_deactivated_user_with_open_session_is_logged_out(): void
    {
        $user = User::factory()->farmer()->create(['is_active' => false]);

        $this->actingAs($user)->get('/farmer/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_logout_ends_session(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_password_reset_link_is_sent_without_revealing_account_existence(): void
    {
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('success');
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('success');
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'wrong', 'password' => 'newpassword1', 'password_confirmation' => 'newpassword1',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'password', 'password' => 'newpassword1', 'password_confirmation' => 'newpassword1',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(\Hash::check('newpassword1', $user->fresh()->password));
    }
}
