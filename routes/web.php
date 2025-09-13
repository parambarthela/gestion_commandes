<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;

// Redirection de la page d'accueil vers les commandes
Route::get('/', function () {
    return redirect()->route('commandes.index');
});

// Routes pour les commandes
Route::resource('commandes', CommandeController::class);

// Routes pour les clients
Route::resource('clients', ClientController::class);

// Routes pour les produits
Route::resource('produits', ProduitController::class);
