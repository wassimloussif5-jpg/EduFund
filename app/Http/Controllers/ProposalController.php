<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function store(Request $request, Project $project)
    {
        if (Auth::user()->role !== 'investisseur') {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'message' => 'nullable|string|max:2000',
        ]);

        Proposal::create([
            'project_id' => $project->id,
            'investor_id' => Auth::id(),
            'amount' => $validated['amount'],
            'message' => $validated['message'] ?? null,
            'status' => 'en_attente',
        ]);

        return back()->with(
            'success',
            'Votre proposition a été envoyée avec succès.'
        );
    }
}
