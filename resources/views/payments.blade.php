@extends('layouts.admin')

@section('title', 'Gestion des Paiements')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total des Paiements</h5>
                    <h2 class="mb-0">{{ number_format($stats['total'], 2) }} DH</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Paiements Réussis</h5>
                    <h2 class="mb-0">{{ number_format($stats['paid'], 2) }} DH</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">En Attente</h5>
                    <h2 class="mb-0">{{ number_format($stats['pending'], 2) }} DH</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Ce Mois</h5>
                    <h2 class="mb-0">{{ number_format($stats['this_month'], 2) }} DH</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Liste des Paiements</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <i class="bi bi-plus-circle"></i> Nouveau Paiement
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Réservation</th>
                            <th>Montant</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>{{ $payment->client->nom }} {{ $payment->client->prenom }}</td>
                            <td>#{{ $payment->reservation_id }}</td>
                            <td>{{ number_format($payment->amount, 2) }} DH</td>
                            <td>
                                <span class="badge bg-{{ $payment->payment_type === 'cash' ? 'secondary' : ($payment->payment_type === 'credit_card' ? 'info' : 'primary') }}">
                                    {{ $payment->payment_type === 'cash' ? 'Espèces' : ($payment->payment_type === 'credit_card' ? 'Carte' : 'En ligne') }}
                                </span>
                            </td>
                            <td>{{ $payment->payment_date->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-{{ $payment->status === 'paid' ? 'success' : 'warning' }}">
                                    {{ $payment->status === 'paid' ? 'Payé' : 'En attente' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $payment->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $payment->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- View Modal -->
                                <div class="modal fade" id="viewModal{{ $payment->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Détails du Paiement</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <h6>Client</h6>
                                                    <p>{{ $payment->client->nom }} {{ $payment->client->prenom }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <h6>Réservation</h6>
                                                    <p>#{{ $payment->reservation_id }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <h6>Montant</h6>
                                                    <p>{{ number_format($payment->amount, 2) }} DH</p>
                                                </div>
                                                <div class="mb-3">
                                                    <h6>Type de Paiement</h6>
                                                    <p>{{ $payment->payment_type === 'cash' ? 'Espèces' : ($payment->payment_type === 'credit_card' ? 'Carte' : 'En ligne') }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <h6>Date de Paiement</h6>
                                                    <p>{{ $payment->payment_date->format('d/m/Y H:i') }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <h6>Statut</h6>
                                                    <p>
                                                        <span class="badge bg-{{ $payment->status === 'paid' ? 'success' : 'warning' }}">
                                                            {{ $payment->status === 'paid' ? 'Payé' : 'En attente' }}
                                                        </span>
                                                    </p>
                                                </div>
                                                @if($payment->notes)
                                                <div class="mb-3">
                                                    <h6>Notes</h6>
                                                    <p>{{ $payment->notes }}</p>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal{{ $payment->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('payments.update', $payment->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Modifier le Paiement</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Type de Paiement</label>
                                                        <select name="payment_type" class="form-select" required>
                                                            <option value="cash" {{ $payment->payment_type === 'cash' ? 'selected' : '' }}>Espèces</option>
                                                            <option value="credit_card" {{ $payment->payment_type === 'credit_card' ? 'selected' : '' }}>Carte</option>
                                                            <option value="online" {{ $payment->payment_type === 'online' ? 'selected' : '' }}>En ligne</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Montant</label>
                                                        <input type="number" step="0.01" name="amount" class="form-control" value="{{ $payment->amount }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Date de Paiement</label>
                                                        <input type="datetime-local" name="payment_date" class="form-control" value="{{ $payment->payment_date->format('Y-m-d\TH:i') }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Statut</label>
                                                        <select name="status" class="form-select" required>
                                                            <option value="paid" {{ $payment->status === 'paid' ? 'selected' : '' }}>Payé</option>
                                                            <option value="pending" {{ $payment->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Notes</label>
                                                        <textarea name="notes" class="form-control" rows="3">{{ $payment->notes }}</textarea>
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

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('payments.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Nouveau Paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Client</label>
                        <select name="client_id" class="form-select" required>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Réservation</label>
                        <select name="reservation_id" class="form-select" required>
                            @foreach($reservations as $reservation)
                                <option value="{{ $reservation->id }}">#{{ $reservation->id }} - {{ $reservation->client->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type de Paiement</label>
                        <select name="payment_type" class="form-select" required>
                            <option value="cash">Espèces</option>
                            <option value="credit_card">Carte</option>
                            <option value="online">En ligne</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Montant</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date de Paiement</label>
                        <input type="datetime-local" name="payment_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select" required>
                            <option value="paid">Payé</option>
                            <option value="pending">En attente</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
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
    // Add any additional JavaScript functionality here
});
</script>
@endsection 