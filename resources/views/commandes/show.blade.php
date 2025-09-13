@extends('layouts.app')

@section('title', 'Détails de la Commande #' . $commande->_id)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-receipt me-2"></i>Commande #{{ $commande->_id }}</h4>
                <div>
                    @php
                        $statusClasses = [
                            'en_attente' => 'bg-warning',
                            'confirmee' => 'bg-info',
                            'expediee' => 'bg-primary',
                            'livree' => 'bg-success',
                            'annulee' => 'bg-danger'
                        ];
                        $statusLabels = [
                            'en_attente' => 'En attente',
                            'confirmee' => 'Confirmée',
                            'expediee' => 'Expédiée',
                            'livree' => 'Livrée',
                            'annulee' => 'Annulée'
                        ];
                    @endphp
                    <span class="badge {{ $statusClasses[$commande->statut] ?? 'bg-secondary' }} fs-6">
                        {{ $statusLabels[$commande->statut] ?? $commande->statut }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <!-- Informations de la commande -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6><i class="fas fa-calendar me-1"></i>Date de commande</h6>
                        <p>{{ $commande->date_commande->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-clock me-1"></i>Créée le</h6>
                        <p>{{ $commande->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>

                <!-- Produits commandés -->
                <h6><i class="fas fa-box me-1"></i>Produits commandés</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Sous-total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produitsDetails as $detail)
                            <tr>
                                <td>
                                    <strong>{{ $detail['produit']->nom }}</strong>
                                    @if($detail['produit']->description)
                                        <br><small class="text-muted">{{ $detail['produit']->description }}</small>
                                    @endif
                                </td>
                                <td>{{ formatPrice($detail['produit']->prix) }}</td>
                                <td>{{ $detail['quantite'] }}</td>
                                <td><strong>{{ formatPrice($detail['sous_total']) }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3">Total</th>
                                <th>{{ formatPrice($commande->total) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('commandes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                    </a>
                    <div>
                        <a href="{{ route('commandes.edit', $commande) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit me-1"></i>Modifier le statut
                        </a>
                        <form method="POST" action="{{ route('commandes.destroy', $commande) }}" 
                              class="d-inline"
                              data-delete-confirm
                              data-delete-message="Êtes-vous sûr de vouloir supprimer la commande <strong>#{{ $commande->_id }}</strong> ?<br><small class='text-muted'>Le stock des produits sera automatiquement restauré si la commande n'est pas encore expédiée.</small>">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations du client -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-user me-2"></i>Informations client</h5>
            </div>
            <div class="card-body">
                @if($client)
                    <h6>{{ $client->nom }}</h6>
                    <p class="mb-2">
                        <i class="fas fa-envelope me-1"></i>{{ $client->email }}
                    </p>
                    @if($client->telephone)
                        <p class="mb-2">
                            <i class="fas fa-phone me-1"></i>{{ $client->telephone }}
                        </p>
                    @endif
                    @if($client->adresse)
                        <p class="mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i>{{ $client->adresse }}
                        </p>
                    @endif
                    
                    <hr>
                    <a href="{{ route('clients.show', $client) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>Voir le profil
                    </a>
                @else
                    <p class="text-muted">Client introuvable</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
