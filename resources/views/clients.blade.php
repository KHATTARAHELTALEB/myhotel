@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="container py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">
                <i class="bi bi-person-lines-fill me-2 text-primary"></i> Gestion des clients
            </h2>
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addClientModal">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un client
            </button>
        </div>

        <!-- Search Form -->
        <form action="{{ route('clients') }}" method="GET" class="input-group mb-4">
            <input type="text" name="search" class="form-control" placeholder="🔍 Rechercher par nom, prénom..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search me-1"></i> Rechercher
            </button>
        </form>

        <!-- Search Results -->
        @if(request('search'))
        <div class="mb-5">
            <h5 class="mb-3 text-muted">Résultats de recherche pour <span class="fw-bold">"{{ request('search') }}"</span></h5>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle shadow-sm">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Chambre</th>
                            <th>Téléphone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                        <tr class="bg-white">
                            <td>{{ $client->id }}</td>
                            <td>{{ $client->nom }}</td>
                            <td>{{ $client->prenom }}</td>
                            <td>{{ $client->room->room_number ?? 'N/A' }}</td>
                            <td>{{ $client->phone ?? 'N/A' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1 justify-content-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#clientDetailModal{{ $client->id }}">
                                        <i class="bi bi-eye me-1"></i> Voir
                                    </button>
                                    @if($client->reservation && $client->reservation->count())
                                    <a href="{{ route('admin.invoice', ['reservationId' => $client->reservation->first()->id]) }}" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-receipt me-1"></i> Facture
                                    </a>
                                    @endif
                                    <form action="{{ route('delete1', ['id' => $client->id]) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-search me-2"></i> Aucun client trouvé pour cette recherche.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Full Client List -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title text-muted mb-3">Liste des clients</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Téléphone</th>
                                <th>Chambre</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clients as $h)
                            <tr>
                                <td>{{ $h->nom }}</td>
                                <td>{{ $h->prenom }}</td>
                                <td>{{ $h->phone }}</td>
                                <td>{{ $h->room->room_number }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 justify-content-center">
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#clientDetailModal{{ $h->id }}">
                                            Voir
                                        </button>
                                        @if($h->reservation && $h->reservation->count())
                                        <a href="{{ route('admin.invoice', ['reservationId' => $h->reservation->first()->id]) }}" class="btn btn-sm btn-outline-success">
                                            Facture
                                        </a>
                                        @endif
                                        <form action="{{ route('delete1', ['id' => $h->id]) }}" method="POST" onsubmit="return confirm('Supprimer ce client ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Aucun client disponible.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Client Modal -->
    <div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addClientModalLabel">Ajouter un client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addClientForm" action="{{ route('clients.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                pattern="[0-9]{10}" 
                                title="Veuillez entrer un numéro de téléphone valide à 10 chiffres" required>
                        </div>
                        <div class="mb-3">
                            <label for="passport_number" class="form-label">Numéro de Passport</label>
                            <input type="text" class="form-control" id="passport_number" name="passport_number" required>
                        </div>
                        <div class="mb-3">
                            <label for="room_id" class="form-label">Chambre</label>
                            <select class="form-select" id="room_id" name="room_id" required>
                                <option value="">Sélectionner une chambre</option>
                                @foreach($rooms as $room)
                                    @if($room->statu_id == 1)
                                        <option value="{{ $room->id }}">#{{ $room->room_number }} - {{ $room->type }} ({{ number_format($room->price_per_night, 2) }} DH/nuit)</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="check_in_date" class="form-label">Date d'arrivée</label>
                            <input type="date" class="form-control" id="check_in_date" name="check_in_date" 
                                min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="check_out_date" class="form-label">Date de départ</label>
                            <input type="date" class="form-control" id="check_out_date" name="check_out_date" 
                                min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="payment_type" class="form-label">Type de Paiement</label>
                            <select class="form-select" id="payment_type" name="payment_type" required>
                                <option value="cash">Espèces</option>
                                <option value="credit">Carte de Crédit</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="payment_status" class="form-label">Statut du Paiement</label>
                            <select class="form-select" id="payment_status" name="payment_status" required>
                                <option value="paid">Payé</option>
                                <option value="unpaid">Non Payé</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Client Detail Modals -->
    @foreach($clients as $client)
        <div class="modal fade" id="clientDetailModal{{ $client->id }}" tabindex="-1" aria-labelledby="clientDetailModalLabel{{ $client->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="clientDetailModalLabel{{ $client->id }}">Détails du client</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <ul>
                            <li><strong>Nom:</strong> {{ $client->nom }}</li>
                            <li><strong>Prénom:</strong> {{ $client->prenom }}</li>
                            <li><strong>Téléphone:</strong> {{ $client->phone }}</li>
                            <li><strong>Numéro Passeport:</strong> {{ $client->passport_number }}</li>
                            <li><strong>Date de départ:</strong> {{ $client->check_in_date }}</li>
                            <li><strong>Date d'arrivée:</strong> {{ $client->check_out_date }}</li>
                            <li><strong>Chambre:</strong> {{ $client->room->room_number }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkInInput = document.getElementById('check_in_date');
    const checkOutInput = document.getElementById('check_out_date');
    const form = document.getElementById('addClientForm');

    // Set minimum date for check-in to today
    const today = new Date().toISOString().split('T')[0];
    checkInInput.min = today;

    // Update check-out minimum date when check-in date changes
    checkInInput.addEventListener('change', function() {
        checkOutInput.min = this.value;
        if (checkOutInput.value && checkOutInput.value <= this.value) {
            checkOutInput.value = '';
        }
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);
        
        if (checkOut <= checkIn) {
            e.preventDefault();
            alert('La date de départ doit être postérieure à la date d\'arrivée');
            return false;
        }
    });
});
</script>
@endsection
