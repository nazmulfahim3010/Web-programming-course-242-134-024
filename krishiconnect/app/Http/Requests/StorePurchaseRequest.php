<?php

namespace App\Http\Requests;

use App\Models\PurchaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePurchaseRequest extends FormRequest
{
    /** FR-REQ-04: only buyers submit requests. */
    public function authorize(): bool
    {
        return $this->user()?->isBuyer() ?? false;
    }

    public function rules(): array
    {
        $listing = $this->route('listing');

        return [
            'requested_quantity' => ['required', 'numeric', 'gt:0', 'lte:'.$listing->quantity],
            'buyer_message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'requested_quantity.lte' => 'The requested quantity cannot exceed the available quantity.',
            'requested_quantity.gt' => 'The requested quantity must be greater than zero.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $listing = $this->route('listing');

                if (! $listing->isActive()) {
                    $validator->errors()->add('requested_quantity', 'This listing is not available for requests.');
                }

                // FR-REQ-03: at most one pending request per buyer and listing.
                $duplicate = PurchaseRequest::where('listing_id', $listing->id)
                    ->where('buyer_id', $this->user()->id)
                    ->where('status', PurchaseRequest::STATUS_PENDING)
                    ->exists();

                if ($duplicate) {
                    $validator->errors()->add('requested_quantity', 'You already have a pending request for this listing.');
                }
            },
        ];
    }
}
