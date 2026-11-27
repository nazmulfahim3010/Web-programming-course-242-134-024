<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tc05_buyer_cannot_open_farmer_pages(): void
    {
        $buyer = User::factory()->buyer()->create();

        foreach (['/farmer/dashboard', '/farmer/listings', '/farmer/listings/create', '/farmer/requests'] as $url) {
            $this->actingAs($buyer)->get($url)->assertForbidden();
        }
    }

    public function test_farmer_cannot_open_buyer_or_admin_pages(): void
    {
        $farmer = User::factory()->farmer()->create();

        foreach (['/buyer/dashboard', '/buyer/requests', '/admin/dashboard', '/admin/users', '/admin/categories', '/admin/reports'] as $url) {
            $this->actingAs($farmer)->get($url)->assertForbidden();
        }
    }

    public function test_buyer_cannot_open_admin_pages(): void
    {
        $this->actingAs(User::factory()->buyer()->create())->get('/admin/dashboard')->assertForbidden();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['/farmer/dashboard', '/buyer/dashboard', '/admin/dashboard', '/profile', '/notifications'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_every_role_dashboard_renders(): void
    {
        $this->actingAs(User::factory()->farmer()->create())->get('/farmer/dashboard')->assertOk()->assertSee('Add New Product');
        $this->actingAs(User::factory()->buyer()->create())->get('/buyer/dashboard')->assertOk()->assertSee('Browse products');
        $this->actingAs(User::factory()->admin()->create())->get('/admin/dashboard')->assertOk()->assertSee('Open reports');
    }

    public function test_public_pages_render_for_guests(): void
    {
        $this->get('/')->assertOk()->assertSee('KrishiConnect');
        $this->get('/products')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_tc18_category_in_use_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $farmer = User::factory()->farmer()->create();
        $cat = Category::create(['name' => 'Fish']);
        Listing::create([
            'user_id' => $farmer->id, 'category_id' => $cat->id, 'title' => 'Rui', 'description' => 'x',
            'quantity' => 5, 'unit' => 'kg', 'expected_price' => 200, 'division' => 'Dhaka', 'district' => 'Dhaka',
            'available_from' => now()->toDateString(),
        ]);

        $this->actingAs($admin)->delete("/admin/categories/{$cat->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $cat->id]);

        $empty = Category::create(['name' => 'Empty']);
        $this->actingAs($admin)->delete("/admin/categories/{$empty->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $empty->id]);
    }

    public function test_category_names_are_unique_and_slug_is_generated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Dry Fish']);
        $this->assertSame('dry-fish', Category::first()->slug);
        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Dry Fish'])->assertSessionHasErrors('name');
    }

    public function test_admin_can_deactivate_users_but_not_self(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->farmer()->create();

        $this->actingAs($admin)->patch("/admin/users/{$user->id}/toggle");
        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($admin)->patch("/admin/users/{$admin->id}/toggle")->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_admin_user_search_filters_results(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->farmer()->create(['name' => 'Findme Farmer']);
        User::factory()->buyer()->create(['name' => 'Other Buyer']);

        $this->actingAs($admin)->get('/admin/users?q=Findme')->assertSee('Findme Farmer')->assertDontSee('Other Buyer');
    }

    public function test_seeders_create_admin_categories_and_demo_data(): void
    {
        $this->seed();

        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertSame(8, Category::count());
        $this->assertGreaterThan(0, Listing::count());
    }
}
