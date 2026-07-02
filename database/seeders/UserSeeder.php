<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Dexornit',
            'email' => 'admin@wanseven.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => true,
        ]);

        User::create([
            'name' => 'Admin Dexornit',
            'email' => 'customer@dexornit.store',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'status' => true,
        ]);
    }
}
