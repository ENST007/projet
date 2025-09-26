<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    
  </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100" style='background-image: url("{{ asset('images/connexion.jpg') }}"); background-size: cover;'>

  <form action="/connexion" method="POST" class="p-4 border rounded bg-transparent shadow-sm text-white" style="min-width: 300px;">
    @csrf
    <h4 class="mb-3 text-center">Connexion</h4>
    <div class="mb-3">
      

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" required autofocus>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Mot de passe</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
  </form>

</body>
</html>