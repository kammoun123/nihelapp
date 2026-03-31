<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Système de Gestion')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f3, #8e9eab);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background-color: #ffffffcc;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .main-content {
            padding: 2rem;
        }

        footer {
            text-align: center;
            padding: 1rem;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-light px-4">
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
            <i class="fas fa-home me-2"></i>Gestion Pro
        </a>
        <button 
            class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" 
            aria-controls="navbarNav" 
            aria-expanded="false" 
            aria-label="Basculer la navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse mt-2 mt-lg-0" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('clients.index') }}">Clients</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('factures.index') }}">Factures</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('visite-merch.index') }}">Visite Merch</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('visite-promotrice.index') }}">Visite Promo</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('produits.index') }}">Produits</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('echantillons.index') }}">Échantillons</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('produits-marketing.index') }}">Produits Marketing</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('synthese.index') }}">Synthèse</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container main-content bg-white rounded shadow-sm mt-4">
        @yield('content')
    </div>

    <!-- Pied de page -->
    <footer class="mt-5">
        © {{ date('Y') }} - Application de gestion professionnelle
    </footer>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
