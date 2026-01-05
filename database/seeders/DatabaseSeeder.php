<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Vider la table users
        DB::table('users')->truncate();

        // Créer l'admin
        User::create([
            'firstname' => 'Admin',
            'lastname' => 'User',
            'email' => 'admin@procurement.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        // Créer des utilisateurs de test
        User::create([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@procurement.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'firstname' => 'Jane',
            'lastname' => 'Smith',
            'email' => 'jane@procurement.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Réactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        echo "\n✓ Users created successfully!\n";
        echo "Admin Email: admin@procurement.com\n";
        echo "Admin Password: admin123\n";
    }
}
