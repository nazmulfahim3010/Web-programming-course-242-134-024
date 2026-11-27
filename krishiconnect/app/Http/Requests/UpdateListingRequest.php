<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateListingRequest extends StoreListingRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('listing')) ?? false;
    }

    public function rules(): array
    {
        $listing = $this->route('listing');
        $existing = $listing->images()->count();
        $remove = count((array) $this->input('remove_images', []));

        return array_merge(parent::rules(), [
            // Farmers may only switch between their own non-suspended states.
            'status' => ['required', Rule::in(['active', 'sold_out', 'inactive'])],
            'images' => ['nullable', 'array', 'max:'.max(0, 4 - ($existing - $remove))],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'primary_image' => ['nullable', 'integer'],
            // Do not block saving an old listing because of its historic date.
            'available_from' => ['required', 'date'],
        ]);
    }
}
