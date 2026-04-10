<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Créer un utilisateur client test
        User::create([
            'name' => 'Client Test',
            'email' => 'client@test.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        // Créer un utilisateur transporteur test
        User::create([
            'name' => 'Transporteur Test',
            'email' => 'transporteur@test.com',
            'password' => Hash::make('password'),
            'role' => 'transporteur',
        ]);

        // Appeler le seeder des transporteurs
        $this->call(TransporteurSeeder::class);
    }
}
