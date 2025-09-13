<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Produit extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'produits';

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'stock'
    ];

    protected $casts = [
        'prix' => 'float'
    ];
}
