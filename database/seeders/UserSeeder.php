<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1 compte Admin [cite: 103]
        User::create([
            'firstname' => 'Admin',
            'lastname' => 'System',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 1 compte Manager [cite: 108]
        User::create([
            'firstname' => 'Manager',
            'lastname' => 'Validation',
            'email' => 'manager@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // 1 compte Employé de test [cite: 109]
        User::create([
            'firstname' => 'Employee',
            'lastname' => 'User',
            'email' => 'employee@test.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);
    }
}
