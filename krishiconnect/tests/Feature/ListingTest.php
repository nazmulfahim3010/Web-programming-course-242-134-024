<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\PurchaseRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ListingTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->category = Category::create(['name' => 'Vegetables']);
    }

    private function data(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Fresh Potatoes',
            'category_id' => $this->category->id,
            'description' => 'Good potatoes',
            'quantity' => 500,
            'unit' => 'kg',
            'expected_price' => 30,
            'division' => 'Rajshahi',
            'district' => 'Rajshahi',
            'available_from' => now()->addDay()->toDateString(),
        ], $overrides);
    }

    private function makeListing(User $farmer, array $attrs = []): Listing
    {
        return Listing::create(array_merge([
            'user_id' => $farmer->id, 'category_id' => $this->category->id, 'title' => 'Rice',
            'description' => 'Rice', 'quantity' => 100, 'unit' => 'kg', 'expected_price' => 50,
            'division' => 'Dhaka', 'district' => 'Dhaka', 'available_from' => now()->toDateString(),
            'status' => 'active',
        ], $attrs));
    }

    public function test_tc06_farmer_creates_listing_with_two_images(): void
    {
        $farmer = User::factory()->farmer()->create();

        $this->actingAs($farmer)->post('/farmer/listings', $this->data([
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')],
        ]))->assertSessionHasNoErrors();

        $listing = Listing::first();
        $this->assertSame(2, $listing->images()->count());
        $this->assertSame(1, $listing->images()->where('is_primary', true)->count());
        foreach ($listing->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }
        $this->get('/products')->assertSee('Fresh Potatoes');
    }

    public function test_tc07_negative_quantity_is_rejected(): void
    {
        $this->actingAs(User::factory()->farmer()->create())
            ->post('/farmer/listings', $this->data(['quantity' => -5]))->assertSessionHasErrors('quantity');
        $this->assertSame(0, Listing::count());
    }

    public function test_tc08_php_file_upload_is_rejected(): void
    {
        $this->actingAs(User::factory()->farmer()->create())
            ->post('/farmer/listings', $this->data(['images' => [UploadedFile::fake()->create('shell.php', 10, 'application/x-php')]]))
            ->assertSessionHasErrors('images.0');
        $this->assertSame(0, Listing::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_more_than_four_images_are_rejected(): void
    {
        $files = array_map(fn ($i) => UploadedFile::fake()->image("p$i.jpg"), range(1, 5));

        $this->actingAs(User::factory()->farmer()->create())
            ->post('/farmer/listings', $this->data(['images' => $files]))->assertSessionHasErrors('images');
    }

    public function test_tc09_farmer_cannot_edit_another_farmers_listing(): void
    {
        $owner = User::factory()->farmer()->create();
        $other = User::factory()->farmer()->create();
        $listing = $this->makeListing($owner);

        $this->actingAs($other)->get("/farmer/listings/{$listing->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/farmer/listings/{$listing->id}", $this->data(['status' => 'active', 'title' => 'Hacked']))->assertForbidden();
        $this->assertSame('Rice', $listing->fresh()->title);
    }

    public function test_listing_with_requests_is_deactivated_not_deleted(): void
    {
        $farmer = User::factory()->farmer()->create();
        $buyer = User::factory()->buyer()->create();
        $listing = $this->makeListing($farmer);
        PurchaseRequest::create(['listing_id' => $listing->id, 'buyer_id' => $buyer->id, 'requested_quantity' => 5]);

        $this->actingAs($farmer)->delete("/farmer/listings/{$listing->id}");

        $this->assertSame('inactive', $listing->fresh()->status);
    }

    public function test_listing_without_requests_is_deleted_with_its_image_files(): void
    {
        $farmer = User::factory()->farmer()->create();
        $this->actingAs($farmer)->post('/farmer/listings', $this->data(['images' => [UploadedFile::fake()->image('a.jpg')]]));
        $listing = Listing::first();
        $path = $listing->images->first()->image_path;

        $this->actingAs($farmer)->delete("/farmer/listings/{$listing->id}");

        $this->assertSame(0, Listing::count());
        Storage::disk('public')->assertMissing($path);
    }

    public function test_tc10_catalogue_search_and_filters_show_only_matching_active_listings(): void
    {
        $farmer = User::factory()->farmer()->create();
        $fruits = Category::create(['name' => 'Fruits']);
        $this->makeListing($farmer, ['title' => 'Red Potato', 'district' => 'Bogura']);
        $this->makeListing($farmer, ['title' => 'White Potato', 'district' => 'Dhaka']);
        $this->makeListing($farmer, ['title' => 'Potato Hidden', 'district' => 'Bogura', 'status' => 'suspended']);
        $this->makeListing($farmer, ['title' => 'Mango', 'category_id' => $fruits->id, 'district' => 'Bogura']);

        $this->get('/products?q=potato&category='.$this->category->id.'&district=Bogura')
            ->assertSee('Red Potato')
            ->assertDontSee('White Potato')
            ->assertDontSee('Potato Hidden')
            ->assertDontSee('Mango');
    }

    public function test_catalogue_sorts_by_price_and_keeps_filters_across_pages(): void
    {
        $farmer = User::factory()->farmer()->create();
        foreach (range(1, 13) as $i) {
            $this->makeListing($farmer, ['title' => "Item $i", 'expected_price' => $i * 10]);
        }

        $response = $this->get('/products?sort=price_desc&min_price=10');
        $response->assertSeeInOrder(['Item 13', 'Item 12']);
        $response->assertSee('sort=price_desc', false); // pagination links keep the query string
    }

    public function test_search_input_is_safe_against_sql_injection(): void
    {
        $this->makeListing(User::factory()->farmer()->create());

        $this->get("/products?q=".urlencode("' OR 1=1 --"))->assertOk()->assertDontSee('Rice');
        $this->assertSame(1, Listing::count());
    }

    public function test_suspended_listing_page_is_hidden_from_public(): void
    {
        $listing = $this->makeListing(User::factory()->farmer()->create(), ['status' => 'suspended']);

        $this->get("/products/{$listing->id}")->assertForbidden();
    }

    public function test_tc20_script_tag_in_description_is_escaped(): void
    {
        $listing = $this->makeListing(User::factory()->farmer()->create(), ['description' => '<script>alert(1)</script>']);

        $this->get("/products/{$listing->id}")
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_image_model_deletes_file_when_record_removed(): void
    {
        $listing = $this->makeListing(User::factory()->farmer()->create());
        Storage::disk('public')->put('listings/x.jpg', 'data');
        $img = ListingImage::create(['listing_id' => $listing->id, 'image_path' => 'listings/x.jpg']);

        $img->delete();

        Storage::disk('public')->assertMissing('listings/x.jpg');
    }
}
