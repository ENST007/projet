<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vérification du compte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
    <h4 class="mb-3 text-center">Vérification du compte</h4>
    <p class="text-muted text-center">Un code a été envoyé à votre email. Entrez-le pour activer votre compte.</p>

    {{-- Afficher les erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire de vérification --}}
    <form method="POST" action="{{ route('verify.code') }}">
        @csrf
        <div class="mb-3">
            <label for="code" class="form-label">Code de vérification</label>
            <input type="text" name="code" id="code" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Valider</button>
    </form>
</div>

</body>
</html>
