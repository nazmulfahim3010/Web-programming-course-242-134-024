<?php

namespace App\Support;

use App\Models\Harvest;
use Illuminate\Validation\Rule;

/** Validation rules for a harvest/sale, shared by the web form and the MCP record_harvest tool. */
class HarvestRules
{
    public static function for(int $userId): array
    {
        return [
            // the crop must belong to the farmer
            'crop_id' => ['required', Rule::exists('crops', 'id')->where('user_id', $userId)],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'unit' => ['required', Rule::in(array_keys(Harvest::UNITS))],
            'price_per_unit' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'buyer_name' => ['nullable', 'string', 'max:120'],
            'harvested_on' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'mark_harvested' => ['nullable', 'boolean'],
        ];
    }

    public static function messages(): array
    {
        return [
            'crop_id.exists' => 'Choose one of your own crops.',
            'harvested_on.before_or_equal' => 'The harvest date cannot be in the future.',
        ];
    }
}
