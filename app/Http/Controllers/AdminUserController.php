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
        $this->authorizeAdmin();

        $query = User::whereIn('role', ['entrepreneur', 'investisseur']);

        // Recherche par nom ou email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filtrer par rôle
        if ($request->filled('role')) {
            if (in_array($request->role, ['entrepreneur', 'investisseur'])) {
                $query->where('role', $request->role);
            }
        }

        // Filtrer par statut
        if ($request->filled('status')) {
            if ($request->status === 'actif') {
                $query->where('is_active', true);
            } elseif ($request->status === 'desactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query->latest()->paginate(10)->withQueryString();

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
        $this->authorizeAdmin();

        // L'administration ne concerne ici que les entrepreneurs
        // et les investisseurs.
        if (!in_array($user->role, ['entrepreneur', 'investisseur'])) {
            abort(404);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $message = $user->is_active
            ? 'Le compte a été réactivé avec succès.'
            : 'Le compte a été désactivé avec succès.';

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }

    /**
     * Vérifier que l'utilisateur connecté est administrateur.
     */
    private function authorizeAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Accès réservé à l’administrateur.');
        }
    }
}
