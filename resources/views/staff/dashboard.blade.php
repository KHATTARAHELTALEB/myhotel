@extends('layouts.staff')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h4 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i>
                        Bienvenue, {{ Auth::guard('staff')->user()->name }}
                    </h4>
                    <p class="mb-0">{{ Auth::guard('staff')->user()->position }} - {{ Auth::guard('staff')->user()->role->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        @if(in_array(Auth::guard('staff')->user()->role->name, ['Admin', 'Manager']))
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Chambres Libres</h6>
                    <h2 class="mb-0">{{ App\Models\room::where('statu_id', 1)->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Chambres Occupées</h6>
                    <h2 class="mb-0">{{ App\Models\room::where('statu_id', 2)->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">En Maintenance</h6>
                    <h2 class="mb-0">{{ App\Models\room::where('statu_id', 3)->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Clients Actifs</h6>
                    <h2 class="mb-0">{{ App\Models\Client::count() }}</h2>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Recent Reservations -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Dernières Réservations</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Chambre</th>
                                    <th>Arrivée</th>
                                    <th>Départ</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(App\Models\Reservation::with(['client', 'room'])->latest()->take(5)->get() as $reservation)
                                <tr>
                                    <td>{{ $reservation->client->nom }} {{ $reservation->client->prenom }}</td>
                                    <td>{{ $reservation->room->room_number }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reservation->check_in_date)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reservation->check_out_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reservation->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ $reservation->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Services -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Services Récents</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(App\Models\Order::with(['client', 'service'])->latest()->take(5)->get() as $order)
                                <tr>
                                    <td>{{ $order->service->name }}</td>
                                    <td>{{ $order->client->nom }} {{ $order->client->prenom }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'processing' ? 'warning' : 'secondary') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
