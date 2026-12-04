<?php

namespace App\Support;

use App\Models\Expense;
use Illuminate\Validation\Rule;

/** Validation rules for an expense, shared by the web form and the MCP add_expense tool. */
class ExpenseRules
{
    public static function for(int $userId, mixed $plotId): array
    {
        return [
            'plot_id' => ['required', Rule::exists('plots', 'id')->where('user_id', $userId)],
            // an optional crop must belong to the farmer AND to the chosen plot
            'crop_id' => [
                'nullable',
                Rule::exists('crops', 'id')->where('user_id', $userId)->where('plot_id', $plotId),
            ],
            'category' => ['required', Rule::in(array_keys(Expense::CATEGORIES))],
            'description' => ['nullable', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'spent_on' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public static function messages(): array
    {
        return [
            'plot_id.exists' => 'Choose one of your own plots.',
            'crop_id.exists' => 'Choose a crop that grows on the selected plot.',
            'spent_on.before_or_equal' => 'The expense date cannot be in the future.',
        ];
    }
}
