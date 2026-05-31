<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'R2 Photography Admin',
            'email' => 'info@r2photography.in',
            'password' => bcrypt('admin123'), // Change after first login
        ]);
    }
}
