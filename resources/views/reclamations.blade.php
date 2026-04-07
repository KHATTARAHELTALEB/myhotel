@extends('layouts.admin')

@section('title', 'Réclamations')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total des Réclamations</h5>
                    <h2 class="mb-0">{{ $stats['total'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">En Attente</h5>
                    <h2 class="mb-0">{{ $stats['pending'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Résolues</h5>
                    <h2 class="mb-0">{{ $stats['resolved'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Reclamations Table -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">Liste des Réclamations</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Sujet</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reclamations as $reclamation)
                        <tr>
                            <td>
                                {{ $reclamation->client->nom }} {{ $reclamation->client->prenom }}
                            </td>
                            <td>{{ $reclamation->subject }}</td>
                            <td>{{ Str::limit($reclamation->message, 50) }}</td>
                            <td>{{ $reclamation->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $reclamation->status === 'pending' ? 'bg-warning' : 'bg-success' }}">
                                    {{ $reclamation->status === 'pending' ? 'En attente' : 'Résolu' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $reclamation->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <form action="{{ route('reclamations.updateStatus', $reclamation->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $reclamation->status === 'pending' ? 'btn-success' : 'btn-warning' }}">
                                            <i class="bi {{ $reclamation->status === 'pending' ? 'bi-check-lg' : 'bi-arrow-counterclockwise' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('reclamations.destroy', $reclamation->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réclamation ?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- View Modal -->
                                <div class="modal fade" id="viewModal{{ $reclamation->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Détails de la Réclamation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h6>Client</h6>
                                                <p>{{ $reclamation->client->nom }} {{ $reclamation->client->prenom }}</p>
                                                
                                                <h6>Sujet</h6>
                                                <p>{{ $reclamation->subject }}</p>
                                                
                                                <h6>Message</h6>
                                                <p>{{ $reclamation->message }}</p>
                                                
                                                <h6>Date de Soumission</h6>
                                                <p>{{ $reclamation->created_at->format('d/m/Y H:i') }}</p>
                                                
                                                <h6>Statut</h6>
                                                <p>
                                                    <span class="badge {{ $reclamation->status === 'pending' ? 'bg-warning' : 'bg-success' }}">
                                                        {{ $reclamation->status === 'pending' ? 'En attente' : 'Résolu' }}
                                                    </span>
                                                </p>
                                            </div>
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
@endsection

@section('scripts')
<script>
    // Add any additional JavaScript here
</script>
@endsection 