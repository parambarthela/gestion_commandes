<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;

class Client extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'clients';

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse'
    ];

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }
}
