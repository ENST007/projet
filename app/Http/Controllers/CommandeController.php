<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Produit;

class CommandeController extends Controller
{
    public function valider(Request $request)
    {
        $panier = session()->get('panier', []);
        if (empty($panier)) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide.');
        }
        // Ici, tu peux enregistrer la commande en base si tu as une table Commandes
        // Pour l'instant, on vide juste le panier et affiche un message de succès
        session()->forget('panier');
        return redirect()->route('panier.index')->with('success', 'Commande passée avec succès !');
    }
}
