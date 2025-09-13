<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;

class CommandeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = Client::all();
        $produits = Produit::all();

        $commandes = [
            [
                'client_id' => $clients->random()->id,
                'produits' => [
                    ['produit_id' => $produits->random()->id, 'quantite' => 2],
                    ['produit_id' => $produits->random()->id, 'quantite' => 1]
                ],
                'statut' => 'confirmee',
                'date_commande' => now()->subDays(5)
            ],
            [
                'client_id' => $clients->random()->id,
                'produits' => [
                    ['produit_id' => $produits->random()->id, 'quantite' => 1]
                ],
                'statut' => 'expediee',
                'date_commande' => now()->subDays(3)
            ],
            [
                'client_id' => $clients->random()->id,
                'produits' => [
                    ['produit_id' => $produits->random()->id, 'quantite' => 3],
                    ['produit_id' => $produits->random()->id, 'quantite' => 2],
                    ['produit_id' => $produits->random()->id, 'quantite' => 1]
                ],
                'statut' => 'livree',
                'date_commande' => now()->subDays(10)
            ],
            [
                'client_id' => $clients->random()->id,
                'produits' => [
                    ['produit_id' => $produits->random()->id, 'quantite' => 1],
                    ['produit_id' => $produits->random()->id, 'quantite' => 4]
                ],
                'statut' => 'en_attente',
                'date_commande' => now()->subDays(1)
            ],
            [
                'client_id' => $clients->random()->id,
                'produits' => [
                    ['produit_id' => $produits->random()->id, 'quantite' => 2]
                ],
                'statut' => 'confirmee',
                'date_commande' => now()->subDays(7)
            ]
        ];

        foreach ($commandes as $commandeData) {
            $commande = new Commande();
            $commande->client_id = $commandeData['client_id'];
            $commande->produits = $commandeData['produits'];
            $commande->statut = $commandeData['statut'];
            $commande->date_commande = $commandeData['date_commande'];
            $commande->total = $commande->calculerTotal();
            $commande->save();
        }
    }
}
