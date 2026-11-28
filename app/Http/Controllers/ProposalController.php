<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    // INVESTISSEUR : envoyer une proposition
    public function store(Request $request, Project $project)
    {
        // Vérifier le rôle
        abort_unless(
            Auth::user()->role === 'investisseur',
            403,
            'Accès réservé aux investisseurs.'
        );

        // Vérifier que le projet est approuvé
        abort_unless($project->status === 'approuve', 404);

        // Empêcher l'investisseur de proposer sur son propre projet
        abort_if(
            $project->user_id === Auth::id(),
            403,
            'Vous ne pouvez pas investir dans votre propre projet.'
        );

        // Calculer le montant restant
        $remaining = max(
            0,
            (float) $project->funding_goal - (float) $project->amount_raised
        );

        abort_if($remaining <= 0, 403, 'Ce projet a atteint son objectif.');

        // Valider les données
        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:1',
                'max:' . $remaining,
            ],
            'message' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        // Enregistrer la proposition
        Proposal::create([
            'project_id' => $project->id,
            'investor_id' => Auth::id(),
            'amount' => $validated['amount'],
            'message' => $validated['message'] ?? null,
            'status' => 'en_attente',
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Votre proposition a été envoyée avec succès. Elle est en attente de validation.');
    }
}
