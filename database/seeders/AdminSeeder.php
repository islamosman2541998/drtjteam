<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** First dashboard account. Email and password come from ADMIN_EMAIL / ADMIN_PASSWORD in .env. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'مدير الموقع',
            'email' => env('ADMIN_EMAIL', 'admin@drtjteam.com'),
            'password' => env('ADMIN_PASSWORD', 'change-me'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
