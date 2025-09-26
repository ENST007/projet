<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur de connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-danger-subtle">
    <div class="p-5 rounded shadow bg-white text-center">
        <h2 class="text-danger mb-4">Erreur de connexion</h2>
        <p>{{ $message ?? 'Compte inexistant ou mot de passe incorrect.' }}</p>
        <a href="{{ route('connexion') }}" class="btn btn-danger mt-3">Retour au formulaire</a>
    </div>
</body>
</html>
