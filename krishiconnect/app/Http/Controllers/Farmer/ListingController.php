<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $listings = $request->user()->listings()
            ->with(['category', 'primaryImage'])
            ->withCount('purchaseRequests')
            ->latest()
            ->paginate(10);

        return view('farmer.listings.index', compact('listings'));
    }

    public function create()
    {
        return view('farmer.listings.create', [
            'listing' => new Listing(['unit' => 'kg', 'status' => Listing::STATUS_ACTIVE, 'available_from' => now()]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** FR-PROD-01: listing and its images are saved atomically. */
    public function store(StoreListingRequest $request)
    {
        $listing = DB::transaction(function () use ($request) {
            $listing = $request->user()->listings()->create(
                $request->safe()->except('images') + ['status' => Listing::STATUS_ACTIVE]
            );
            $this->storeImages($listing, $request->file('images', []));

            return $listing;
        });

        return redirect()->route('listings.show', $listing)->with('success', 'Your product has been listed.');
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);

        return view('farmer.listings.edit', [
            'listing' => $listing->load('images'),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateListingRequest $request, Listing $listing)
    {
        DB::transaction(function () use ($request, $listing) {
            $data = $request->safe()->except(['images', 'remove_images', 'primary_image']);

            // A suspended listing can only be restored by an administrator.
            if ($listing->status === Listing::STATUS_SUSPENDED) {
                $data['status'] = Listing::STATUS_SUSPENDED;
            }
            $listing->update($data);

            // Remove selected images (model event deletes the stored file).
            $listing->images()->whereIn('id', (array) $request->input('remove_images', []))->get()->each->delete();

            $this->storeImages($listing, $request->file('images', []));
            $this->ensurePrimaryImage($listing, $request->integer('primary_image') ?: null);
        });

        return redirect()->route('farmer.listings.index')->with('success', 'Listing updated.');
    }

    /** FR-PROD-05: a listing with requests is deactivated instead of deleted. */
    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);

        if ($listing->purchaseRequests()->exists()) {
            $listing->update(['status' => Listing::STATUS_INACTIVE]);

            return back()->with('warning', 'This listing has purchase requests, so it was deactivated instead of deleted.');
        }

        DB::transaction(function () use ($listing) {
            $listing->images->each->delete();
            $listing->delete();
        });

        return back()->with('success', 'Listing deleted.');
    }

    /** FR-IMG-03: random file names, only the relative path is stored. */
    private function storeImages(Listing $listing, array $files): void
    {
        $order = (int) $listing->images()->max('sort_order');

        foreach ($files as $file) {
            $path = $file->storeAs(
                'listings/'.$listing->id,
                Str::random(40).'.'.$file->guessExtension(),
                'public'
            );

            ListingImage::create([
                'listing_id' => $listing->id,
                'image_path' => $path,
                'sort_order' => ++$order,
                'is_primary' => false,
            ]);
        }

        $this->ensurePrimaryImage($listing);
    }

    private function ensurePrimaryImage(Listing $listing, ?int $preferredId = null): void
    {
        $images = $listing->images()->get();
        if ($images->isEmpty()) {
            return;
        }

        $primary = $images->firstWhere('id', $preferredId) ?? $images->firstWhere('is_primary', true) ?? $images->first();

        $listing->images()->update(['is_primary' => false]);
        $primary->update(['is_primary' => true]);
    }
}
