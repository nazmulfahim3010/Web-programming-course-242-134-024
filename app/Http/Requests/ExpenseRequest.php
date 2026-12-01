<?php

namespace App\Http\Requests;

use App\Models\Expense;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'plot_id' => ['required', Rule::exists('plots', 'id')->where('user_id', $userId)],
            // an optional crop must belong to the farmer AND to the chosen plot
            'crop_id' => [
                'nullable',
                Rule::exists('crops', 'id')->where('user_id', $userId)->where('plot_id', $this->input('plot_id')),
            ],
            'category' => ['required', Rule::in(array_keys(Expense::CATEGORIES))],
            'description' => ['nullable', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'spent_on' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'plot_id.exists' => 'Choose one of your own plots.',
            'crop_id.exists' => 'Choose a crop that grows on the selected plot.',
            'spent_on.before_or_equal' => 'The expense date cannot be in the future.',
        ];
    }
}
