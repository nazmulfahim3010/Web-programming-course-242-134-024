<?php

namespace App\Http\Requests;

use App\Models\Crop;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CropRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // the plot must belong to the logged-in farmer
            'plot_id' => ['required', Rule::exists('plots', 'id')->where('user_id', $this->user()->id)],
            'name' => ['required', 'string', 'max:100'],
            'variety' => ['nullable', 'string', 'max:100'],
            'season' => ['required', 'string', 'max:60'],
            'planted_on' => ['required', 'date', 'before_or_equal:today'],
            'expected_harvest_on' => ['nullable', 'date', 'after_or_equal:planted_on'],
            'status' => ['required', Rule::in(array_keys(Crop::STATUSES))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'plot_id.exists' => 'Choose one of your own plots.',
            'planted_on.before_or_equal' => 'The planting date cannot be in the future.',
        ];
    }
}
