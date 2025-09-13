@extends('layouts.app')

@section('title', 'Modifier la Commande #' . $commande->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-edit me-2"></i>Modifier le statut de la commande #{{ $commande->id }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('commandes.update', $commande) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Informations de la commande -->
                    <div class="mb-3">
                        <label class="form-label">Client</label>
                        <input type="text" class="form-control" value="{{ $commande->client->nom }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date de commande</label>
                        <input type="text" class="form-control" value="{{ $commande->date_commande->format('d/m/Y') }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <input type="text" class="form-control" value="{{ formatPrice($commande->total) }}" readonly>
                    </div>

                    <!-- Statut -->
                    <div class="mb-3">
                        <label for="statut" class="form-label">Statut *</label>
                        <select class="form-select @error('statut') is-invalid @enderror" 
                                id="statut" name="statut" required>
                            <option value="en_attente" {{ $commande->statut == 'en_attente' ? 'selected' : '' }}>
                                En attente
                            </option>
                            <option value="confirmee" {{ $commande->statut == 'confirmee' ? 'selected' : '' }}>
                                Confirmée
                            </option>
                            <option value="expediee" {{ $commande->statut == 'expediee' ? 'selected' : '' }}>
                                Expédiée
                            </option>
                            <option value="livree" {{ $commande->statut == 'livree' ? 'selected' : '' }}>
                                Livrée
                            </option>
                            <option value="annulee" {{ $commande->statut == 'annulee' ? 'selected' : '' }}>
                                Annulée
                            </option>
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Boutons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('commandes.show', $commande) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
