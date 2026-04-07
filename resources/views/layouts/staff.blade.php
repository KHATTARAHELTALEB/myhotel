<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Personnel - {{ config('app.name') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    :root {
        --sidebar-width: 250px;
        --primary-color: #0d6efd;
        --sidebar-bg: #343a40;
        --sidebar-hover: #2c3136;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: var(--sidebar-width);
        background: var(--sidebar-bg);
        padding: 1rem;
        overflow-y: auto;
        z-index: 1000;
    }

    .sidebar .brand {
        display: flex;
        align-items: center;
        color: white;
        text-decoration: none;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .sidebar .brand i {
        font-size: 1.5rem;
        margin-right: 0.5rem;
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
        margin-left: var(--sidebar-width);
        min-height: 100vh;
        padding: 1rem;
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
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="{{ route('staff.dashboard') }}" class="brand">
                <i class="bi bi-building"></i>
                <span>Hotel Management</span>
            </a>

            <div class="sidebar-menu">
                <ul class="menu">
                    <li class="sidebar-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('staff.dashboard') }}" class='sidebar-link'>
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    @if(auth()->guard('staff')->user()->hasPermission('manage_bookings'))
                    <li class="sidebar-item {{ request()->routeIs('staff.reservations*') ? 'active' : '' }}">
                        <a href="{{ route('staff.reservations') }}" class='sidebar-link'>
                            <i class="bi bi-calendar-check-fill"></i>
                            <span>Réservations</span>
                        </a>
                    </li>
                    @endif

                    @if(auth()->guard('staff')->user()->hasPermission('manage_clients'))
                    <li class="sidebar-item {{ request()->routeIs('staff.clients*') ? 'active' : '' }}">
                        <a href="{{ route('staff.clients') }}" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Clients</span>
                        </a>
                    </li>
                    @endif

                    @if(auth()->guard('staff')->user()->hasPermission('view_rooms'))
                    <li class="sidebar-item {{ request()->routeIs('staff.rooms*') ? 'active' : '' }}">
                        <a href="{{ route('staff.rooms') }}" class='sidebar-link'>
                            <i class="bi bi-door-closed-fill"></i>
                            <span>Chambres</span>
                        </a>
                    </li>
                    @endif

                    @if(auth()->guard('staff')->user()->hasPermission('view_services'))
                    <li class="sidebar-item {{ request()->routeIs('staff.services*') ? 'active' : '' }}">
                        <a href="{{ route('staff.services') }}" class='sidebar-link'>
                            <i class="bi bi-gear-fill"></i>
                            <span>Services</span>
                        </a>
                    </li>
                    @endif

                    <li class="sidebar-item {{ request()->routeIs('staff.profile*') ? 'active' : '' }}">
                        <a href="{{ route('staff.profile') }}" class='sidebar-link'>
                            <i class="bi bi-person-fill"></i>
                            <span>Mon Profil</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <form action="{{ route('staff.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="sidebar-link btn btn-link w-100 text-start">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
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
