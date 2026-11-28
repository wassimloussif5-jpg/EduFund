<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Espace Entrepreneur
        if ($user->role === 'entrepreneur') {
            return view('dashboard.entrepreneur', compact('user'));
        }

        // Espace Investisseur
        if ($user->role === 'investisseur') {
            return view('dashboard.index', [
                'user' => $user,
                'title' => 'Espace Investisseur',
                'description' => 'Découvrez des projets et gérez vos propositions de financement.',
            ]);
        }

        // Espace Administrateur
        if ($user->role === 'admin') {
            return redirect()->route('admin.projects.index');
        }

        abort(403, 'Rôle non autorisé.');
    }
}
