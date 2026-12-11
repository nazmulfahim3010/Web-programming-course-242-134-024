<?php

namespace Database\Factories;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<ApiToken> */
class ApiTokenFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => 'Claude Desktop',
            'token_hash' => ApiToken::hash(ApiToken::PREFIX.Str::random(40)),
        ];
    }
}
