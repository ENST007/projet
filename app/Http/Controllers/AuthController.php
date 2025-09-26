<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // inscription
    public function inscription(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'tel' => ['required', 'regex:/^\d{9}$/'],
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'tel.regex' => 'Le numéro de téléphone doit comporter exactement 9 chiffres.',
            'password.min' => 'Le mot de passe doit comporter au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne sont pas identiques.',
        ]);

        $user = Utilisateur::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'tel' => $validated['tel'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user); // connexion auto
        return redirect()->route('travail')->with('success', 'Inscription réussie !');
    }

    // connexion
    public function connexion(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if (Auth::user()->is_admin) {
                return redirect()->route('admin')->with('success', 'Connexion réussie !');
            }
            return redirect()->route('travail')->with('success', 'Connexion réussie !');
        }

    return view('erreur', ['message' => 'Compte inexistant ou mot de passe incorrect.']);
    }

   

    public function showVerificationForm()
{
    return view('auth.verification');
}

public function verifyCode(Request $request)
{
    $request->validate(['code' => 'required']);

    $user = Utilisateur::where('verification_code', $request->code)->first();

    if ($user) {
        $user->email_verified_at = now();
        $user->verification_code = null; // on supprime le code après usage
        $user->save();

        return redirect()->route('login')->with('success', 'Votre compte a été vérifié, vous pouvez vous connecter.');
    }

    return back()->withErrors(['code' => 'Code invalide.']);
}


    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}

