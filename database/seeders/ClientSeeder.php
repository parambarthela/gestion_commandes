<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'nom' => 'Amadou Diallo',
                'email' => 'amadou.diallo@email.com',
                'telephone' => '+221 77 123 45 67',
                'adresse' => 'Quartier Plateau, Avenue Léopold Sédar Senghor, Dakar'
            ],
            [
                'nom' => 'Fatoumata Traoré',
                'email' => 'fatoumata.traore@email.com',
                'telephone' => '+223 76 98 76 54',
                'adresse' => 'Commune III, Rue 234, Bamako'
            ],
            [
                'nom' => 'Kwame Asante',
                'email' => 'kwame.asante@email.com',
                'telephone' => '+233 24 56 78 90',
                'adresse' => 'East Legon, Accra Greater Accra Region'
            ],
            [
                'nom' => 'Aïcha Ouattara',
                'email' => 'aicha.ouattara@email.com',
                'telephone' => '+225 07 34 56 78',
                'adresse' => 'Cocody Riviera, Boulevard Lagunaire, Abidjan'
            ],
            [
                'nom' => 'Moussa Kone',
                'email' => 'moussa.kone@email.com',
                'telephone' => '+226 70 45 67 89',
                'adresse' => 'Secteur 15, Avenue Kwame Nkrumah, Ouagadougou'
            ],
            [
                'nom' => 'Aminata Ba',
                'email' => 'aminata.ba@email.com',
                'telephone' => '+221 78 12 34 56',
                'adresse' => 'Almadies, Route de Ngor, Dakar'
            ],
            [
                'nom' => 'Ibrahim Sankara',
                'email' => 'ibrahim.sankara@email.com',
                'telephone' => '+226 71 23 45 67',
                'adresse' => 'Zone du Bois, Avenue Charles de Gaulle, Ouagadougou'
            ]
        ];

        foreach ($clients as $clientData) {
            Client::create($clientData);
        }
    }
}
