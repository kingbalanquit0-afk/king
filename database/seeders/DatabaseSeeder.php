<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_INITIAL_PASSWORD');

        if (empty($password)) {
            throw new RuntimeException(
                'ADMIN_INITIAL_PASSWORD is not configured.'
            );
        }

        User::firstOrCreate(
    ['email' => 'admin@portfolio.com'],
    [
        'name' => 'Admin',
        'password' => Hash::make($password),
        'email_verified_at' => now(),
    ]
);

User::where('email', 'admin@portfolio.com')
    ->update(['is_admin' => true]);
    }
}