<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = $request->user()->purchaseRequests()
            ->with(['listing.farmer', 'listing.category'])
            ->latest()
            ->paginate(10);

        return view('buyer.requests.index', compact('requests'));
    }

    public function store(StorePurchaseRequest $request, Listing $listing)
    {
        $purchase = PurchaseRequest::create([
            'listing_id' => $listing->id,
            'buyer_id' => $request->user()->id,
            'requested_quantity' => $request->validated('requested_quantity'),
            'buyer_message' => $request->validated('buyer_message'),
            'status' => PurchaseRequest::STATUS_PENDING,
        ]);

        Notification::notify(
            $listing->farmer,
            'request_created',
            $request->user()->name.' requested '.rtrim(rtrim($purchase->requested_quantity, '0'), '.').' '.$listing->unit.' of "'.$listing->title.'".',
            route('farmer.requests.index')
        );

        return redirect()->route('buyer.requests.index')->with('success', 'Your request has been sent to the farmer.');
    }

    /** FR-STAT-03: a buyer may cancel only their own pending request. */
    public function cancel(PurchaseRequest $purchaseRequest)
    {
        $this->authorize('cancel', $purchaseRequest);

        if (! $purchaseRequest->canTransitionTo(PurchaseRequest::STATUS_CANCELLED)) {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $purchaseRequest->update(['status' => PurchaseRequest::STATUS_CANCELLED]);

        $listing = $purchaseRequest->listing;
        Notification::notify(
            $listing->farmer,
            'request_cancelled',
            $purchaseRequest->buyer->name.' cancelled their request for "'.$listing->title.'".',
            route('farmer.requests.index')
        );

        return back()->with('success', 'Request cancelled.');
    }
}
