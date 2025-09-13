@extends('layouts.app')

@section('title', 'Liste des Commandes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-shopping-cart me-2"></i>Gestion des Commandes</h1>
    <a href="{{ route('commandes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nouvelle Commande
    </a>
</div>

<!-- Filtres de recherche -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="fas fa-search me-2"></i>Rechercher des commandes</h5>
        <form method="GET" action="{{ route('commandes.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="client" class="form-label">Client</label>
                <input type="text" class="form-control" id="client" name="client" 
                       value="{{ request('client') }}" placeholder="Nom ou email du client">
            </div>
            <div class="col-md-3">
                <label for="date" class="form-label">Date exacte</label>
                <input type="date" class="form-control" id="date" name="date" 
                       value="{{ request('date') }}">
            </div>
            <div class="col-md-2">
                <label for="date_debut" class="form-label">Date début</label>
                <input type="date" class="form-control" id="date_debut" name="date_debut" 
                       value="{{ request('date_debut') }}">
            </div>
            <div class="col-md-2">
                <label for="date_fin" class="form-label">Date fin</label>
                <input type="date" class="form-control" id="date_fin" name="date_fin" 
                       value="{{ request('date_fin') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i> Rechercher
                </button>
                <a href="{{ route('commandes.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Liste des commandes -->
<div class="card">
    <div class="card-body">
        @if($commandes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commandes as $commande)
                        <tr>
                            <td><strong>#{{ $commande->_id }}</strong></td>
                            <td>
                                @php
                                    $client = \App\Models\Client::find($commande->client_id);
                                @endphp
                                @if($client)
                                    <div>{{ $client->nom }}</div>
                                    <small class="text-muted">{{ $client->email }}</small>
                                @else
                                    <div class="text-muted">Client introuvable</div>
                                @endif
                            </td>
                            <td>{{ $commande->date_commande->format('d/m/Y') }}</td>
                            <td><strong>{{ formatPrice($commande->total) }}</strong></td>
                            <td>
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
                                <span class="badge status-badge {{ $statusClasses[$commande->statut] ?? 'bg-secondary' }}">
                                    {{ $statusLabels[$commande->statut] ?? $commande->statut }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('commandes.show', $commande) }}" 
                                       class="btn btn-sm btn-outline-info btn-action" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('commandes.edit', $commande) }}" 
                                       class="btn btn-sm btn-outline-warning btn-action" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('commandes.destroy', $commande) }}" 
                                          class="d-inline"
                                          data-delete-confirm
                                          data-delete-message="Êtes-vous sûr de vouloir supprimer la commande <strong>#{{ $commande->_id }}</strong> ?<br><small class='text-muted'>Le stock des produits sera automatiquement restauré si la commande n'est pas encore expédiée.</small>">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $commandes->withQueryString()->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucune commande trouvée</h5>
                <p class="text-muted">Commencez par créer votre première commande.</p>
                <a href="{{ route('commandes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Créer une commande
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
