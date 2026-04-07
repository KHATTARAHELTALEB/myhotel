<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyHotelApp - Espace Client</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #C0A080;
            --primary-dark: #A88B6B;
            --primary-light: #D4BBA3;
            --secondary-color: #243447;
            --text-color: #2C3E50;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            margin: 0;
            background-color: #F5F5F5;
            position: relative;
            overflow-x: hidden;
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
        }

        .login-side {
            width: 50%;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            background-color: white;
        }

        .hotel-side {
            width: 50%;
            position: relative;
            background: url('{{ asset("img/hotel-room.jpg") }}') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .hotel-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(36, 52, 71, 0.95) 0%, rgba(192, 160, 128, 0.8) 100%);
            z-index: 1;
        }

        .hotel-content {
            position: relative;
            z-index: 2;
            max-width: 500px;
        }

        .hotel-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .hotel-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            text-align: left;
        }

        .features-list li {
            display: flex;
            align-items: center;
            font-size: 1rem;
        }

        .features-list li i {
            margin-right: 0.75rem;
            color: var(--primary-color);
            font-size: 1.25rem;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }

        .login-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .login-header img {
            height: 150px;
            width: 200px;
            margin-bottom: 1.5rem;
        }

        .login-header h4 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
            font-size: 2rem;
            margin: 0;
            font-weight: 600;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 2rem;
        }

        .welcome-text h5 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            color: #666;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            color: var(--text-color);
            font-weight: 500;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control {
            border: 2px solid #E5E5E5;
            border-radius: 12px;
            padding: 0.8rem 1rem 0.8rem 3rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #F8F9FA;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(192, 160, 128, 0.1);
            background-color: white;
        }

        .form-icon {
            position: absolute;
            left: 1rem;
            top: 2.3rem;
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-weight: 600;
            width: 100%;
            color: white;
            font-size: 1rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(168, 139, 107, 0.2);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(168, 139, 107, 0.3);
        }

        .btn-login i {
            margin-right: 0.5rem;
            font-size: 1.1rem;
        }

        .form-check {
            margin-top: 1rem;
        }

        .form-check-label {
            color: #666;
            font-size: 0.9rem;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        @media (max-width: 992px) {
            .page-wrapper {
                flex-direction: column;
            }

            .login-side, .hotel-side {
                width: 100%;
            }

            .hotel-side {
                min-height: 400px;
                order: -1;
            }

            .login-container {
                padding: 2rem 1.5rem;
            }

            .features-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hotel-content h2 {
                font-size: 2rem;
            }

            .login-header img {
                height: 60px;
            }

            .login-header h4 {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="login-side">
            <div class="login-container">
                <div class="login-header">
                    <img src="{{ asset('img/logo.jpg') }}" alt="MyHotelApp Logo" width="100">
                    
                </div>

                <div class="welcome-text">
                    <h5>Bienvenue</h5>
                    <p>Connectez-vous à votre espace client pour gérer vos réservations</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('client.login.submit') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Numéro de passeport</label>
                        <i class="bi bi-person-badge form-icon"></i>
                        <input type="text" name="passport_number" class="form-control" placeholder="Entrez votre numéro de passeport" required autofocus>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Numéro de téléphone</label>
                        <i class="bi bi-phone form-icon"></i>
                        <input type="tel" name="phone" class="form-control" placeholder="Entrez votre numéro de téléphone" required>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>

                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Se connecter
                    </button>
                </form>
            </div>
        </div>

        <div class="hotel-side">
            <div class="hotel-content">
                <h2>Votre séjour de luxe commence ici</h2>
                <p>Découvrez une expérience hôtelière exceptionnelle avec des services personnalisés et un confort inégalé.</p>
                
                <ul class="features-list">
                    <li><i class="bi bi-check2-circle"></i> Réservations en ligne</li>
                    <li><i class="bi bi-check2-circle"></i> Service 24/7</li>
                    <li><i class="bi bi-check2-circle"></i> Chambres luxueuses</li>
                    <li><i class="bi bi-check2-circle"></i> Restaurant gastronomique</li>
                    <li><i class="bi bi-check2-circle"></i> Spa & Bien-être</li>
                    <li><i class="bi bi-check2-circle"></i> Connexion Wi-Fi gratuite</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
