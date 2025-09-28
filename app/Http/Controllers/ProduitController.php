<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit; 
class ProduitController extends Controller
{
    // Affiche tous les produits
    public function index()
    {
        $produits = Produit::all();
        return view('produits.index', compact('produits'));
    }

    // Affiche le formulaire pour créer un produit
    public function create()
    {
        return view('produits.create');
    }

    // Stocke un nouveau produit dans la base de données
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        Produit::create($data);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit créé avec succès.');
    }

    // Affiche un produit spécifique
    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }

    // Affiche le formulaire pour éditer un produit
    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    // Met à jour un produit dans la base de données
    public function update(Request $request, Produit $produit)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prix' => 'required|numeric',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $produit->nom = $request->nom;
    $produit->prix = $request->prix;
    $produit->description = $request->description;

    
    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image si elle existe
        if ($produit->image && \Storage::exists('public/'.$produit->image)) {
            \Storage::delete('public/'.$produit->image);
        }

        // Sauvegarder la nouvelle image
        $path = $request->file('image')->store('produits', 'public');
        $produit->image = $path;
    }

    $produit->save();

    return redirect()->route('produits.index')
        ->with('success', 'Produit modifié avec succès.');
}

    // Supprime un produit
    public function destroy(Produit $produit)
    {
        $produit->delete();

        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé avec succès.');
    }
}
