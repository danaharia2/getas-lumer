<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'username' => 'customer1',
            'password' => Hash::make('customer123'),
            'role' => 'customer'
        ]);

        User::create([
            'username' => 'customer2', 
            'password' => Hash::make('customer123'),
            'role' => 'customer'
        ]);
    }
}