<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Investment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ESPACE ENTREPRENEUR
        if ($user->role === 'entrepreneur') {

            $projects = Project::where('user_id', $user->id)
                ->with(['investments.user'])
                ->withCount('investments')
                ->get();

            $totalProjects = $projects->count();
            $totalRaised = $projects->sum('amount_raised');

            $investments = $projects
                ->flatMap(fn ($project) => $project->investments)
                ->sortByDesc('created_at')
                ->values();

            $totalInvestments = $investments->count();

            $totalInvestors = $investments
                ->pluck('user_id')
                ->unique()
                ->count();

            $pendingProjects = $projects
                ->where('status', 'en_attente')
                ->count();

            return view('dashboard.entrepreneur', compact(
                'user',
                'projects',
                'investments',
                'totalProjects',
                'totalRaised',
                'totalInvestments',
                'totalInvestors',
                'pendingProjects'
            ));
        }

        // ESPACE INVESTISSEUR
        if ($user->role === 'investisseur') {

            $investments = Investment::where('user_id', $user->id)
                ->with('project')
                ->latest()
                ->get();

            $totalInvested = $investments->sum('amount');

            $totalProjectsFunded = $investments
                ->pluck('project_id')
                ->unique()
                ->count();

            $projects = Project::where('status', 'approuve')
                ->latest()
                ->take(3)
                ->get();

            return view('dashboard.index', [
                'user' => $user,
                'title' => 'Espace Investisseur',
                'description' => 'Découvrez des projets et gérez vos investissements.',
                'investments' => $investments,
                'totalInvested' => $totalInvested,
                'totalProjectsFunded' => $totalProjectsFunded,
                'projects' => $projects,
            ]);
        }

        // ESPACE ADMINISTRATEUR
        if ($user->role === 'admin') {
            return redirect()->route('admin.projects.index');
        }

        abort(403, 'Rôle non autorisé.');
    }
}
