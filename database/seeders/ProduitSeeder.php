<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produit;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produits = [
            [
                'nom' => 'Ordinateur Portable HP',
                'description' => 'Ordinateur portable HP avec processeur Intel i5, 8GB RAM, 256GB SSD',
                'prix' => 479990,
                'stock' => 15
            ],
            [
                'nom' => 'Smartphone Samsung Galaxy',
                'description' => 'Smartphone Samsung Galaxy avec écran 6.1", 128GB de stockage',
                'prix' => 389990,
                'stock' => 25
            ],
            [
                'nom' => 'Tablette iPad Air',
                'description' => 'Tablette Apple iPad Air avec écran 10.9", 64GB WiFi',
                'prix' => 359990,
                'stock' => 12
            ],
            [
                'nom' => 'Casque Audio Sony',
                'description' => 'Casque audio sans fil Sony avec réduction de bruit active',
                'prix' => 179990,
                'stock' => 30
            ],
            [
                'nom' => 'Clavier Mécanique',
                'description' => 'Clavier mécanique gaming avec rétroéclairage RGB',
                'prix' => 77990,
                'stock' => 20
            ],
            [
                'nom' => 'Souris Gaming',
                'description' => 'Souris gaming optique avec 7 boutons programmables',
                'prix' => 47990,
                'stock' => 35
            ],
            [
                'nom' => 'Écran 24 pouces',
                'description' => 'Écran LED 24 pouces Full HD avec port HDMI',
                'prix' => 113990,
                'stock' => 18
            ],
            [
                'nom' => 'Webcam HD',
                'description' => 'Webcam HD 1080p avec microphone intégré',
                'prix' => 35990,
                'stock' => 40
            ],
            [
                'nom' => 'Disque Dur Externe',
                'description' => 'Disque dur externe 1TB USB 3.0 portable',
                'prix' => 53990,
                'stock' => 22
            ],
            [
                'nom' => 'Chargeur Sans Fil',
                'description' => 'Chargeur sans fil Qi compatible avec tous les smartphones',
                'prix' => 23990,
                'stock' => 50
            ]
        ];

        foreach ($produits as $produitData) {
            Produit::create($produitData);
        }
    }
}
