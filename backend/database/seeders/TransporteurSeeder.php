<?php

namespace Database\Seeders;

use App\Models\Transporteur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransporteurSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $transporteurs = [
            [
                'nom' => 'Express Logistics',
                'destination' => 'Paris',
                'prix' => 25.00,
                'telephone' => '0123456789',
            ],
            [
                'nom' => 'Fast Delivery',
                'destination' => 'Lyon',
                'prix' => 30.00,
                'telephone' => '0234567890',
            ],
            [
                'nom' => 'Quick Transport',
                'destination' => 'Marseille',
                'prix' => 35.00,
                'telephone' => '0345678901',
            ],
            [
                'nom' => 'Speed Cargo',
                'destination' => 'Bordeaux',
                'prix' => 28.00,
                'telephone' => '0456789012',
            ],
            [
                'nom' => 'Global Shipping',
                'destination' => 'Paris',
                'prix' => 22.00,
                'telephone' => '0567890123',
            ],
            [
                'nom' => 'Euro Transport',
                'destination' => 'Lille',
                'prix' => 32.00,
                'telephone' => '0678901234',
            ],
            [
                'nom' => 'City Express',
                'destination' => 'Nice',
                'prix' => 40.00,
                'telephone' => '0789012345',
            ],
            [
                'nom' => 'Pro Logistics',
                'destination' => 'Toulouse',
                'prix' => 27.00,
                'telephone' => '0890123456',
            ],
        ];

        foreach ($transporteurs as $transporteur) {
            Transporteur::create($transporteur);
        }
    }
}
