<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Commande::query();

        // Recherche par client
        if ($request->filled('client')) {
            $clientIds = Client::where('nom', 'like', '%' . $request->client . '%')
                              ->orWhere('email', 'like', '%' . $request->client . '%')
                              ->pluck('_id');
            $query->whereIn('client_id', $clientIds);
        }

        // Recherche par date
        if ($request->filled('date')) {
            $query->whereDate('date_commande', $request->date);
        }

        // Recherche par période
        if ($request->filled('date_debut')) {
            $query->whereDate('date_commande', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_commande', '<=', $request->date_fin);
        }

        $commandes = $query->orderBy('date_commande', 'desc')->paginate(10);

        return view('commandes.index', compact('commandes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $clients = Client::all();
        $produits = Produit::where('stock', '>', 0)->get();
        
        return view('commandes.create', compact('clients', 'produits'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'produits' => 'required|array|min:1',
            'produits.*.produit_id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'date_commande' => 'required|date'
        ]);

        // Vérifier le stock disponible
        foreach ($request->produits as $item) {
            $produit = Produit::find($item['produit_id']);
            if ($produit->stock < $item['quantite']) {
                return back()->withErrors([
                    'stock' => "Stock insuffisant pour le produit {$produit->nom}. Stock disponible: {$produit->stock}"
                ])->withInput();
            }
        }

        // Créer la commande
        $commande = new Commande();
        $commande->client_id = $request->client_id;
        $commande->produits = $request->produits;
        $commande->date_commande = $request->date_commande;
        $commande->total = $commande->calculerTotal();
        $commande->save();

        // Mettre à jour le stock
        foreach ($request->produits as $item) {
            $produit = Produit::find($item['produit_id']);
            $produit->stock -= $item['quantite'];
            $produit->save();
        }

        return redirect()->route('commandes.index')
            ->with('success', 'Commande créée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Commande $commande): View
    {
        $client = Client::find($commande->client_id);
        
        // Récupérer les détails des produits
        $produitsDetails = [];
        foreach ($commande->produits as $item) {
            $produit = Produit::find($item['produit_id']);
            if ($produit) {
                $produitsDetails[] = [
                    'produit' => $produit,
                    'quantite' => $item['quantite'],
                    'sous_total' => $produit->prix * $item['quantite']
                ];
            }
        }

        return view('commandes.show', compact('commande', 'client', 'produitsDetails'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Commande $commande): View
    {
        $clients = Client::all();
        $produits = Produit::all();
        
        return view('commandes.edit', compact('commande', 'clients', 'produits'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commande $commande): RedirectResponse
    {
        $request->validate([
            'statut' => 'required|in:en_attente,confirmee,expediee,livree,annulee'
        ]);

        $commande->update([
            'statut' => $request->statut
        ]);

        return redirect()->route('commandes.index')
            ->with('success', 'Statut de la commande mis à jour!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commande $commande): RedirectResponse
    {
        // Restaurer le stock si la commande n'est pas encore expédiée
        if (in_array($commande->statut, ['en_attente', 'confirmee'])) {
            foreach ($commande->produits as $item) {
                $produit = Produit::find($item['produit_id']);
                if ($produit) {
                    $produit->stock += $item['quantite'];
                    $produit->save();
                }
            }
        }

        $commande->delete();

        return redirect()->route('commandes.index')
            ->with('success', 'Commande supprimée avec succès!');
    }
}
