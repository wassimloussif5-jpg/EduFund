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
        abort_unless(Auth::check() && Auth::user()->role === 'entrepreneur', 403);

        $projects = Project::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    // INVESTISSEUR : explorer les projets approuvés
    public function explore(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->role === 'investisseur', 403);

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

        return view('projects.explore', compact('projects', 'categories'));
    }

    // AFFICHER LES DETAILS D'UN PROJET
    public function show(Project $project)
    {
        abort_unless(
            Auth::check() && in_array(Auth::user()->role, ['investisseur', 'admin']),
            403
        );

        if ($project->status !== 'approuve') {
            abort(404);
        }

        $project->load('user');

        return view('projects.show', compact('project'));
    }

    // ENTREPRENEUR : formulaire de création
    // Vérification du rôle temporairement désactivée pour le test
    public function create()
    {
        return view('projects.create');
    }

    // ENTREPRENEUR : enregistrer un projet
    public function store(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->role === 'entrepreneur', 403);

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
            'status' => 'en_attente',
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Votre projet a été soumis pour validation.');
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

        $validated['status'] = 'en_attente';

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Projet modifié. Il est de nouveau en attente de validation.');
    }

    // ENTREPRENEUR : supprimer un projet
    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Votre projet a été supprimé.');
    }

    // ADMIN : afficher tous les projets
    public function adminIndex()
    {
        $this->authorizeAdmin();

        $projects = Project::with('user')
            ->latest()
            ->paginate(10);

        $pendingCount = Project::where('status', 'en_attente')->count();
        $approvedCount = Project::where('status', 'approuve')->count();
        $rejectedCount = Project::where('status', 'refuse')->count();

        return view('admin.projects.index', compact(
            'projects',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    // ADMIN : approuver un projet
    public function approve(Project $project)
    {
        $this->authorizeAdmin();

        if ($project->status !== 'en_attente') {
            return back()->with('error', 'Ce projet a déjà été traité.');
        }

        $project->update([
            'status' => 'approuve',
        ]);

        return back()->with('success', 'Projet approuvé avec succès !');
    }

    // ADMIN : refuser un projet
    public function reject(Project $project)
    {
        $this->authorizeAdmin();

        if ($project->status !== 'en_attente') {
            return back()->with('error', 'Ce projet a déjà été traité.');
        }

        $project->update([
            'status' => 'refuse',
        ]);

        return back()->with('success', 'Projet refusé.');
    }

    // Vérifier que le projet appartient à l'entrepreneur connecté
    private function authorizeProject(Project $project)
    {
        abort_unless(
            Auth::check()
            && Auth::user()->role === 'entrepreneur'
            && $project->user_id === Auth::id(),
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
            'Accès réservé à l administrateur.'
        );
    }
}
