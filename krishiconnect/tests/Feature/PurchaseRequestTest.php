<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\PurchaseRequest;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseRequestTest extends TestCase
{
    use RefreshDatabase;

    private User $farmer;
    private User $buyer;
    private Listing $listing;

    protected function setUp(): void
    {
        parent::setUp();
        $this->farmer = User::factory()->farmer()->create(['phone' => '01799999999']);
        $this->buyer = User::factory()->buyer()->create();
        $this->listing = Listing::create([
            'user_id' => $this->farmer->id, 'category_id' => Category::create(['name' => 'Rice'])->id,
            'title' => 'Miniket', 'description' => 'Rice', 'quantity' => 100, 'unit' => 'kg',
            'expected_price' => 60, 'division' => 'Dhaka', 'district' => 'Dhaka',
            'available_from' => now()->toDateString(), 'status' => 'active',
        ]);
    }

    private function request(string $status = 'pending'): PurchaseRequest
    {
        return PurchaseRequest::create([
            'listing_id' => $this->listing->id, 'buyer_id' => $this->buyer->id,
            'requested_quantity' => 10, 'status' => $status,
        ]);
    }

    public function test_tc11_quantity_above_available_is_rejected(): void
    {
        $this->actingAs($this->buyer)->post("/buyer/products/{$this->listing->id}/requests", ['requested_quantity' => 101])
            ->assertSessionHasErrors('requested_quantity');
        $this->assertSame(0, PurchaseRequest::count());
    }

    public function test_tc12_valid_request_is_pending_and_notifies_farmer(): void
    {
        $this->actingAs($this->buyer)->post("/buyer/products/{$this->listing->id}/requests", ['requested_quantity' => 20, 'buyer_message' => 'Hi'])
            ->assertRedirect(route('buyer.requests.index'));

        $this->assertDatabaseHas('purchase_requests', ['buyer_id' => $this->buyer->id, 'status' => 'pending']);
        $this->assertDatabaseHas('notifications', ['user_id' => $this->farmer->id, 'type' => 'request_created']);
    }

    public function test_tc13_duplicate_pending_request_is_blocked(): void
    {
        $this->request();

        $this->actingAs($this->buyer)->post("/buyer/products/{$this->listing->id}/requests", ['requested_quantity' => 5])
            ->assertSessionHasErrors('requested_quantity');
        $this->assertSame(1, PurchaseRequest::count());
    }

    public function test_farmer_cannot_submit_a_request(): void
    {
        $this->actingAs($this->farmer)->post("/buyer/products/{$this->listing->id}/requests", ['requested_quantity' => 5])->assertForbidden();
    }

    public function test_request_on_inactive_listing_is_rejected(): void
    {
        $this->listing->update(['status' => 'inactive']);

        $this->actingAs($this->buyer)->post("/buyer/products/{$this->listing->id}/requests", ['requested_quantity' => 5])
            ->assertSessionHasErrors('requested_quantity');
    }

    public function test_tc14_accept_notifies_buyer_and_reveals_contact_details(): void
    {
        $request = $this->request();

        $this->actingAs($this->buyer)->get("/products/{$this->listing->id}")->assertDontSee('01799999999');

        $this->actingAs($this->farmer)->patch("/farmer/requests/{$request->id}", ['status' => 'accepted', 'farmer_response' => 'OK'])
            ->assertSessionHas('success');

        $this->assertSame('accepted', $request->fresh()->status);
        $this->assertNotNull($request->fresh()->responded_at);
        $this->assertDatabaseHas('notifications', ['user_id' => $this->buyer->id, 'type' => 'request_accepted']);
        $this->actingAs($this->buyer)->get("/products/{$this->listing->id}")->assertSee('01799999999');
    }

    public function test_tc15_rejected_request_cannot_be_accepted(): void
    {
        $request = $this->request('rejected');

        $this->actingAs($this->farmer)->patch("/farmer/requests/{$request->id}", ['status' => 'accepted'])->assertSessionHas('error');
        $this->assertSame('rejected', $request->fresh()->status);
    }

    public function test_accepted_request_can_be_completed_but_pending_cannot(): void
    {
        $accepted = $this->request('accepted');
        $this->actingAs($this->farmer)->patch("/farmer/requests/{$accepted->id}", ['status' => 'completed']);
        $this->assertSame('completed', $accepted->fresh()->status);

        $pending = $this->request();
        $this->actingAs($this->farmer)->patch("/farmer/requests/{$pending->id}", ['status' => 'completed'])->assertSessionHas('error');
        $this->assertSame('pending', $pending->fresh()->status);
    }

    public function test_other_farmer_cannot_respond_to_request(): void
    {
        $request = $this->request();
        $other = User::factory()->farmer()->create();

        $this->actingAs($other)->patch("/farmer/requests/{$request->id}", ['status' => 'accepted'])->assertForbidden();
    }

    public function test_tc16_buyer_cancels_pending_request_and_farmer_is_notified(): void
    {
        $request = $this->request();

        $this->actingAs($this->buyer)->patch("/buyer/requests/{$request->id}/cancel")->assertSessionHas('success');

        $this->assertSame('cancelled', $request->fresh()->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $this->farmer->id, 'type' => 'request_cancelled']);
    }

    public function test_buyer_cannot_cancel_accepted_or_foreign_request(): void
    {
        $accepted = $this->request('accepted');
        $this->actingAs($this->buyer)->patch("/buyer/requests/{$accepted->id}/cancel")->assertSessionHas('error');
        $this->assertSame('accepted', $accepted->fresh()->status);

        $stranger = User::factory()->buyer()->create();
        $this->actingAs($stranger)->patch("/buyer/requests/{$accepted->id}/cancel")->assertForbidden();
    }

    public function test_status_transition_rules(): void
    {
        $r = new PurchaseRequest(['status' => 'pending']);
        $this->assertTrue($r->canTransitionTo('accepted'));
        $this->assertFalse($r->canTransitionTo('completed'));
        $this->assertFalse((new PurchaseRequest(['status' => 'completed']))->canTransitionTo('pending'));
    }

    public function test_notifications_can_be_read_and_unread_count_updates(): void
    {
        $n = Notification::notify($this->buyer, 'x', 'Hello', route('buyer.dashboard'));
        $this->assertSame(1, $this->buyer->unreadNotificationCount());

        $this->actingAs($this->buyer)->get("/notifications/{$n->id}")->assertRedirect(route('buyer.dashboard'));
        $this->assertSame(0, $this->buyer->fresh()->unreadNotificationCount());

        $this->actingAs($this->farmer)->get("/notifications/{$n->id}")->assertForbidden();
    }

    public function test_tc17_report_then_admin_suspends_listing_and_it_leaves_catalogue(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($this->buyer)->post("/products/{$this->listing->id}/report", ['reason' => 'fraud', 'description' => 'Fake'])
            ->assertSessionHas('success');
        $report = Report::first();
        $this->assertSame('open', $report->status);

        $this->actingAs($admin)->patch("/admin/reports/{$report->id}", ['action' => 'suspend_listing', 'admin_note' => 'Confirmed'])
            ->assertSessionHas('success');

        $this->assertSame('suspended', $this->listing->fresh()->status);
        $this->assertSame('action_taken', $report->fresh()->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $this->farmer->id, 'type' => 'listing_suspended']);
        $this->get('/products')->assertDontSee('Miniket');
    }

    public function test_owner_cannot_report_own_listing(): void
    {
        $this->actingAs($this->farmer)->post("/products/{$this->listing->id}/report", ['reason' => 'fraud'])->assertForbidden();
    }
}
