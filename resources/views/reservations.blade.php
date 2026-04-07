@extends('layouts.admin')

@section('title', 'Gestion des Réservations')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Réservations</h5>
                    <h2 class="mb-0">{{ $stats['total'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Réservations Actives</h5>
                    <h2 class="mb-0">{{ $stats['active'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Ce Mois</h5>
                    <h2 class="mb-0">{{ $stats['this_month'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Revenus Total</h5>
                    <h2 class="mb-0">{{ number_format($stats['revenue'], 2) }} DH</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Reservations Table -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Liste des Réservations</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addReservationModal">
                <i class="bi bi-plus-circle"></i> Nouvelle Réservation
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Chambre</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Durée</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $reservation)
                        <tr>
                            <td>
                                {{ $reservation->client->nom }} {{ $reservation->client->prenom }}
                                <br>
                                <small class="text-muted">{{ $reservation->client->phone }}</small>
                            </td>
                            <td>
                                #{{ $reservation->room->room_number }}
                                <br>
                                <small class="text-muted">{{ $reservation->room->type }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($reservation->check_in_date)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->check_out_date)->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $nights = \Carbon\Carbon::parse($reservation->check_in_date)->diffInDays($reservation->check_out_date);
                                @endphp
                                {{ $nights }} nuit(s)
                            </td>
                            <td>{{ number_format($reservation->total_amount, 2) }} DH</td>
                            <td>
                                <span class="badge bg-{{ $reservation->status === 'active' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'secondary') }}">
                                    {{ $reservation->status === 'active' ? 'Active' : ($reservation->status === 'pending' ? 'En attente' : 'Terminée') }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $reservation->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $reservation->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="{{ route('admin.invoice', $reservation->id) }}" class="btn btn-sm btn-secondary">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                    <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réservation ?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- View Modal -->
                                <div class="modal fade" id="viewModal{{ $reservation->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Détails de la Réservation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Information Client</h6>
                                                        <p>
                                                            <strong>Nom:</strong> {{ $reservation->client->nom }} {{ $reservation->client->prenom }}<br>
                                                            <strong>Téléphone:</strong> {{ $reservation->client->phone }}<br>
                                                            <strong>Passport:</strong> {{ $reservation->client->passport_number }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Information Chambre</h6>
                                                        <p>
                                                            <strong>Numéro:</strong> {{ $reservation->room->room_number }}<br>
                                                            <strong>Type:</strong> {{ $reservation->room->type }}<br>
                                                            <strong>Étage:</strong> {{ $reservation->room->floor }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Dates</h6>
                                                        <p>
                                                            <strong>Check-in:</strong> {{ \Carbon\Carbon::parse($reservation->check_in_date)->format('d/m/Y') }}<br>
                                                            <strong>Check-out:</strong> {{ \Carbon\Carbon::parse($reservation->check_out_date)->format('d/m/Y') }}<br>
                                                            <strong>Durée:</strong> {{ $nights }} nuit(s)
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Paiement</h6>
                                                        <p>
                                                            <strong>Prix par nuit:</strong> {{ number_format($reservation->room->price_per_night, 2) }} DH<br>
                                                            <strong>Total:</strong> {{ number_format($reservation->total_amount, 2) }} DH<br>
                                                            <strong>Type:</strong> {{ ucfirst($reservation->payment_type) }}
                                                        </p>
                                                    </div>
                                                </div>
                                                @if($reservation->services->count() > 0)
                                                <hr>
                                                <h6>Services Additionnels</h6>
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Service</th>
                                                            <th>Quantité</th>
                                                            <th>Prix</th>
                                                            <th>Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($reservation->services as $service)
                                                        <tr>
                                                            <td>{{ $service->name }}</td>
                                                            <td>{{ $service->pivot->quantity }}</td>
                                                            <td>{{ number_format($service->pivot->price_at_booking, 2) }} DH</td>
                                                            <td>{{ number_format($service->pivot->quantity * $service->pivot->price_at_booking, 2) }} DH</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal{{ $reservation->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('reservations.update', $reservation->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Modifier la Réservation</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Chambre</label>
                                                        <select name="room_id" class="form-select" required>
                                                            @foreach($rooms as $room)
                                                                <option value="{{ $room->id }}" {{ $reservation->room_id === $room->id ? 'selected' : '' }}>
                                                                    #{{ $room->room_number }} - {{ $room->type }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Date d'arrivée</label>
                                                        <input type="date" name="check_in_date" class="form-control" 
                                                            min="{{ date('Y-m-d') }}" 
                                                            value="{{ $reservation->check_in_date }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Date de départ</label>
                                                        <input type="date" name="check_out_date" class="form-control" 
                                                            min="{{ date('Y-m-d') }}" 
                                                            value="{{ $reservation->check_out_date }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Statut</label>
                                                        <select name="status" class="form-select" required>
                                                            <option value="active" {{ $reservation->status === 'active' ? 'selected' : '' }}>Active</option>
                                                            <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                                            <option value="completed" {{ $reservation->status === 'completed' ? 'selected' : '' }}>Terminée</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Reservation Modal -->
<div class="modal fade" id="addReservationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('reservations.store') }}" method="POST">
                @csrf
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle Réservation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Client</label>
                        <select name="client_id" class="form-select" required>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }} - {{ $client->phone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Chambre</label>
                        <select name="room_id" class="form-select" required>
                            @foreach($rooms as $room)
                                @if($room->statu_id == 1)
                                    <option value="{{ $room->id }}">#{{ $room->room_number }} - {{ $room->type }} ({{ number_format($room->price_per_night, 2) }} DH/nuit)</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date d'arrivée</label>
                        <input type="date" name="check_in_date" class="form-control" 
                            min="{{ date('Y-m-d') }}" 
                            value="{{ old('check_in_date') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date de départ</label>
                        <input type="date" name="check_out_date" class="form-control" 
                            min="{{ date('Y-m-d') }}" 
                            value="{{ old('check_out_date') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type de Paiement</label>
                        <select name="payment_type" class="form-select" required>
                            <option value="cash">Espèces</option>
                            <option value="credit">Carte de Crédit</option>
                            <option value="online">En ligne</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const reservationForm = document.querySelector('#addReservationModal form');
    if (reservationForm) {
        reservationForm.addEventListener('submit', function(e) {
            const checkIn = new Date(this.check_in_date.value);
            const checkOut = new Date(this.check_out_date.value);
            
            if (checkOut <= checkIn) {
                e.preventDefault();
                alert('La date de départ doit être postérieure à la date d\'arrivée');
                return false;
            }
        });
    }

    // Update check-out min date when check-in date changes
    const checkInInput = document.querySelector('input[name="check_in_date"]');
    const checkOutInput = document.querySelector('input[name="check_out_date"]');
    
    if (checkInInput && checkOutInput) {
        checkInInput.addEventListener('change', function() {
            checkOutInput.min = this.value;
            if (checkOutInput.value && checkOutInput.value <= this.value) {
                checkOutInput.value = '';
            }
        });
    }
});
</script>
@endsection 