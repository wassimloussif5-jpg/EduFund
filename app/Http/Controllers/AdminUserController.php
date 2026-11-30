<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    /**
     * Afficher et rechercher les utilisateurs.
     */
    public function index(Request $request)
    {
        // Vérifier que l'utilisateur connecté est administrateur
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Accès réservé à l administrateur.');
        }

        // Statistiques globales
        $totalUsers = User::whereIn('role', [
            'entrepreneur',
            'investisseur'
        ])->count();

        $activeUsers = User::whereIn('role', [
            'entrepreneur',
            'investisseur'
        ])->where('is_active', true)->count();

        $inactiveUsers = User::whereIn('role', [
            'entrepreneur',
            'investisseur'
        ])->where('is_active', false)->count();

        // Requête des utilisateurs
        $query = User::whereIn('role', [
            'entrepreneur',
            'investisseur'
        ]);

        // Recherche par nom ou email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtrer par rôle
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filtrer par statut
        if ($request->status === 'actif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'desactive') {
            $query->where('is_active', false);
        }

        // Résultats avec pagination
        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'inactiveUsers'
        ));
    }

    /**
     * Activer ou désactiver un compte.
     */
    public function toggleStatus(User $user)
    {
        // Vérifier le rôle administrateur
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Accès réservé à l administrateur.');
        }

        // Empêcher la modification d'un compte administrateur
        if ($user->role === 'admin') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Impossible de modifier un compte administrateur.');
        }

        // Inverser le statut
        $user->is_active = !$user->is_active;
        $user->save();

        $message = $user->is_active
            ? 'Le compte de ' . $user->name . ' a été activé.'
            : 'Le compte de ' . $user->name . ' a été désactivé.';

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }
}
