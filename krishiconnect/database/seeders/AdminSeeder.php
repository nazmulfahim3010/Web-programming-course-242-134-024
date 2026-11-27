<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /** FR-ADM-05: the first administrator is created here, never by public registration. */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@krishiconnect.test'],
            [
                'name' => 'KrishiConnect Admin',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'phone' => '01700000000',
                'is_active' => true,
            ]
        );
    }
}
