<?php

namespace App\Http\Requests;

use App\Support\HarvestRules;
use Illuminate\Foundation\Http\FormRequest;

class HarvestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return HarvestRules::for($this->user()->id);
    }

    public function messages(): array
    {
        return HarvestRules::messages();
    }
}
