<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvestmentController extends Controller
{
    public function store(Request $request, Project $project)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'investisseur',
            403
        );

        if ($project->status !== 'approuve') {
            abort(404);
        }

        if ((int) $project->user_id === (int) Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas investir dans votre propre projet.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        DB::transaction(function () use ($validated, $project) {

            // Verrouiller le projet pendant le calcul pour éviter
            // que deux investissements dépassent l'objectif.
            $lockedProject = Project::whereKey($project->id)
                ->lockForUpdate()
                ->firstOrFail();

            $remaining = (float) $lockedProject->funding_goal
                - (float) $lockedProject->amount_raised;

            $amount = round((float) $validated['amount'], 2);

            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Ce projet a déjà atteint son objectif de financement.',
                ]);
            }

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Le montant dépasse le montant restant à collecter : '
                        . number_format($remaining, 2, '.', ' ') . ' DT.',
                ]);
            }

            // Enregistrer l'investissement
            Investment::create([
                'user_id' => Auth::id(),
                'project_id' => $lockedProject->id,
                'amount' => $amount,
            ]);

            // Actualiser le montant collecté
            $lockedProject->amount_raised = round(
                (float) $lockedProject->amount_raised + $amount,
                2
            );

            $lockedProject->save();
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Votre investissement a été effectué avec succès !');
    }
}