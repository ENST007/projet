<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M.Solde - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">M.Solde Admin</a>
            <div class="ms-auto d-flex align-items-center">
                <a href="#" class="btn btn-outline-light me-3">🔔 Notifications <span class="badge bg-danger">3</span></a>
                <a href="#" class="btn btn-light">Profil</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-2 bg-dark text-white p-3 vh-100">
                <h5 class="text-center mb-4">Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="#" class="nav-link text-white">📦 Produits & Stocks</a></li>
                    <li class="nav-item"><a href="#" class="nav-link text-white">👥 Utilisateurs</a></li>
                    <li class="nav-item"><a href="#" class="nav-link text-white">⚙️ Paramètres Profil</a></li>
                    <li class="nav-item"><a href="#" class="nav-link text-white">🔔 Notifications</a></li>
                    <li class="nav-item"><a href="{{route('welcome')}}" class="nav-link text-white">🚪 Déconnexion</a></li>
                </ul>
            </div>

            <!-- Contenu principal -->
            <div class="col-md-10 p-4">

                <h2 class="mb-4">Tableau de Bord Administrateur</h2>

                <div class="row g-4">
                    <!-- Produits -->
                    <div class="col-md-3">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h5 class="card-title">Produits</h5>
                                <p class="card-text">Gérer les stocks et les articles.</p>
                                <a href="{{ route('dashboard.produits') }}" class="btn btn-primary">Voir</a>
                            </div>
                        </div>
                    </div>

                    <!-- Utilisateurs -->
                    <div class="col-md-3">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h5 class="card-title">Utilisateurs</h5>
                                <p class="card-text">Consulter et gérer les comptes.</p>
                                <a href="#" class="btn btn-success">Voir</a>
                            </div>
                        </div>
                    </div>

                    <!-- Profil -->
                    <div class="col-md-3">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h5 class="card-title">Profil</h5>
                                <p class="card-text">Modifier les informations admin.</p>
                                <a href="#" class="btn btn-warning">Voir</a>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div class="col-md-3">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h5 class="card-title">Notifications</h5>
                                <p class="card-text">Voir les alertes et messages.</p>
                                <a href="#" class="btn btn-danger">Voir</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section stats -->
                <div class="row mt-5">
                    <h4>📊 Stati
