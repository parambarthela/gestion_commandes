@extends('layouts.app')

@section('title', 'Produit: ' . $produit->nom)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-box me-2"></i>{{ $produit->nom }}</h4>
            </div>
            <div class="card-body">
                @if($produit->description)
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p>{{ $produit->description }}</p>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-euro-sign me-1"></i>Prix:</strong>
                        <p class="h5 text-primary">{{ formatPrice($produit->prix) }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong><i class="fas fa-warehouse me-1"></i>Stock:</strong>
                        <p class="h5">{{ $produit->stock }} unités</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Statut:</strong>
                        <p>
                            @if($produit->stock > 10)
                                <span class="badge bg-success fs-6">En stock</span>
                            @elseif($produit->stock > 0)
                                <span class="badge bg-warning fs-6">Stock faible</span>
                            @else
                                <span class="badge bg-danger fs-6">Rupture</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Créé le:</strong>
                    <p>{{ $produit->created_at->format('d/m/Y à H:i') }}</p>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('produits.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                    <a href="{{ route('produits.edit', $produit) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
