@extends('layouts.app')

@section('title', 'Nouvelle Commande')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus me-2"></i>Créer une nouvelle commande</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('commandes.store') }}" id="commandeForm">
                    @csrf
                    
                    <!-- Sélection du client -->
                    <div class="mb-3">
                        <label for="client_id" class="form-label">Client *</label>
                        <select class="form-select @error('client_id') is-invalid @enderror" 
                                id="client_id" name="client_id" required>
                            <option value="">Sélectionnez un client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->nom }} - {{ $client->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date de commande -->
                    <div class="mb-3">
                        <label for="date_commande" class="form-label">Date de commande *</label>
                        <input type="date" class="form-control @error('date_commande') is-invalid @enderror" 
                               id="date_commande" name="date_commande" 
                               value="{{ old('date_commande', date('Y-m-d')) }}" required>
                        @error('date_commande')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sélection des produits -->
                    <div class="mb-3">
                        <label class="form-label">Produits *</label>
                        <div id="produits-container">
                            <div class="produit-item border rounded p-3 mb-2">
                                <div class="row">
                                    <div class="col-md-6">
                                        <select class="form-select produit-select" name="produits[0][produit_id]" required>
                                            <option value="">Sélectionnez un produit</option>
                                            @foreach($produits as $produit)
                                                <option value="{{ $produit->id }}" 
                                                        data-prix="{{ $produit->prix }}" 
                                                        data-stock="{{ $produit->stock }}">
                                                    {{ $produit->nom }} - {{ formatPrice($produit->prix) }} 
                                                    (Stock: {{ $produit->stock }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control quantite-input" 
                                               name="produits[0][quantite]" placeholder="Quantité" 
                                               min="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-produit" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <small class="text-muted sous-total">Sous-total: 0 FCFA</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-outline-primary" id="add-produit">
                            <i class="fas fa-plus me-1"></i>Ajouter un produit
                        </button>
                        
                        @error('produits')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Total -->
                    <div class="mb-3">
                        <div class="alert alert-info">
                            <strong>Total de la commande: <span id="total-commande">0 FCFA</span></strong>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('commandes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Créer la commande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let produitIndex = 1;

// Ajouter un produit
document.getElementById('add-produit').addEventListener('click', function() {
    const container = document.getElementById('produits-container');
    const newItem = document.querySelector('.produit-item').cloneNode(true);
    
    // Mettre à jour les noms des champs
    newItem.querySelectorAll('select, input').forEach(element => {
        const name = element.getAttribute('name');
        if (name) {
            element.setAttribute('name', name.replace('[0]', `[${produitIndex}]`));
            element.value = '';
        }
    });
    
    // Activer le bouton de suppression
    newItem.querySelector('.remove-produit').disabled = false;
    
    // Réinitialiser le sous-total
    newItem.querySelector('.sous-total').textContent = 'Sous-total: 0.00€';
    
    container.appendChild(newItem);
    produitIndex++;
    
    // Ajouter les événements
    addEventListeners(newItem);
});

// Supprimer un produit
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-produit') || e.target.closest('.remove-produit')) {
        const item = e.target.closest('.produit-item');
        if (document.querySelectorAll('.produit-item').length > 1) {
            item.remove();
            calculateTotal();
        }
    }
});

// Calculer le sous-total et le total
function addEventListeners(item) {
    const select = item.querySelector('.produit-select');
    const quantiteInput = item.querySelector('.quantite-input');
    
    [select, quantiteInput].forEach(element => {
        element.addEventListener('change', function() {
            calculateSubTotal(item);
            calculateTotal();
        });
    });
}

function calculateSubTotal(item) {
    const select = item.querySelector('.produit-select');
    const quantiteInput = item.querySelector('.quantite-input');
    const sousTotal = item.querySelector('.sous-total');
    
    const selectedOption = select.options[select.selectedIndex];
    const prix = parseFloat(selectedOption.getAttribute('data-prix') || 0);
    const quantite = parseInt(quantiteInput.value || 0);
    
    const total = prix * quantite;
    sousTotal.textContent = `Sous-total: ${Math.round(total).toLocaleString('fr-FR')} FCFA`;
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.produit-item').forEach(item => {
        const select = item.querySelector('.produit-select');
        const quantiteInput = item.querySelector('.quantite-input');
        
        const selectedOption = select.options[select.selectedIndex];
        const prix = parseFloat(selectedOption.getAttribute('data-prix') || 0);
        const quantite = parseInt(quantiteInput.value || 0);
        
        total += prix * quantite;
    });
    
    document.getElementById('total-commande').textContent = `${Math.round(total).toLocaleString('fr-FR')} FCFA`;
}

// Initialiser les événements pour le premier produit
addEventListeners(document.querySelector('.produit-item'));
</script>
@endsection
