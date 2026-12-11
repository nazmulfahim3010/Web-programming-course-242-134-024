<?php

namespace App\Http\Requests;

use App\Support\ExpenseRules;
use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ExpenseRules::for($this->user()->id, $this->input('plot_id'));
    }

    public function messages(): array
    {
        return ExpenseRules::messages();
    }
}
