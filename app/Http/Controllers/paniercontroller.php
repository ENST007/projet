<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class PanierController extends Controller
{
    // Afficher le panier
    public function index()
    {
       $panier = session()->get('panier', []); // récupérer le panier
         return view('panier', compact('panier'));
    }

    // Ajouter un produit au panier
    public function ajouter($id)
    {
        $produit = Produit::findOrFail($id);
        $panier = session()->get('panier', []);

        if(isset($panier[$id])) {
            $panier[$id]['quantite']++;
        } else {
            $panier[$id] = [
                "nom" => $produit->nom,
                "quantite" => 1,
                "prix" => $produit->prix,
                "image" => $produit->image
            ];
        }

        session()->put('panier', $panier);

        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }

    // Mettre à jour la quantité
    public function mettreAJour(Request $request, $id)
    {
        $panier = session()->get('panier', []);

        if(isset($panier[$id])) {
            $panier[$id]['quantite'] = $request->quantite;
            session()->put('panier', $panier);
            return redirect()->back()->with('success', 'Quantité mise à jour !');
        }

        return redirect()->back()->with('error', 'Produit introuvable dans le panier !');
    }

    // Supprimer un produit du panier
    public function supprimer($id)
    {
        $panier = session()->get('panier', []);

        if(isset($panier[$id])) {
            unset($panier[$id]);
            session()->put('panier', $panier);
            return redirect()->back()->with('success', 'Produit supprimé !');
        }

        return redirect()->back()->with('error', 'Produit introuvable dans le panier !');
    }

    // Vider le panier
    public function vider()
    {
        session()->forget('panier');
        return redirect()->back()->with('success', 'Panier vidé !');
    }
}
