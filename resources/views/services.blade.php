@extends('layouts.admin')

@section('content')
<div class="container py-4">
   <style>
  .page-header {
    padding: 1.5rem 0;
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 2rem;
  }

  .page-header h1 {
    font-size: 2.25rem;
    font-weight: 700;
    color: #212529;
    margin: 0;
    letter-spacing: 0.03em;
  }

  .btn-light {
    background-color: #f8f9fa;
    color: #0d6efd;
    border: 2px solid #0d6efd;
    font-weight: 600;
    padding: 0.55rem 1.2rem;
    font-size: 1rem;
    border-radius: 0.5rem;
    transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .btn-light:hover {
    background-color: #0d6efd;
    color: white;
    box-shadow: 0 0.4rem 0.8rem rgba(13, 110, 253, 0.3);
  }

  .btn-light i {
    font-size: 1.25rem;
  }
</style>

<div class="page-header">
  <div class="d-flex justify-content-between align-items-center">
    <h1>Gestion des services</h1>
    <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addServiceModal">
      <i class="bi bi-plus-lg"></i> Ajouter un service
    </button>
  </div>
</div>

    <div class="card mb-4">
        <div class="card-body">
            @if(isset($services))
            <div class="services-list">
                @foreach($services as $d)
                    <div class="service-card">
                        <img src="{{ asset('services/' . $d->photo) }}" alt="Photo du service" class="service-image">
                        <div class="content">
                            <h3 class="h5 mb-3">{{$d->name}}</h3>
                            <p class="text-muted mb-3">{{$d->description}}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h6 mb-0">{{$d->price}} DH</span>
                                <span class="badge {{ $d->available == 'oui' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $d->available == 'oui' ? 'Disponible' : 'Non disponible' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            <div class="table-responsive mt-4">
                <h2 class="h4 mb-4">Liste des services</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Prix</th>
                            <th>Disponibilité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $d)
                            <tr>
                                <td>
                                    <img src="{{ asset('services/' . $d->photo) }}" alt="Photo du service"
                                         class="rounded" style="height: 50px; width: 50px; object-fit: cover;">
                                </td>
                                <td>{{$d->name}}</td>
                                <td>
                                    <span class="text-truncate d-inline-block" style="max-width: 200px;">
                                        {{$d->description}}
                                    </span>
                                </td>
                                <td>{{$d->price}} DH</td>
                                <td>
                                    <span class="badge {{ $d->available == 'oui' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $d->available == 'oui' ? 'Disponible' : 'Non disponible' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#serviceDetailModal{{ $d->id }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#serviceEditModal{{ $d->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('delete2', $d->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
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
            @if($services->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <p class="h4 mt-3 text-muted">Aucun service disponible</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un nouveau service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addServiceForm" action="{{route('store2')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nom du service</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prix</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="price" step="0.01" required>
                                <span class="input-group-text">DH</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Disponible</label>
                            <select class="form-select" name="available" required>
                                <option value="oui">Oui</option>
                                <option value="non">Non</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Service Edit Modals -->
@foreach($services as $service)
    <div class="modal fade" id="serviceEditModal{{ $service->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('update2', $service->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier le service - {{ $service->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nom</label>
                                <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3">{{ $service->description }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prix</label>
                                <div class="input-group">
                                    <input type="number" name="price" class="form-control" value="{{ $service->price }}" required>
                                    <span class="input-group-text">DH</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Disponibilité</label>
                                <select class="form-select" name="available" required>
                                    <option value="oui" {{ $service->available == 'oui' ? 'selected' : '' }}>Oui</option>
                                    <option value="non" {{ $service->available == 'non' ? 'selected' : '' }}>Non</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Photo</label>
                                <input type="file" name="photo" class="form-control">
                                <small class="text-muted">Laissez vide pour conserver l'image actuelle</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Service Detail Modal -->
    <div class="modal fade" id="serviceDetailModal{{ $service->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails du service - {{ $service->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <img src="{{ asset('services/' . $service->photo) }}"
                                 alt="Photo du service"
                                 class="img-fluid rounded">
                        </div>
                        <div class="col-md-8">
                            <dl class="row">
                                <dt class="col-sm-4">Nom</dt>
                                <dd class="col-sm-8">{{ $service->name }}</dd>

                                <dt class="col-sm-4">Description</dt>
                                <dd class="col-sm-8">{{ $service->description }}</dd>

                                <dt class="col-sm-4">Prix</dt>
                                <dd class="col-sm-8">{{ $service->price }} DH</dd>

                                <dt class="col-sm-4">Disponibilité</dt>
                                <dd class="col-sm-8">
                                    <span class="badge {{ $service->available == 'oui' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $service->available == 'oui' ? 'Disponible' : 'Non disponible' }}
                                    </span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
