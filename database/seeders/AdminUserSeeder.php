<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@premiostore.com'],
            [
                'name' => 'Admin Premio',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'role' => 'admin'
            ]
        );
    }
}