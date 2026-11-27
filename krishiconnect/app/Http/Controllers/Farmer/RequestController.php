<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $requests = PurchaseRequest::whereHas('listing', fn ($q) => $q->where('user_id', $request->user()->id))
            ->with(['listing', 'buyer'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('farmer.requests.index', compact('requests', 'status'));
    }

    /** FR-STAT-01, FR-STAT-02, FR-STAT-04 */
    public function update(Request $request, PurchaseRequest $purchaseRequest)
    {
        $this->authorize('respond', $purchaseRequest);

        $data = $request->validate([
            'status' => ['required', Rule::in([
                PurchaseRequest::STATUS_ACCEPTED,
                PurchaseRequest::STATUS_REJECTED,
                PurchaseRequest::STATUS_COMPLETED,
            ])],
            'farmer_response' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! $purchaseRequest->canTransitionTo($data['status'])) {
            return back()->with('error', "A {$purchaseRequest->status} request cannot be changed to {$data['status']}.");
        }

        $purchaseRequest->update([
            'status' => $data['status'],
            'farmer_response' => $data['farmer_response'] ?? $purchaseRequest->farmer_response,
            'responded_at' => now(),
        ]);

        $listing = $purchaseRequest->listing;
        Notification::notify(
            $purchaseRequest->buyer,
            'request_'.$data['status'],
            'Your request for "'.$listing->title.'" was '.$data['status'].' by the farmer.',
            route('listings.show', $listing)
        );

        return back()->with('success', 'Request marked as '.$data['status'].'.');
    }
}
