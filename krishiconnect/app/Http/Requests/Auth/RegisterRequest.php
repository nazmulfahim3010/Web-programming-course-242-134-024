<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Support\Locations;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            // Admin accounts can never be created through public registration (FR-ADM-05).
            'role' => ['required', Rule::in([User::ROLE_FARMER, User::ROLE_BUYER])],
            'division' => ['required', Rule::in(Locations::divisions())],
            'district' => ['required', Rule::in(Locations::districts())],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number, e.g. 01712345678.',
        ];
    }
}
