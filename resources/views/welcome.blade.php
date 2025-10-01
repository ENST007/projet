<!DOCTYPE html>
<html lang="fr">
<head>
  
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>M. Solde - Accueil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    
    .video-bg {
      position: relative;
      height: 100vh;
      overflow: hidden;
    }

    .video-bg video {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      transform: translate(-50%, -50%);
      z-index: -1;
      object-fit: cover;
    }

    .video-content {
      position: relative;
      z-index: 1;
      color: white;
      text-align: center;
      padding-top: 20%;
    }

    .video-content h1, .video-content p {
      text-shadow: 2px 2px 5px black;
    }

    .navbar-custom {
     
      position:flex;
    }

    .features i {
      font-size: 2rem;
      color: #ff5353;
    }

    .card img {
      height: 180px;
      object-fit: cover;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container">
      
      </button>
      <div>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-danger" href="{{ route('connexion') }}">connecter</a></li>
          <li class="nav-item ms-2"><a class="btn btn-danger" href="{{ route('inscription') }}">S'inscrire</a></li>
        </ul>
      </div>
  </div>
</nav>

  <!-- bg  -->
  <section>
    <body class=""style="position: relative; overflow-x: hidden;">
  <video  autoplay muted loop playsinline style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;z-index: -1;">
    <source src="{{ asset('video/pint5.mp4') }}" type="video/mp4">
  </video>

    <div class="video-bg">
        <div class="video-content">
          <h1>Bienvenue sur M. Solde</h1>
          <p>Produits électroniques de qualité à prix réduit</p>
          <a href="{{ route('inscription') }}" class="btn btn-danger">Voir nos offres !</a>
        </div>
    </div>
  </section>

  <section id="produits" class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-5">Nos produits</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow-sm">
            <img src="{{ asset('images/phone.jpeg') }}" class="card-img-top" alt="Smartphone">
            <div class="card-body">
              <h5 class="card-title">Smartphone</h5>
              <p class="card-text"> Profitez des derniers modèles à prix mini.</p>
              <a href="{{ route('inscription') }}" class="btn btn-outline-danger">Voir</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm">
            <img src="{{asset('images/ordi.jpeg')}}" class="card-img-top" alt="PC Portable">
            <div class="card-body">
              <h5 class="card-title"> Ordinateur portable </h5>
              <p class="card-text"> Performance et élégance pour vos tâches quotidiennes. </p>
              <a href="{{ route('inscription') }}" class="btn btn-outline-danger">Voir</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
        
          <div class="card shadow-sm">
            <img src="{{asset('images/peri.jpeg')}}" class="card-img-top" alt="Accessoires">
            <div class="card-body">
              <h5 class="card-title">Accessoires</h5>
              <p class="card-text">Chargeurs, casques, coques et plus encore.</p>
              <a href="{{ route('inscription') }}" class="btn btn-outline-danger">Voir</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 text-center bg-white">
    <div class="container">
      <h2 class="mb-4">Pourquoi choisir M. Solde ?</h2>
      <div class="row g-4 features">
        <div class="col-md-4">
          <i class="bi bi-scooter"></i>
          <h5 class="mt-2">Livraison rapide</h5>
          <p>Recevez vos produits en un temps record.</p>
        </div>
        <div class="col-md-4">
          <i class="bi bi-shield-lock"></i>
          <h5 class="mt-2">Paiement sécurisé</h5>
          <p>Vos transactions sont protégées à 100%.</p>
        </div>
        <div class="col-md-4">
          <i class="bi bi-tags"></i>
          <h5 class="mt-2">Meilleurs prix</h5>
          <p>Des remises jusqu'à 70% sur nos produits.</p>
        </div>
      </div>
    </div>
    <div classe="col-md-4">
        <i class="bi bi-tags"></i>

    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3">
    © 2025 M. Solde - Tous droits réservés
  </footer>

  <!-- JS Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
      
   
</body>
</html>
