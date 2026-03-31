<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord | Système de Gestion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f3, #8e9eab);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 1rem;
            padding: 3rem;
            max-width: 800px;
            width: 100%;
            background-color: #ffffffcc;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .btn-custom {
            width: 250px;
            height: 60px;
            font-size: 17px;
            border-radius: 30px;
        }
        .logo {
            width: 80px;
            margin-bottom: 15px;
        }
        h1 {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="position-absolute top-0 end-0 p-3">
    <span class="me-3">Connecté en tant que <strong>{{ Auth::user()->name }}</strong></span>
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">Déconnexion</button>
    </form>
</div>

<div class="card text-center">
    <img src="https://img.icons8.com/fluency/96/business.png" alt="Logo" class="logo">
    <h1 class="mb-3">Tableau de Bord</h1>
    <p class="text-muted mb-4">Système de gestion professionnelle</p>

    <div class="d-flex justify-content-center gap-4 flex-wrap">
        <a href="{{ route('clients.index') }}" class="btn btn-primary btn-custom">
            <i class="fas fa-users me-2"></i> Gestion Clients
        </a>
        <a href="{{ route('factures.index') }}" class="btn btn-success btn-custom">
            <i class="fas fa-file-invoice me-2"></i> Gestion Factures
        </a>
        <a href="{{ route('visite-merch.index') }}" class="btn btn-warning btn-custom">
            <i class="fas fa-store me-2"></i> Visite Merch
        </a>
        <a href="{{ route('produits.index') }}" class="btn btn-info btn-custom">
            <i class="fas fa-box me-2"></i> Gestion Produits
        </a>
        <a href="{{ route('produits-marketing.index') }}" class="btn btn-info btn-custom">
            <i class="fas fa-bullhorn me-2"></i> Produits Marketing
        </a>
        <a href="{{ route('echantillons.index') }}" class="btn btn-secondary btn-custom">
            <i class="fas fa-box-open me-2"></i> Échantillons
        </a>
        <a href="{{ route('visite-promotrice.index') }}" class="btn btn-danger btn-custom">
            <i class="fas fa-user-check me-2"></i> Visite Promotrices
        </a>
        <a href="{{ route('synthese.index') }}" class="btn btn-dark btn-custom">
            <i class="fas fa-chart-line me-2"></i> Synthèse
        </a>
    </div>

    <footer class="mt-4 text-muted small">
        © {{ date('Y') }} - Application de gestion professionnelle
    </footer>
</div>

</body>
</html>
