<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription – M. Solde</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <style>
    body {
      position: relative;
      overflow-x: hidden;
      min-height: 100vh;
      background-image: url('{{ asset('images/connexion.jpg') }}'); 
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }

    .invalid-feedback {
      color: blue !important; 
    }

    .is-invalid {
      border-color: blue !important; 
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important; 
    }
  </style>
</head>
<body class="py-5">
  <div class="container mt-5 py-5" style="min-height: 100vh; position: relative; z-index: 1;">
    <div class="mx-auto p-4 border rounded shadow bg-transparent text-white" style="max-width: 500px; backdrop-filter: blur(3px); background-color: rgba(0, 0, 0, 0.5);">
      
      <p class="text-center mb-4">Créez votre compte pour profiter de nos services.</p>
      <h2 class="text-center mb-4">Inscription</h2>

      <form action="/inscription" method="POST">
        @csrf
        <div class="mb-3">
          <label for="nom" class="form-label">Nom</label>
          <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" required autofocus>
          @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="prenom" class="form-label">Prénom</label>
          <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom" name="prenom" value="{{ old('prenom') }}" required>
          @error('prenom')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="tel" class="form-label">Téléphone</label>
          <input type="tel" class="form-control @error('tel') is-invalid @enderror" id="tel" name="tel" value="{{ old('tel') }}" required>
          @error('tel')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
          <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required>
          @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mt-4">
          <button type="submit" class="btn btn-outline-danger w-100">S'inscrire</button>
          <a href="{{ route('connexion') }}" class="d-block mt-3 text-white text-decoration-none text-center">Déjà inscrit ? Connectez-vous</a>
        </div>
      </form>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
