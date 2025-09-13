<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class Commande extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'commandes';

    protected $fillable = [
        'client_id',
        'produits',
        'total',
        'statut',
        'date_commande'
    ];

    protected $casts = [
        'produits' => 'array',
        'total' => 'float',
        'date_commande' => 'date'
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    // Méthode pour calculer le total automatiquement
    public function calculerTotal(): float
    {
        $total = 0;
        foreach ($this->produits as $item) {
            $produit = Produit::find($item['produit_id']);
            if ($produit) {
                $total += $produit->prix * $item['quantite'];
            }
        }
        return $total;
    }
}
