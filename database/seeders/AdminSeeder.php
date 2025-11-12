<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Wita',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('wita1234'),
            'email_verified_at' => now(),
        ]);
    }
}