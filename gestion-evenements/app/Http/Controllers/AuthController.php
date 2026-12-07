<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Afficher la page d'inscription
    public function showRegister()
    {
        return view('auth.register');
    }

    // Enregistrer un nouvel utilisateur
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'participant',
        ]);

        Auth::login($user);

        return redirect('/')->with(
            'success',
            'Inscription réussie !'
        );
    }
    // Afficher la page de connexion
public function showLogin()
{
    return view('auth.login');
}

// Connecter un utilisateur
public function login(Request $request)
{
    // Vérifier les données
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Vérifier les identifiants
    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        return redirect('/')->with(
            'success',
            'Connexion réussie !'
        );
    }

    return back()->withErrors([
        'email' => 'Email ou mot de passe incorrect.',
    ])->onlyInput('email');
}

// Déconnecter l'utilisateur
public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}
}