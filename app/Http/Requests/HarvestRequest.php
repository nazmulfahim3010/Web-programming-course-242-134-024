<?php

namespace App\Http\Requests;

use App\Models\Harvest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HarvestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // the crop must belong to the logged-in farmer
            'crop_id' => ['required', Rule::exists('crops', 'id')->where('user_id', $this->user()->id)],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'unit' => ['required', Rule::in(array_keys(Harvest::UNITS))],
            'price_per_unit' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'buyer_name' => ['nullable', 'string', 'max:120'],
            'harvested_on' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'mark_harvested' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'crop_id.exists' => 'Choose one of your own crops.',
            'harvested_on.before_or_equal' => 'The harvest date cannot be in the future.',
        ];
    }
}
