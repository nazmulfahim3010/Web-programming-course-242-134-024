<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Notification;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $term = trim((string) $request->query('q'));

        $listings = Listing::with(['farmer', 'category'])->withCount('reports')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($term !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($term, '%_\\').'%'))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.listings.index', compact('listings', 'status', 'term'));
    }

    /** FR-ADM-03: suspend a listing (hidden from catalogue) and notify the farmer. */
    public function suspend(Listing $listing)
    {
        $listing->update(['status' => Listing::STATUS_SUSPENDED]);

        Notification::notify($listing->farmer, 'listing_suspended',
            'Your listing "'.$listing->title.'" was suspended by an administrator.', route('farmer.listings.index'));

        return back()->with('success', 'Listing suspended.');
    }

    public function restore(Listing $listing)
    {
        $listing->update(['status' => Listing::STATUS_ACTIVE]);

        Notification::notify($listing->farmer, 'listing_restored',
            'Your listing "'.$listing->title.'" was restored.', route('farmer.listings.index'));

        return back()->with('success', 'Listing restored.');
    }
}
