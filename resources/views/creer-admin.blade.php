<!DOCTYPE html>
<html>
<head>
    <title>Créer un admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            padding: 25%;
            background-color: rgb(138, 219, 219);
        }
        input {
            padding: 10px;
            margin: 5px 0;
            width: 300px;
        }
        button {
            padding: 10px 20px;
            background-color: #df4949;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #73d4ec;
            transition: all 1.3s ease;
        }
        .h1 {
            color: #6b1b1b;
            font-family: 'Times New Roman', Times, serif;
        }
        .h1:hover {
            color: #49c1df;
            transition: all 1.3s ease;
        }
        .container {
            border: 2px solid #94a6b3;
            padding: 20px;
            display: inline-block;
            
        }
        
    
    </style>
</head>
<body style="background-image: none;">

    <div class="container">
    <h1 class="h1">Créer un compte Administrateur</h1>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/creer-admin" method="POST">
        @csrf
        <input type="text" name="nom" placeholder="Nom" value="{{ old('nom') }}" required><br><br>
        <input type="text" name="prenom" placeholder="Prénom" value="{{ old('prenom') }}" required><br><br>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required><br><br>
        <input type="text" name="tel" placeholder="Téléphone" value="{{ old('tel') }}" required><br><br>
        <input type="password" name="password" placeholder="Mot de passe" required><br><br>
        <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required><br><br>
        <button type="submit">Créer Admin</button>
    </form>
</body>
</html>
