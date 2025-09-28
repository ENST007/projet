<?php

// Routes admin produits
use App\Http\Controllers\ProduitController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/produits', [ProduitController::class, 'index'])->name('produits.index');
    Route::get('/dashboard/produits/create', [ProduitController::class, 'create'])->name('produits.create');
    Route::post('/dashboard/produits', [ProduitController::class, 'store'])->name('produits.store');
    Route::get('/dashboard/produits/{produit}/edit', [ProduitController::class, 'edit'])->name('produits.edit');
    Route::put('/dashboard/produits/{produit}', [ProduitController::class, 'update'])->name('produits.update');
    Route::delete('/dashboard/produits/{produit}', [ProduitController::class, 'destroy'])->name('produits.destroy');
});




use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/inscription', function () {
    return view('inscription');
})->name('inscription');

    Route::get('/connexion', function () {
    return view('connexion');
})->name('connexion');

use App\Http\Controllers\AuthController;

// inscription
Route::post('/inscription', [AuthController::class, 'inscription'])->name('inscription');

// connexion
Route::post('/connexion', [AuthController::class, 'connexion'])->name('connexion');

// déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Models\Produit;

Route::get('/travail', function () {
    $produits = Produit::all();
    return view('travail', compact('produits'));
})->name('travail');

Route::get('/admin', function () {
    return view('admin');
})->name('admin');

Route::get('/creer-admin', function () {
    return view('creer-admin');
})->name('creer-admin');

Route::post('/creer-admin', function (\Illuminate\Http\Request $request) {
    
    
    $validated = $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'tel' => ['required', 'regex:/^\d{9}$/'],
        'email' => 'required|email|unique:utilisateurs,email',
        'password' => 'required|min:8|confirmed',
    ], [
        'tel.regex' => 'Le numéro de téléphone doit comporter exactement 9 chiffres😅😅.',
        'password.min' => 'Le mot de passe doit comporter au moins 8 caractères😅😅.',
        'password.confirmed' => 'Les mots de passe ne sont pas identiques.😅😅',
    ]);

    // Création de l'admin
    $admin = new App\Models\Utilisateur();
    $admin->nom = $validated['nom'];
    $admin->prenom = $validated['prenom'];
    $admin->tel = $validated['tel'];
    $admin->email = $validated['email'];
    $admin->password = bcrypt($validated['password']);
    $admin->is_admin = true;
    $admin->save();

    return redirect()->route('admin')->with('success', 'Administrateur créé avec succès.');
})->name('creer-admin.post');
use App\Http\Controllers\PanierController;

Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::get('/panier/ajouter/{id}', [PanierController::class, 'ajouter'])->name('panier.ajouter');
Route::post('/panier/mettreAJour/{id}', [PanierController::class, 'mettreAJour'])->name('panier.mettreAJour');
Route::get('/panier/supprimer/{id}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
Route::get('/panier/vider', [PanierController::class, 'vider'])->name('panier.vider');

// ...existing code...
use App\Http\Controllers\CommandeController;
Route::post('/commande/valider', [CommandeController::class, 'valider'])->name('commande.valider');