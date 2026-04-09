<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Fontecred',
            'email' => 'admin@fontecred.com.br',
            'password' => 'password',
            'access_expires_at' => now()->addYear(),
            'is_admin' => true,
        ]);
    }
}
