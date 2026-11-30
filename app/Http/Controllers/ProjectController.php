<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // ENTREPRENEUR : afficher ses projets
    public function index()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'entrepreneur',
            403
        );

        $projects = Project::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    // INVESTISSEUR : explorer les projets publiés
    public function explore(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'investisseur',
            403
        );

        $query = Project::with('user')
            ->where('status', 'approuve');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $projects = $query->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Project::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('projects.explore', compact(
            'projects',
            'categories'
        ));
    }

    // AFFICHER LES DETAILS D'UN PROJET
    public function show(Project $project)
    {
        abort_unless(
            Auth::check()
            && in_array(Auth::user()->role, ['investisseur', 'admin']),
            403
        );

        if ($project->status !== 'approuve') {
            abort(404);
        }

        $project->load('user');

        return view('projects.show', compact('project'));
    }

    // ENTREPRENEUR : formulaire de création
    public function create()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'entrepreneur',
            403
        );

        return view('projects.create');
    }

    // ENTREPRENEUR : publier directement un projet
    public function store(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'entrepreneur',
            403
        );

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'funding_goal' => ['required', 'numeric', 'min:1'],
        ]);

        Project::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'funding_goal' => $validated['funding_goal'],
            'amount_raised' => 0,
            'status' => 'approuve',
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Votre projet a été publié avec succès !');
    }

    // ENTREPRENEUR : modifier un projet
    public function edit(Project $project)
    {
        $this->authorizeProject($project);

        return view('projects.edit', compact('project'));
    }

    // ENTREPRENEUR : mettre à jour un projet
    public function update(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'funding_goal' => ['required', 'numeric', 'min:1'],
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Votre projet a été modifié avec succès !');
    }

    // ENTREPRENEUR : supprimer un projet
    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Votre projet a été supprimé.');
    }

    // ADMIN : afficher tous les projets
   
public function adminIndex()
{
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    $activeUsers = \App\Models\User::whereIn('role', [
        'entrepreneur',
        'investisseur'
    ])
        ->where('is_active', true)
        ->count();

    $inactiveUsers = \App\Models\User::whereIn('role', [
        'entrepreneur',
        'investisseur'
    ])
        ->where('is_active', false)
        ->count();

    $approvedCount = \App\Models\Project::where(
        'status',
        'approuve'
    )->count();

    $projects = \App\Models\Project::with('user')
        ->latest()
        ->paginate(10);

    return view('admin.projects.index', compact(
        'activeUsers',
        'inactiveUsers',
        'approvedCount',
        'projects'
    ));
}

    // Vérifier que le projet appartient à l'entrepreneur connecté
    private function authorizeProject(Project $project)
    {
        abort_unless(
            Auth::check()
            && Auth::user()->role === 'entrepreneur'
            && (int) $project->user_id === (int) Auth::id(),
            403,
            'Vous ne pouvez pas modifier ce projet.'
        );
    }

    // Vérifier le rôle administrateur
    private function authorizeAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            "Accès réservé à l'administrateur."
        );
    }
}
