@extends('layouts.app')

@section('title', 'Client: ' . $client->nom)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-user me-2"></i>{{ $client->nom }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong><i class="fas fa-envelope me-1"></i>Email:</strong>
                        <p>{{ $client->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong><i class="fas fa-phone me-1"></i>Téléphone:</strong>
                        <p>{{ $client->telephone ?? 'Non renseigné' }}</p>
                    </div>
                </div>
                
                @if($client->adresse)
                <div class="mb-3">
                    <strong><i class="fas fa-map-marker-alt me-1"></i>Adresse:</strong>
                    <p>{{ $client->adresse }}</p>
                </div>
                @endif

                <div class="d-flex justify-content-between">
                    <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-shopping-cart me-2"></i>Commandes ({{ $commandes->count() }})</h5>
            </div>
            <div class="card-body">
                @if($commandes->count() > 0)
                    @foreach($commandes->take(5) as $commande)
                    <div class="border-bottom pb-2 mb-2">
                        <div class="d-flex justify-content-between">
                            <span><strong>#{{ $commande->_id }}</strong></span>
                            <span>{{ number_format($commande->total, 0) }} FCFA</span>
                        </div>
                        <small class="text-muted">{{ $commande->date_commande->format('d/m/Y') }}</small>
                    </div>
                    @endforeach
                    
                    @if($commandes->count() > 5)
                        <p class="text-muted text-center mt-2">
                            Et {{ $commandes->count() - 5 }} autre(s) commande(s)...
                        </p>
                    @endif
                @else
                    <p class="text-muted">Aucune commande pour ce client.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
