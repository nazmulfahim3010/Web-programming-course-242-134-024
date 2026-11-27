<?php

namespace App\Http\Requests;

use App\Models\Listing;
use App\Support\Locations;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isFarmer() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'unit' => ['required', Rule::in(Listing::UNITS)],
            'expected_price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'min_order_quantity' => ['nullable', 'numeric', 'gt:0', 'lte:quantity'],
            'division' => ['required', Rule::in(Locations::divisions())],
            'district' => ['required', Rule::in(Locations::districts())],
            'pickup_address' => ['nullable', 'string', 'max:255'],
            // FR-PROD-03: availability date cannot be in the distant past.
            'available_from' => ['required', 'date', 'after_or_equal:'.now()->subDays(30)->toDateString()],
            'images' => ['nullable', 'array', 'max:4'],
            // FR-IMG-02: jpg/png/webp only, 2 MB each, content sniffed from the file itself.
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.max' => 'You can upload at most 4 images.',
            'images.*.image' => 'Each file must be a valid image.',
            'images.*.mimes' => 'Images must be JPG, PNG or WebP.',
            'images.*.max' => 'Each image may be at most 2 MB.',
            'available_from.after_or_equal' => 'The availability date cannot be in the distant past.',
        ];
    }
}
