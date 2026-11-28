<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Afficher la page d'inscription
    public function showRegister()
    {
        return view('auth.register');
    }

    // Traiter l'inscription
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:entrepreneur,investisseur'],
        ]);

        // Créer le compte utilisateur
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Connecter automatiquement le nouvel utilisateur
        Auth::login($user);

        // Régénérer la session pour sécuriser la connexion
        $request->session()->regenerate();

        // Rediriger vers le tableau de bord
        return redirect()->route('dashboard')
            ->with('success', 'Bienvenue sur EduFund ! Votre compte a été créé.');
    }

    // Afficher la page de connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Traiter la connexion
   
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    // Vérifier si le compte existe et s'il est actif
    $user = \App\Models\User::where('email', $credentials['email'])->first();

    if ($user && !$user->is_active) {
        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Votre compte a été désactivé par l’administrateur.',
            ]);
    }

    // Vérifier les identifiants
    if (Auth::attempt($credentials)) {

        // Régénérer la session après connexion
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Bienvenue sur votre espace EduFund !');
    }

    return back()
        ->withInput($request->only('email'))
        ->withErrors([
            'email' => 'Adresse e-mail ou mot de passe incorrect.',
        ]);
}
    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalider la session
        $request->session()->invalidate();

        // Générer un nouveau jeton CSRF
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Vous êtes déconnecté.');
    }
}