<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;

class AdminController extends Controller
{

    public function index()
    {
        return view('admin');
    }

    public function store(Request $request)
    {
        // Validation 
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:utilisateurs,email',
            'tel' => 'required|unique:utilisateurs,tel',
            'password' => 'required|min:6',
        ]);

        // Créer un utilisateur admin
        Utilisateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'tel' => $request->tel,
            'password' => bcrypt($request->password), 
            'is_admin' => true,
        ]);

        return view('admin')->with('success', 'Compte admin créé avec succès !');
    }
}
