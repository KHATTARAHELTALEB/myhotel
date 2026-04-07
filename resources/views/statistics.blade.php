@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Tableau de bord</h1>
        </div>
    </div>

    <div class="row g-4">
        <!-- Statistiques rapides -->
        <div class="col-12">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-primary bg-opacity-10 text-primary p-3 rounded">
                                        <i class="bi bi-people fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-2">Clients aujourd'hui</h6>
                                    <h3 class="mb-0">{{ $clientsToday }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-success bg-opacity-10 text-success p-3 rounded">
                                        <i class="bi bi-calendar-check fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-2">Clients ce mois</h6>
                                    <h3 class="mb-0">{{ $clientsThisMonth }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- New Payment Statistics Card -->
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-warning bg-opacity-10 text-warning p-3 rounded">
                                        <i class="bi bi-currency-euro fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-2">Paiements aujourd'hui</h6>
                                    <h3 class="mb-0">{{ $paymentsToday ?? '0' }}€</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-info bg-opacity-10 text-info p-3 rounded">
                                        <i class="bi bi-cash-stack fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-2">Total ce mois</h6>
                                    <h3 class="mb-0">{{ $paymentsThisMonth ?? '0' }}€</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique des inscriptions clients -->
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header border-0 bg-transparent">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-graph-up text-primary me-2"></i>
                        <h5 class="card-title mb-0">Évolution des inscriptions clients</h5>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="clientsChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Graphique des commandes -->
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header border-0 bg-transparent">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-bag text-success me-2"></i>
                        <h5 class="card-title mb-0">Aperçu des commandes</h5>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="ordersChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- New Payment Chart -->
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0 bg-transparent">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-cash text-warning me-2"></i>
                        <h5 class="card-title mb-0">Évolution des paiements</h5>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="paymentsChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Configuration commune pour les graphiques
    Chart.defaults.font.family = "'Inter', 'Helvetica', 'Arial', sans-serif";
    Chart.defaults.font.size = 13;
    Chart.defaults.color = '#64748b';

    // Graphique des clients
    const clientsChart = new Chart(document.getElementById('clientsChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Nouveaux clients',
                data: @json($chartData),
                borderColor: '#4361ee',
                backgroundColor: '#4361ee20',
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#4361ee'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#1e293b',
                    bodyColor: '#64748b',
                    borderColor: '#e2e8f0',
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 6,
                    usePointStyle: true,
                    callbacks: {
                        label: function(context) {
                            return `${context.parsed.y} clients`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [2, 2]
                    }
                }
            }
        }
    });

    // Graphique des commandes
    const ordersChart = new Chart(document.getElementById('ordersChart'), {
        type: 'doughnut',
        data: {
            labels: @json($orderChartLabels),
            datasets: [{
                data: @json($orderChartData),
                backgroundColor: [
                    '#4361ee',
                    '#2ec4b6',
                    '#ff9f1c'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#1e293b',
                    bodyColor: '#64748b',
                    borderColor: '#e2e8f0',
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 6,
                    usePointStyle: true
                }
            },
            cutout: '75%'
        }
    });

    // New Payments Chart
    const paymentsChart = new Chart(document.getElementById('paymentsChart'), {
        type: 'bar',
        data: {
            labels: @json($paymentChartLabels ?? []),
            datasets: [{
                label: 'Paiements',
                data: @json($paymentChartData ?? []),
                backgroundColor: '#ffc107',
                borderColor: '#ffc107',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#1e293b',
                    bodyColor: '#64748b',
                    borderColor: '#e2e8f0',
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 6,
                    usePointStyle: true,
                    callbacks: {
                        label: function(context) {
                            return `${context.parsed.y}€`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [2, 2]
                    },
                    ticks: {
                        callback: function(value) {
                            return value + '€';
                        }
                    }
                }
            }
        }
    });
</script>
@endsection