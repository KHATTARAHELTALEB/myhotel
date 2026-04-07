<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyHotelApp - Administration')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Admin Styles -->
    <link href="{{ asset('css/admin-styles.css') }}" rel="stylesheet">

    <style>
    :root {
        --sidebar-width: 240px;
        --sidebar-bg: #243447;
        --sidebar-hover: #1b2a38;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    body {
        background-color: #f8f9fa;
    }

    .main-container {
        display: flex;
        width: 100%;
        max-width: none;
        padding: 0;
        margin: 0;
    }

    .sidebar {
        background-color: var(--sidebar-bg);
        color: white;
        width: var(--sidebar-width);
        height: 100vh;
        padding: 1.5rem 0;
        position: fixed;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar .profile {
        text-align: center;
        margin-bottom: 2rem;
        padding: 0 1.5rem;
    }

    .sidebar .profile img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin-bottom: 1rem;
        border: 3px solid rgba(255,255,255,0.2);
    }

    .sidebar .profile h6 {
        color: rgba(255,255,255,0.9);
        margin: 0;
        font-weight: 500;
    }

    .sidebar .profile p {
        color: rgba(255,255,255,0.6);
        font-size: 0.875rem;
        margin: 0;
    }

    .sidebar nav ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar nav ul li a {
        display: flex;
        align-items: center;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        padding: 0.875rem 1.5rem;
        transition: all 0.3s ease;
    }

    .sidebar nav ul li a i {
        font-size: 1.25rem;
        margin-right: 1rem;
        color: rgba(255,255,255,0.6);
        transition: all 0.3s ease;
    }

    .sidebar nav ul li a span {
        font-size: 0.9375rem;
    }

    .sidebar nav ul li:hover a,
    .sidebar nav ul li.active a {
        background-color: var(--sidebar-hover);
        color: white;
    }

    .sidebar nav ul li:hover a i,
    .sidebar nav ul li.active a i {
        color: var(--primary-color);
    }

    .sidebar .logout {
        padding: 0 1.5rem;
        margin-top: 2rem;
    }

    .sidebar .logout button {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 0.875rem 1rem;
        background: rgba(255,255,255,0.05);
        border: none;
        border-radius: 8px;
        color: #ff6b6b;
        transition: all 0.3s ease;
    }

    .sidebar .logout button i {
        font-size: 1.25rem;
        margin-right: 1rem;
    }

    .sidebar .logout button:hover {
        background: rgba(255,255,255,0.1);
    }

    .main-content {
        flex: 1;
        padding: 2rem;
        margin-left: var(--sidebar-width);
        min-height: 100vh;
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 0;
            padding: 0;
            overflow: hidden;
        }

        .main-content {
            margin-left: 0;
        }
    }
    </style>

    @yield('styles')
</head>
<body>
    <div class="main-container">
        <div class="sidebar">
            <!-- <div class="sidebar-logo">

                <h4>MyHotelApp</h4>
            </div> -->

            <div class="profile">
               
                <h6>{{ Auth::user()->name ?? 'Admin' }}</h6>
                <p>Administrateur</p>
            </div>

            <nav>
                <ul>
                    <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>Tableau de bord</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/rooms*') ? 'active' : '' }}">
                        <a href="{{ route('rooms') }}">
                            <i class="bi bi-door-closed"></i>
                            <span>Chambres</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/clients*') ? 'active' : '' }}">
                        <a href="{{ route('clients') }}">
                            <i class="bi bi-people"></i>
                            <span>Clients</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/profile') ? 'active' : '' }}">
                        <a href="{{ route('admin.profile') }}">
                            <i class="bi bi-person-circle"></i>
                            <span>Mon Profil</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/services*') ? 'active' : '' }}">
                        <a href="{{ route('services') }}">
                            <i class="bi bi-grid"></i>
                            <span>Services</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/orders*') ? 'active' : '' }}">
                        <a href="{{ route('orders') }}">
                            <i class="bi bi-cart"></i>
                            <span>Commandes</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/reservations*') ? 'active' : '' }}">
                        <a href="{{ route('reservations') }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>Réservations</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/reclamations*') ? 'active' : '' }}">
                        <a href="{{ route('reclamations') }}">
                            <i class="bi bi-exclamation-circle"></i>
                            <span>Réclamations</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/payments*') ? 'active' : '' }}">
                        <a href="{{ route('payments') }}">
                            <i class="bi bi-credit-card"></i>
                            <span>Paiements</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/statistics*') ? 'active' : '' }}">
                        <a href="{{ route('statistics') }}">
                            <i class="bi bi-graph-up"></i>
                            <span>Statistiques</span>
                        </a>
                    </li>
                    <li class="{{ Request::is('admin/staff*') ? 'active' : '' }}">
                        <a href="{{ route('admin.staff.index') }}">
                            <i class="bi bi-people"></i>
                            <span>Personnel</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="logout">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link text-danger w-100 d-flex align-items-center">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
