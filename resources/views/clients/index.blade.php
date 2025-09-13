@extends('layouts.app')

@section('title', 'Liste des Clients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-users me-2"></i>Gestion des Clients</h1>
    <a href="{{ route('clients.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nouveau Client
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($clients->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Commandes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td><strong>{{ $client->nom }}</strong></td>
                            <td>{{ $client->email }}</td>
                            <td>{{ $client->telephone ?? '-' }}</td>
                            <td>
                                @php
                                    $commandesCount = \App\Models\Commande::where('client_id', $client->_id)->count();
                                @endphp
                                <span class="badge bg-info">{{ $commandesCount }} commande(s)</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('clients.show', $client) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}" 
                                       class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}" 
                                          class="d-inline" 
                                          data-delete-confirm
                                          data-delete-message="Êtes-vous sûr de vouloir supprimer le client <strong>{{ $client->nom }}</strong> ?<br><small class='text-muted'>Toutes les commandes associées seront également supprimées.</small>">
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
                {{ $clients->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun client trouvé</h5>
                <p class="text-muted">Commencez par ajouter votre premier client.</p>
                <a href="{{ route('clients.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Ajouter un client
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
