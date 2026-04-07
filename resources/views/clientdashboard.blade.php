<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hôtel Client Dashboard</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    :root {
      --primary: #C0A080;
      --primary-light: #D4BBA3;
      --primary-dark: #A88B6B;
      --secondary: #243447;
      --accent: #E6B17E;
      --bg-light: #FFFFFF;
      --bg-cream: #FAF7F2;
      --text-dark: #2C3E50;
      --text-muted: #6B7280;
      --border: #E2E8F0;
      --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
      --radius: 12px;
      --radius-lg: 20px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: var(--bg-cream);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
      line-height: 1.6;
    }

    .sidebar {
      width: 300px;
      background: var(--secondary);
      position: fixed;
      height: 100vh;
      padding: 2rem 0;
      transition: all 0.3s ease;
    }

    .sidebar-header {
      padding: 0 2rem 1rem;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      text-align: center;
    }

    .sidebar-header h2 {
      color: var(--primary);
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      margin-bottom: 1.5rem;
    }

    .profile {
      text-align: center;
      padding: 1.5rem;
      background: rgba(255,255,255,0.05);
      border-radius: var(--radius);
      margin-top: 1rem;
      transition: all 0.3s ease;
    }

    .profile:hover {
      background: rgba(255,255,255,0.08);
      transform: translateY(-2px);
    }

    .profile-img {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--primary);
      padding: 3px;
      background: white;
      margin-bottom: 1rem;
      transition: all 0.3s ease;
    }

    .profile-img:hover {
      transform: scale(1.05);
      border-color: var(--primary-light);
      box-shadow: 0 0 20px rgba(192, 160, 128, 0.3);
    }

    .profile h6 {
      color: white;
      font-size: 1.1rem;
      margin-bottom: 0.3rem;
      font-weight: 600;
      font-family: 'Poppins', sans-serif;
    }

    .profile p {
      color: var(--primary-light);
      font-size: 0.85rem;
      margin: 0;
      text-transform: uppercase;
      letter-spacing: 1px;
      opacity: 0.8;
    }

    .sidebar-content {
      padding: 2rem;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      border-radius: var(--radius);
      margin-bottom: 0.5rem;
      transition: all 0.3s ease;
    }

    .sidebar a:hover {
      background: var(--primary);
      color: white;
      transform: translateX(10px);
    }

    .sidebar a i {
      margin-right: 1rem;
      font-size: 1.2rem;
      color: var(--primary-light);
      transition: color 0.3s ease;
    }

    .sidebar a:hover i {
      color: white;
    }

    .main {
      margin-left: 300px;
      flex: 1;
      padding: 2rem;
      background: var(--bg-cream);
    }

    .topbar {
      background: white;
      padding: 1.5rem 2rem;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow);
      margin-bottom: 2rem;
      text-align: center;
    }

    .welcome-text {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      color: var(--secondary);
      font-weight: 600;
      position: relative;
      display: inline-block;
    }

    .welcome-text::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 100%;
      height: 2px;
      background: linear-gradient(to right, var(--primary), transparent);
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 3rem;
    }

    .card {
      background: white;
      padding: 2rem;
      border-radius: var(--radius);
      border: none;
      box-shadow: var(--shadow);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(to right, var(--primary), var(--primary-light));
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }

    .card:hover::before {
      transform: scaleX(1);
    }

    .card h3 {
      color: var(--text-muted);
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 1rem;
    }

    .card p {
      color: var(--secondary);
      font-size: 2rem;
      font-weight: 700;
      margin: 0;
    }

    .services {
      background: white;
      padding: 2rem;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow);
      margin-bottom: 2rem;
    }

    .services h2, .services h4 {
      font-family: 'Playfair Display', serif;
      color: var(--secondary);
      margin-bottom: 1.5rem;
      position: relative;
      padding-left: 1rem;
    }

    .services h2::before, .services h4::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 4px;
      background: var(--primary);
      border-radius: 2px;
    }

    .services-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 1.5rem;
      margin: 2rem 0;
    }

    .service-card {
      background: white;
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
      border: 1px solid var(--border);
      transition: all 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }

    .service-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .service-card:hover img {
      transform: scale(1.05);
    }

    .service-card-content {
      padding: 1.5rem;
    }

    .btn {
      padding: 0.8rem 1.5rem;
      border-radius: var(--radius);
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
    }

    .btn-primary {
      background: linear-gradient(to right, var(--primary), var(--primary-dark));
      border: none;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(192, 160, 128, 0.4);
    }

    .orders {
      background: white;
      padding: 2rem;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow);
    }

    .orders h2 {
      font-family: 'Playfair Display', serif;
      color: var(--secondary);
      margin-bottom: 1.5rem;
    }

    .table-responsive {
      margin-top: 1rem;
      border-radius: var(--radius);
      background: white;
      box-shadow: var(--shadow);
    }

    .table {
      margin-bottom: 0;
    }

    .table th {
      border-top: none;
      background: var(--bg-cream);
      padding: 1rem;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
    }

    .table td {
      padding: 1rem;
      vertical-align: middle;
    }

    .badge {
      padding: 0.5rem 1rem;
      border-radius: 50px;
      font-weight: 500;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .badge.pending {
      background: #FEF3C7;
      color: #92400E;
    }

    .badge.inprogress {
      background: #E1EFFE;
      color: #1E429F;
    }

    .badge.done {
      background: #DEF7EC;
      color: #03543F;
    }

    .table tbody tr:hover {
      background: var(--bg-cream);
    }

    .table tbody tr td {
      border-bottom: 1px solid var(--border);
    }

    .table tbody tr:last-child td {
      border-bottom: none;
    }

    .modal-content {
      border-radius: var(--radius);
      border: none;
    }

    .modal-header {
      background: var(--secondary);
      color: white;
      border-radius: var(--radius) var(--radius) 0 0;
    }

    .modal-title {
      font-family: 'Playfair Display', serif;
    }

    .form-control, .form-select {
      border-radius: var(--radius);
      padding: 0.75rem 1rem;
      border: 1px solid var(--border);
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 2px rgba(192, 160, 128, 0.2);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .main {
        margin-left: 0;
        padding: 1rem;
      }

      .topbar {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
      }

      .cards {
        grid-template-columns: 1fr;
      }

      .services-list {
        grid-template-columns: 1fr;
      }
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card, .service-card {
      animation: fadeIn 0.6s ease-out forwards;
    }

    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }
    .card:nth-child(4) { animation-delay: 0.4s; }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-cream);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary-dark);
    }

    .logout-form {
      margin-top: 2rem;
      padding: 1.5rem;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    .logout-form button {
      width: 100%;
      padding: 1rem 1.5rem;
      background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%);
      color: white;
      border: none;
      border-radius: var(--radius);
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      font-size: 0.95rem;
      letter-spacing: 1px;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(231, 76, 60, 0.2);
    }

    .logout-form button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s ease;
    }

    .logout-form button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
      background: linear-gradient(135deg, #C0392B 0%, #E74C3C 100%);
    }

    .logout-form button:hover::before {
      left: 100%;
    }

    .logout-form button i {
      font-size: 1.1rem;
      transition: transform 0.3s ease;
    }

    .logout-form button:hover i {
      transform: translateX(3px);
    }

    .topbar .icons {
      display: flex;
      gap: 1.5rem;
      align-items: center;
    }

    .topbar .icons i {
      font-size: 1.4rem;
      color: var(--secondary);
      cursor: pointer;
      transition: all 0.3s ease;
      padding: 0.8rem;
      border-radius: 50%;
      background: var(--bg-cream);
    }

    .topbar .icons i:hover {
      color: var(--primary);
      background: var(--bg-light);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(192, 160, 128, 0.2);
    }

    .btn-danger {
      background: linear-gradient(to right, #dc3545, #c82333);
      border: none;
      color: white;
      transition: all 0.3s ease;
    }

    .btn-danger:hover {
      background: linear-gradient(to right, #c82333, #bd2130);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);
    }

    .btn-danger:disabled {
      background: #6c757d;
      cursor: not-allowed;
    }

    .btn-sm {
      padding: 0.4rem 0.8rem;
      font-size: 0.875rem;
    }

    .alert {
      border-radius: var(--radius);
      padding: 1rem;
      margin-bottom: 1rem;
    }

    .alert-warning {
      background-color: #fff3cd;
      border-color: #ffecb5;
      color: #664d03;
    }

    .alert i {
      margin-right: 0.5rem;
    }

    .modal-content {
      border: none;
      border-radius: var(--radius);
      box-shadow: var(--shadow-lg);
    }

    .modal-header {
      background: var(--secondary);
      color: white;
      border-radius: var(--radius) var(--radius) 0 0;
    }

    .modal-footer {
      border-top: 1px solid var(--border);
      padding: 1rem;
    }

    .room-info {
      padding: 1rem;
    }

    .room-number {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 0.5rem;
    }

    .detail-card {
      background: var(--bg-cream);
      padding: 1.5rem;
      border-radius: var(--radius);
      text-align: center;
      transition: all 0.3s ease;
    }

    .detail-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow);
    }

    .detail-card i {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }

    .detail-card h6 {
      font-size: 0.9rem;
      color: var(--text-muted);
      margin-bottom: 0.5rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .detail-card p {
      font-size: 1.1rem;
      font-weight: 600;
      margin: 0;
      color: var(--text-dark);
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="sidebar-header">
      <h2>�� Hôtel Client</h2>
      <div class="profile">

        <h6>{{ $client->nom }} {{ $client->prenom }}</h6>
        <p>Client</p>
      </div>
    </div>
    <div class="sidebar-content">
      <a href="#" data-modal="dashboard"><i class="fas fa-home"></i> Dashboard</a>
      <a href="#" data-modal="room"><i class="fas fa-bed"></i> Ma chambre</a>
      <a href="#" data-modal="services"><i class="fas fa-bell-concierge"></i> Services</a>
      <a href="#commandes"><i class="fas fa-cart-plus"></i> Commandes</a>
      <a href="#" data-bs-toggle="modal" data-bs-target="#complaintModal"><i class="fas fa-exclamation-triangle"></i> Réclamation</a>

      <div class="logout-form">
        <form action="{{route('client.logout')}}" method="post">
          @csrf
          <button type="submit">
            <i class="fas fa-sign-out-alt"></i>
            <span>Déconnexion</span>
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="main">
    <div class="topbar">
      <div class="welcome-text">Bienvenue, {{ $client->nom }} {{ $client->prenom }}</div>
    </div>

    <div class="cards">
      <div class="card" data-modal="room">
        <h3>Réservations</h3>
        <p>{{ $stats['reservations'] }}</p>
      </div>

      <div class="card" data-modal="services">
        <h3>Commandes en cours</h3>
        <p>{{ $stats['orders'] }}</p>
      </div>

      <div class="card">
        <h3>Total dépensé</h3>
        <p>{{ number_format($stats['total_spent'], 2, ',', ' ') }} DH</p>
        <small class="text-muted">Inclut tous les services et paiements</small>
      </div>
    </div>

    <div class="services">
      <h2>🛎️ Services Payants</h2>
      @php
          $paidServices = $services->filter(fn($s) => $s->price > 0);
      @endphp

      @if($paidServices->count() > 0)
        <div class="services-list">
          @foreach($paidServices as $service)
            <div class="service-card">
              <img src="{{ asset('services/' . $service->photo) }}" alt="Service Photo">
              <div class="service-card-content">
                <p><strong>Nom:</strong> {{ $service->name }}</p>
                <p><strong>Description:</strong> {{ $service->description }}</p>
                <p><strong>Prix:</strong> {{ $service->price }} DH</p>
                <p><strong>Disponible:</strong> {{ $service->available }}</p>

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $service->id }}">
                  <i class="fas fa-shopping-cart"></i> Commander
                </button>
              </div>
            </div>
          @endforeach
        </div>

        @foreach($paidServices as $service)
          <div class="modal fade" id="paymentModal{{ $service->id }}" tabindex="-1" aria-labelledby="paymentModalLabel{{ $service->id }}" aria-hidden="true">
            <div class="modal-dialog">
              <form id="paymentForm{{ $service->id }}" method="POST" action="{{ route('service.payment.store', $service->id) }}">
                @csrf
                <input type="hidden" name="reservation_id" value="{{ $activeReservationId }}">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel{{ $service->id }}">Payer pour: {{ $service->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label">Type de Paiement</label>
                      <select name="payment_type" class="form-select" required>
                        <option value="" selected disabled>Sélectionner...</option>
                        <option value="cash">Espèces</option>
                        <option value="credit_card">Carte de Crédit</option>
                        <option value="online">En ligne</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Montant (DH)</label>
                      <input type="number" name="amount" class="form-control" value="{{ $service->price }}" readonly>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Notes (optionnel)</label>
                      <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Payer</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        @endforeach
      @else
        <p class="text-muted">Aucun service payant disponible.</p>
      @endif

      <h4>🆓 Services Gratuits</h4>
      @php
          $freeServices = $services->filter(fn($s) => $s->price == 0);
      @endphp

      @if($freeServices->count() > 0)
        <div class="services-list">
          @foreach($freeServices as $service)
            <div class="service-card">
              <img src="{{ asset('services/' . $service->photo) }}" alt="Service Photo">
              <div class="service-card-content">
                <p><strong>Nom:</strong> {{ $service->name }}</p>
                <p><strong>Description:</strong> {{ $service->description }}</p>
                <p><strong>Prix:</strong> {{ $service->price }} DH</p>
                <p><strong>Disponible:</strong> {{ $service->available }}</p>

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#orderModal{{ $service->id }}">
                  <i class="fas fa-gift"></i> Commander
                </button>
              </div>
            </div>
          @endforeach
        </div>
        @foreach($freeServices as $service)
          <div class="modal fade" id="orderModal{{ $service->id }}" tabindex="-1" aria-labelledby="orderModalLabel{{ $service->id }}" aria-hidden="true">
            <div class="modal-dialog">
              <form method="POST" action="{{ route('commander', $service->id) }}">
                @csrf
                <input type="hidden" name="reservation_id" value="{{ $activeReservationId }}">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="orderModalLabel{{ $service->id }}">Commander: {{ $service->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label">Notes (optionnel)</label>
                      <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Commander</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        @endforeach
      @else
        <p class="text-muted">Aucun service gratuit disponible.</p>
      @endif
    </div>

    <div class="orders" id="commandes">
      <h2>📋 Mes Commandes</h2>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Service</th>
              <th>Prix</th>
              <th>Date</th>
              <th>Statut</th>
              <th>Notes</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
              <tr>
                <td>
                  @if($order->service)
                    <div class="d-flex align-items-center">
                      <img src="{{ asset('services/' . $order->service->photo) }}"
                           alt="Service Photo"
                           class="rounded-circle me-2"
                           style="width: 40px; height: 40px; object-fit: cover;">
                      <div>
                        <strong>{{ $order->service->name }}</strong>
                      </div>
                    </div>
                  @else
                    N/A
                  @endif
                </td>
                <td>
                  @if($order->service)
                    {{ number_format($order->service->price, 2, ',', ' ') }} DH
                  @else
                    N/A
                  @endif
                </td>
                <td>
                  <div>{{ $order->created_at->format('d/m/Y') }}</div>
                  <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                </td>
                <td>
                  <span class="badge {{
                    $order->status === 'completed' ? 'done' :
                    ($order->status === 'pending' ? 'pending' : 'inprogress')
                  }}">
                    @switch($order->status)
                      @case('pending')
                        En attente
                        @break
                      @case('processing')
                        En cours
                        @break
                      @case('completed')
                        Terminé
                        @break
                      @default
                        {{ $order->status }}
                    @endswitch
                  </span>
                </td>
                <td>
                  <small>{{ $order->notes ?: 'Aucune note' }}</small>
                </td>
                <td>
                  @if($order->status === 'pending')
                    <button type="button"
                            class="btn btn-danger btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteOrderModal{{ $order->id }}">
                      <i class="fas fa-trash"></i> Supprimer
                    </button>

                    <!-- Delete Confirmation Modal -->
                    <div class="modal fade" id="deleteOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Confirmer la suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir supprimer cette commande ?</p>
                            <div class="alert alert-warning">
                              <i class="fas fa-exclamation-triangle"></i>
                              Cette action est irréversible.
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <form action="{{ route('order.destroy', $order->id) }}" method="POST" style="display: inline;">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Confirmer la suppression
                              </button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  @else
                    <button class="btn btn-secondary btn-sm" disabled>
                      <i class="fas fa-lock"></i> Verrouillé
                    </button>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  <div class="mb-2">
                    <i class="fas fa-inbox fa-3x"></i>
                  </div>
                  <p>Aucune commande trouvée.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Room Modal -->
  <div class="modal fade" id="roomModal" tabindex="-1" aria-labelledby="roomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-4">
        <div class="modal-header bg-primary text-white rounded-top-4">
          <h5 class="modal-title fw-bold" id="roomModalLabel">
            <i class="fas fa-bed me-2"></i> Informations de la Chambre
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body p-4">
          <div class="room-info">
            @if($room)
              <div class="text-center mb-4">
                <div class="room-number">
                  <span class="display-4 fw-bold text-primary">{{ $room->room_number }}</span>
                </div>
                <p class="text-muted mb-0">Numéro de chambre</p>
              </div>
              <div class="room-details">
                <div class="row g-3">
                  <div class="col-6">
                    <div class="detail-card">
                      <i class="fas fa-tag text-primary"></i>
                      <h6>Type</h6>
                      <p>{{ $room->type }}</p>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="detail-card">
                      <i class="fas fa-money-bill-wave text-primary"></i>
                      <h6>Prix par nuit</h6>
                      <p>{{ number_format($room->price_per_night, 2, ',', ' ') }} DH</p>
                    </div>
                  </div>
                </div>
              </div>
            @else
              <div class="text-center py-4">
                <i class="fas fa-exclamation-circle text-warning fa-3x mb-3"></i>
                <p class="mb-0">Aucune chambre n'est actuellement assignée.</p>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="complaintModal" tabindex="-1" aria-labelledby="complaintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-4">
        <div class="modal-header bg-warning text-white rounded-top-4">
          <h5 class="modal-title fw-bold" id="complaintModalLabel">✉️ Envoyer une Réclamation</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body p-4">
          <form action="{{ route('reclamations.store') }}" method="POST">
            @csrf
            <input type="hidden" name="client_id" value="{{ $client->id }}">

            <div class="mb-3">
              <label for="subject" class="form-label fw-semibold">Sujet <span class="text-danger">*</span></label>
              <input type="text" name="subject" id="subject" class="form-control" placeholder="Ex: Problème de chambre" required>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label fw-semibold">Votre Réclamation <span class="text-danger">*</span></label>
              <textarea name="message" id="message" class="form-control" rows="5" placeholder="Décrivez votre problème ici..." required></textarea>
            </div>

            <div class="text-center mt-4">
              <button type="submit" class="btn btn-warning px-4 py-2 fw-bold">
                📩 Soumettre la Réclamation
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Show success message
    @if(session('success'))
      const successDiv = document.createElement('div');
      successDiv.innerHTML = `
        <div style="
          position: fixed;
          top: 20px;
          right: 20px;
          background: linear-gradient(45deg, #48bb78, #38a169);
          color: white;
          padding: 16px 24px;
          border-radius: 12px;
          box-shadow: 0 8px 25px rgba(72, 187, 120, 0.3);
          z-index: 3000;
          animation: slideInRight 0.5s ease-out;
        ">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      `;

      document.body.appendChild(successDiv);

      setTimeout(() => {
        successDiv.style.animation = 'slideOutRight 0.5s ease-in';
        setTimeout(() => {
          document.body.removeChild(successDiv);
        }, 500);
      }, 3000);
    @endif

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
      @keyframes slideInRight {
        from {
          opacity: 0;
          transform: translateX(100px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }

      @keyframes slideOutRight {
        from {
          opacity: 1;
          transform: translateX(0);
        }
        to {
          opacity: 0;
          transform: translateX(100px);
        }
      }

      .service-card {
        animation: fadeInUp 0.6s ease-out;
      }

      .service-card:nth-child(1) { animation-delay: 0.1s; }
      .service-card:nth-child(2) { animation-delay: 0.2s; }
      .service-card:nth-child(3) { animation-delay: 0.3s; }
      .service-card:nth-child(4) { animation-delay: 0.4s; }

      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .card {
        animation: fadeInScale 0.8s ease-out;
      }

      .card:nth-child(1) { animation-delay: 0.1s; }
      .card:nth-child(2) { animation-delay: 0.2s; }
      .card:nth-child(3) { animation-delay: 0.3s; }
      .card:nth-child(4) { animation-delay: 0.4s; }

      @keyframes fadeInScale {
        from {
          opacity: 0;
          transform: scale(0.9);
        }
        to {
          opacity: 1;
          transform: scale(1);
        }
      }
    `;
    document.head.appendChild(style);

    document.addEventListener('DOMContentLoaded', function() {
      // Handle room link click
      const roomLink = document.querySelector('a[data-modal="room"]');
      roomLink.addEventListener('click', function(e) {
        e.preventDefault();
        const roomModal = new bootstrap.Modal(document.getElementById('roomModal'));
        roomModal.show();
      });
    });
  </script>
</body>
</html>
