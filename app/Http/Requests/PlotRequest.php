<?php

namespace App\Http\Requests;

use App\Models\Plot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ignore = $this->route('plot')?->id;

        return [
            'name' => [
                'required', 'string', 'max:100',
                // plot names are unique per farmer
                Rule::unique('plots', 'name')->where('user_id', $this->user()->id)->ignore($ignore),
            ],
            'area' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'area_unit' => ['required', Rule::in(array_keys(Plot::AREA_UNITS))],
            'location' => ['nullable', 'string', 'max:150'],
            'soil_type' => ['nullable', Rule::in(Plot::SOIL_TYPES)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
