@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="page-header">
      <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white rounded shadow-sm border">
    <h1 class="h4 text-primary mb-0">
        <i class="bi bi-door-open-fill me-2"></i> Gestion des chambres
    </h1>
    <button class="btn btn-outline-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addRoomModal">
        <i class="bi bi-plus-circle-fill"></i> Ajouter une chambre
    </button>
</div>

    </div>
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex gap-3 mb-4">
                <button class="btn btn-outline-success filter-btn filter-libre">
                    <i class="bi bi-check-circle"></i> Libre
                </button>
                <button class="btn btn-outline-danger filter-btn filter-occupee">
                    <i class="bi bi-x-circle"></i> Occupée
                </button>
                <button class="btn btn-outline-warning filter-btn filter-maintenance">
                    <i class="bi bi-tools"></i> Maintenance
                </button>
            </div>

            @if(isset($rooms))
            <div class="room-list">
                @foreach($rooms as $d)
                    @php
                        $status = $d->status?->name ?? 'inconnu';
                        $color = match ($status) {
                            'occupée' => 'var(--danger-color)',
                            'libre' => 'var(--success-color)',
                            'maintenance' => 'var(--warning-color)',
                            default => 'var(--dark-gray)',
                        };
                    @endphp
                    <div class="room-card">
                        <img src="{{ asset('services/' . $d->photo) }}" alt="Photo de la chambre" class="room-image">
                        <div class="content">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="h5 mb-0">Chambre {{ $d->room_number }}</h3>
                                <span class="status-badge" style="background-color: {{ $color }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </div>
                            <div class="room-details">
                                <p><i class="bi bi-tag"></i> {{ $d->type }}</p>
                                <p><i class="bi bi-currency-euro"></i> {{ $d->price_per_night }} DH</p>
                                <p><i class="bi bi-building"></i> Étage {{ $d->floor }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            <div class="table-responsive mt-4">
                <table class="table">
                    <thead>
                        <tr>
                            <th>N° Chambre</th>
                            <th>Type</th>
                            <th>Prix/nuit (DH)</th>
                            <th>État</th>
                            <th>Étage</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rooms as $g)
                            <tr>
                                <td>{{$g->room_number}}</td>
                                <td>{{$g->type}}</td>
                                <td>{{$g->price_per_night}} DH</td>
                                @php
                                    $status = $g->status?->name ?? 'Inconnu';
                                    $color = $g->status?->color ?? 'gray';
                                @endphp
                                <td>
                                    <span class="status-badge" style="background-color: {{ $color }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td>{{$g->floor}}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#editRoomModal{{ $g->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('delete', ['id' => $g->id]) }}" method="POST"
                                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette chambre ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($rooms->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <p class="h4 mt-3 text-muted">Aucune chambre disponible</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter une nouvelle chambre</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addRoomForm" action="{{route('store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Numéro de chambre</label>
                            <input type="number" class="form-control" name="room_number" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type de chambre</label>
                            <select class="form-select" name="type" required>
                                <option value="" selected disabled>Sélectionner un type</option>
                                <option value="Simple">Simple</option>
                                <option value="Double">Double</option>
                                <option value="Suite">Suite</option>
                                <option value="Familiale">Familiale</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prix par nuit</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="price_per_night" required>
                                <span class="input-group-text">DH</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Étage</label>
                            <input type="text" class="form-control" name="floor" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Room Modals -->
@foreach($rooms as $room)
    <div class="modal fade" id="editRoomModal{{ $room->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier la chambre {{ $room->room_number }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('room.update', $room->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Numéro de chambre</label>
                                <input type="number" name="room_number" value="{{ $room->room_number }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select" required>
                                    <option value="Simple" {{ $room->type == 'Simple' ? 'selected' : '' }}>Simple</option>
                                    <option value="Double" {{ $room->type == 'Double' ? 'selected' : '' }}>Double</option>
                                    <option value="Suite" {{ $room->type == 'Suite' ? 'selected' : '' }}>Suite</option>
                                    <option value="Familiale" {{ $room->type == 'Familiale' ? 'selected' : '' }}>Familiale</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prix par nuit</label>
                                <div class="input-group">
                                    <input type="number" name="price_per_night" value="{{ $room->price_per_night }}" class="form-control" required>
                                    <span class="input-group-text">DH</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Étage</label>
                                <input type="text" name="floor" value="{{ $room->floor }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Statut</label>
                                <select name="statu_id" class="form-select" required>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->id }}" {{ $room->statu_id == $status->id ? 'selected' : '' }}>
                                            {{ ucfirst($status->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Photo</label>
                                <input type="file" name="photo" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer border-top-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
