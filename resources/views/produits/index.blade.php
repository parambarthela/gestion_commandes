@extends('layouts.app')

@section('title', 'Liste des Produits')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-box me-2"></i>Gestion des Produits</h1>
    <a href="{{ route('produits.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nouveau Produit
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($produits->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produits as $produit)
                        <tr>
                            <td>
                                <strong>{{ $produit->nom }}</strong>
                                @if($produit->description)
                                    <br><small class="text-muted">{{ Str::limit($produit->description, 50) }}</small>
                                @endif
                            </td>
                            <td><strong>{{ formatPrice($produit->prix) }}</strong></td>
                            <td>{{ $produit->stock }}</td>
                            <td>
                                @if($produit->stock > 10)
                                    <span class="badge bg-success">En stock</span>
                                @elseif($produit->stock > 0)
                                    <span class="badge bg-warning">Stock faible</span>
                                @else
                                    <span class="badge bg-danger">Rupture</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('produits.show', $produit) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('produits.edit', $produit) }}" 
                                       class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('produits.destroy', $produit) }}" 
                                          class="d-inline"
                                          data-delete-confirm
                                          data-delete-message="Êtes-vous sûr de vouloir supprimer le produit <strong>{{ $produit->nom }}</strong> ?<br><small class='text-muted'>Ce produit sera retiré de toutes les commandes en cours.</small>">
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
            
            <div class="d-flex justify-content-center mt-4">
                {{ $produits->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun produit trouvé</h5>
                <p class="text-muted">Commencez par ajouter votre premier produit.</p>
                <a href="{{ route('produits.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Ajouter un produit
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
