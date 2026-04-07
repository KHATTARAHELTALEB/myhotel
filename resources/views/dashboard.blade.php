@extends('layouts.admin')

@section('title', 'Tableau de bord - Administration')

@section('content')
<div class="container-fluid py-4">
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Clients</h5>
                    <h2 class="mb-0">{{ $clientsCount }}</h2>
                    <small>{{ $clientsToday }} aujourd'hui</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Chambres libres</h5>
                    <h2 class="mb-0">{{ $liber }}</h2>
                    <small>sur {{ $liber + $occupiedRoomsCount + $maintenance }} chambres</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Commandes en attente</h5>
                    <h2 class="mb-0">{{ $pendingOrders->count() }}</h2>
                    <small>{{ $ordersToday }} commandes aujourd'hui</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Services actifs</h5>
                    <h2 class="mb-0">{{ $services->count() }}</h2>
                    <small>{{ $completedOrders->count() }} commandes complétées</small>
                </div>
            </div>
        </div>
    </div>

<section class="room-status" style="padding: 2rem; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <h2 style="font-size: 24px; margin-bottom: 1rem;">État des chambres</h2>

    <div class="legend" style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">
        <span style="display: flex; align-items: center; gap: 5px;">
            <span style="width: 12px; height: 12px; background-color: green; border-radius: 50%; display: inline-block;"></span> Libre
        </span>
        <span style="display: flex; align-items: center; gap: 5px;">
            <span style="width: 12px; height: 12px; background-color: red; border-radius: 50%; display: inline-block;"></span> Occupée
        </span>
        <span style="display: flex; align-items: center; gap: 5px;">
            <span style="width: 12px; height: 12px; background-color: orange; border-radius: 50%; display: inline-block;"></span> Maintenance
        </span>
    </div>

    <div class="rooms" style="display: flex; flex-wrap: wrap; gap: 15px;">
        @foreach($rooms as $room)
            @php
                $status = $room->status?->name ?? 'inconnu';
                $color = match ($status) {
                    'occupée' => '#e74c3c',
                    'libre' => '#2ecc71',
                    'maintenance' => '#f39c12',
                    default => '#7f8c8d',
                };
            @endphp
            <div style="background-color: {{ $color }}; color: white; padding: 12px 18px; border-radius: 8px; min-width: 100px; text-align: center; font-weight: bold; transition: transform 0.2s;">
                {{ $room->room_number }}
            </div>
        @endforeach
    </div>
</section>

    <div class="row">
        <!-- Latest Orders -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Dernières commandes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Service</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestOrders as $order)
                                <tr>
                                    <td>{{ $order->client->nom ?? 'N/A' }} {{ $order->client->prenom ?? '' }}</td>
                                    <td>{{ $order->service->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'processing' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Clients -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Derniers clients</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Chambre</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clients->take(5) as $client)
                                <tr>
                                    <td>{{ $client->nom }} {{ $client->prenom }}</td>
                                    <td>{{ $client->room->room_number ?? 'N/A' }}</td>
                                    <td>{{ $client->check_in_date ? \Carbon\Carbon::parse($client->check_in_date)->format('d/m/Y') : 'N/A' }}</td>
                                    <td>{{ $client->check_out_date ? \Carbon\Carbon::parse($client->check_out_date)->format('d/m/Y') : 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Room Status -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">État des chambres</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-success">{{ $liber }}</h3>
                                <p class="mb-0">Chambres libres</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-danger">{{ $occupiedRoomsCount }}</h3>
                                <p class="mb-0">Chambres occupées</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h3 class="text-warning">{{ $maintenance }}</h3>
                                <p class="mb-0">En maintenance</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Nouveaux clients</h5>
                </div>
                <div class="card-body">
                    <canvas id="clientChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Commandes</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Client Registration Chart
    new Chart(document.getElementById('clientChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Nouveaux clients',
                data: {!! json_encode($chartData) !!},
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        }
    });

    // Orders Chart
    new Chart(document.getElementById('orderChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($orderChartLabels) !!},
            datasets: [{
                label: 'Commandes',
                data: {!! json_encode($orderChartData) !!},
                borderColor: 'rgb(255, 99, 132)',
                tension: 0.1
            }]
        }
    });
</script>
@endsection
