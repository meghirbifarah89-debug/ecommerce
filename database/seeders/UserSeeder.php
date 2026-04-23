<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@devmarket.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Sellers (freelancers)
        User::create([
            'name' => 'Sarah Developer',
            'email' => 'sarah@devmarket.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        User::create([
            'name' => 'John Designer',
            'email' => 'john@devmarket.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        User::create([
            'name' => 'Mike Writer',
            'email' => 'mike@devmarket.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        // Buyers (clients)
        User::create([
            'name' => 'Client One',
            'email' => 'client1@example.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);

        User::create([
            'name' => 'Client Two',
            'email' => 'client2@example.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);
    }
}