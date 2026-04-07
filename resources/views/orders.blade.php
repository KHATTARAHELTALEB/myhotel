@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Gestion des commandes</h1>
        </div>
    </div>

    {{-- Commandes par statut --}}
    @foreach([
        'pending' => ['title' => 'En attente', 'icon' => 'bi-hourglass', 'color' => 'warning', 'orders' => $pendingOrders],
        'processing' => ['title' => 'En traitement', 'icon' => 'bi-arrow-repeat', 'color' => 'info', 'orders' => $processingOrders],
        'completed' => ['title' => 'Terminées', 'icon' => 'bi-check-circle', 'color' => 'success', 'orders' => $completedOrders]
    ] as $statusKey => $data)

        <div class="card mb-4">
            <div class="card-header bg-{{ $data['color'] }} bg-opacity-10 border-0">
                <div class="d-flex align-items-center">
                    <i class="bi {{ $data['icon'] }} me-2 text-{{ $data['color'] }}"></i>
                    <h5 class="mb-0">{{ $data['title'] }}</h5>
                    <span class="badge bg-{{ $data['color'] }} ms-2">{{ $data['orders']->count() }}</span>
                </div>
            </div>

            <div class="card-body p-0">
                @if($data['orders']->count() > 0)
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Chambre</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['orders'] as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <div class="fw-bold">{{ $order->client->nom ?? 'N/A' }}</div>
                                                    <small class="text-muted">{{ $order->client->prenom ?? '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                Chambre {{ $order->client->room->room_number ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>{{ $order->service->name ?? 'N/A' }}</td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</small>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($order->order_date)->format('H:i') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $badgeClass = match($order->status) {
                                                    'pending' => 'bg-warning text-dark',
                                                    'processing' => 'bg-info text-dark',
                                                    'completed' => 'bg-success text-white',
                                                    default => 'bg-secondary'
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $order->id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal d'édition -->
                                    <div class="modal fade" id="editModal{{ $order->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Modifier le statut - Commande #{{ $order->id }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nouveau statut</label>
                                                            <select name="status" class="form-select" required>
                                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                                    En attente
                                                                </option>
                                                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                                                    En traitement
                                                                </option>
                                                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                                                    Terminée
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top-0">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="bi bi-check-lg"></i> Enregistrer
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <p class="text-muted mb-0">Aucune commande {{ strtolower($data['title']) }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection 