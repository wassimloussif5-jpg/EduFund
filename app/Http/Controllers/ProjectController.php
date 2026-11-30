<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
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

    // INVESTISSEUR : explorer les projets approuves
    public function explore(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'investisseur',
            403
        );

        $query = Project::with('user')
            ->where('status', 'approuve');

        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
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
        abort_unless(Auth::check(), 403);

        $user = Auth::user();

        // Entrepreneur : consulter uniquement ses propres projets
        if ($user->role === 'entrepreneur') {
            abort_unless(
                (int) $project->user_id === (int) $user->id,
                403,
                'Vous ne pouvez pas consulter ce projet.'
            );
        }

        // Investisseur : consulter uniquement les projets approuves
        elseif ($user->role === 'investisseur') {
            abort_unless($project->status === 'approuve', 404);
        }

        // Administrateur : consulter tous les projets
        elseif ($user->role !== 'admin') {
            abort(403);
        }

        $project->load('user');

        return view('projects.show', compact('project'));
    }

    // ENTREPRENEUR : formulaire de creation
    public function create()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'entrepreneur',
            403
        );

        return view('projects.create');
    }

    // ENTREPRENEUR : creer un projet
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
            ->with('success', 'Votre projet a ete publie avec succes !');
    }

    // ENTREPRENEUR : modifier un projet
    public function edit(Project $project)
    {
        $this->authorizeProject($project);

        return view('projects.edit', compact('project'));
    }

    // ENTREPRENEUR : mettre a jour un projet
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
            ->with('success', 'Votre projet a ete modifie avec succes !');
    }

    // ENTREPRENEUR : supprimer un projet
    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Votre projet a ete supprime.');
    }

    // ADMIN : afficher tous les projets
    public function adminIndex()
    {
        $this->authorizeAdmin();

        $activeUsers = User::whereIn('role', [
            'entrepreneur',
            'investisseur'
        ])
            ->where('is_active', true)
            ->count();

        $inactiveUsers = User::whereIn('role', [
            'entrepreneur',
            'investisseur'
        ])
            ->where('is_active', false)
            ->count();

        $approvedCount = Project::where(
            'status',
            'approuve'
        )->count();

        $projects = Project::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.projects.index', compact(
            'activeUsers',
            'inactiveUsers',
            'approvedCount',
            'projects'
        ));
    }

    // Verifier que le projet appartient a l'entrepreneur connecte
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

    // Verifier le role administrateur
    private function authorizeAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            "Acces reserve a l'administrateur."
        );
    }
}