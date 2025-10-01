<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M.Solde - Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
        .annonce-vendre {
            display: block;
            text-decoration: none;
            background: linear-gradient(90deg, #ff4e50, #f92a23ff);
            color: white;
            font-weight: bold;
            border-radius: 8px;
            margin: 15px auto;
            max-width: 600px;
            transition: transform 1.2s, box-shadow 0.2s;
        }
        .annonce-vendre:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .annonce-vendre .container {
            padding: 10px 20px;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Annonce cliquable -->
    <a href="#" class="annonce-vendre">
        <div class="container text-center py-2">
            <strong>Tu ne l’utilises plus ?</strong> → <span>Vends-le maintenant !</span>
        </div>
    </a>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">M.Solde</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('welcome') }}" class="nav-link">Accueil</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Produits</a></li>
                    <li class="nav-item"><a href="{{ route('panier.index') }}" class="nav-link">Panier 🛒</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Bannière -->
    <div class="bg-danger text-white text-center p-5">
        <h1>Bienvenue sur M.Solde</h1>
        <p>La meilleure boutique en ligne pour vos produits électroniques 📱💻</p>
        <a href="#produits" class="btn btn-light btn-lg">Découvrir nos produits</a>
    </div>

    <!-- Produits -->
    <div class="container py-5" id="produits">
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        <h2 class="text-center mb-4">Nos Produits</h2>
        <div class="row g-4">
            @forelse($produits as $produit)
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">{{ $produit->nom }}</h5>
                            <p class="card-text">{{ $produit->description }}</p>
                            <p class="fw-bold text-primary">{{ $produit->prix }} FCFA</p>
                            <a href="{{ route('panier.ajouter', $produit->id) }}" class="btn btn-success w-100">Ajouter au panier</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Aucun produit disponible pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p>&copy; 2025 M.Solde - Tous droits réservés</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.botpress.cloud/webchat/v3.3/inject.js"></script>
<script src="https://files.bpcontent.cloud/2025/09/29/16/20250929164251-A2GCAHBL.js" defer></script>
    
</body>
</html>
