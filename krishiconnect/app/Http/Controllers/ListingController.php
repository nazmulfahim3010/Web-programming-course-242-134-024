<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\PurchaseRequest;
use App\Support\Locations;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    /** Public catalogue with search, filters, sorting and pagination (FR-SRCH-01..04). */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
            'division' => ['nullable', 'string', 'max:50'],
            'district' => ['nullable', 'string', 'max:50'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc'],
        ]);

        $listings = Listing::active()
            ->with(['category', 'primaryImage', 'farmer:id,name,district'])
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        return view('listings.index', [
            'listings' => $listings,
            'filters' => $filters,
            'categories' => Category::orderBy('name')->get(),
            'divisions' => Locations::DIVISIONS,
        ]);
    }

    public function show(Request $request, Listing $listing)
    {
        $this->authorize('view', $listing);

        $listing->load(['category', 'images', 'farmer']);
        $user = $request->user();

        $myRequest = null;
        if ($user && $user->isBuyer()) {
            $myRequest = PurchaseRequest::where('listing_id', $listing->id)
                ->where('buyer_id', $user->id)->latest()->first();
        }

        // FR-PROF-04 / FR-REQ: contact details only after the farmer accepts.
        $contactVisible = $myRequest && in_array($myRequest->status, [
            PurchaseRequest::STATUS_ACCEPTED, PurchaseRequest::STATUS_COMPLETED,
        ], true);

        return view('listings.show', compact('listing', 'myRequest', 'contactVisible'));
    }
}
