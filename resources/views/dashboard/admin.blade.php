@extends('layouts.dashboard')

@section('title', 'Administration | EduFund')

@section('content')

<div class="dashboard-page">
    <div class="dashboard-container">

        {{-- En-tête --}}
        <div class="dashboard-welcome">
            <div>
                <span class="dashboard-eyebrow">CENTRE D'ADMINISTRATION</span>
                <h1>Bonjour, {{ auth()->user()->name }} 👋</h1>
                <p>Supervisez les activités et gérez la plateforme EduFund.</p>
            </div>

            <span class="admin-live-status">
                <span></span> Administration active
            </span>
        </div>

        {{-- Statistiques globales --}}
        <div class="dashboard-stats">

            <div class="stat-card">
                <div class="stat-icon stat-blue">👥</div>
                <div>
                    <span>Utilisateurs</span>
                    <h2>{{ $usersCount ?? 0 }}</h2>
                    <small>Comptes inscrits</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-orange">📁</div>
                <div>
                    <span>Projets en attente</span>
                    <h2>{{ $pendingProjectsCount ?? 0 }}</h2>
                    <small>À examiner</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-green">✓</div>
                <div>
                    <span>Projets approuvés</span>
                    <h2>{{ $approvedProjectsCount ?? 0 }}</h2>
                    <small>Projets publiés</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-purple">💰</div>
                <div>
                    <span>Montant collecté</span>
                    <h2>{{ number_format((float) ($totalRaised ?? 0), 0, ',', ' ') }} DT</h2>
                    <small>Total des financements acceptés</small>
                </div>
            </div>

        </div>

        {{-- Modération des projets --}}
        <div class="dashboard-section">

            <div class="section-heading">
                <div>
                    <h2>Modération des projets</h2>
                    <p>Examinez les projets soumis avant leur publication.</p>
                </div>
            </div>

            @php
                $pendingProjects = $projects->where('status', 'pending');
            @endphp

            @if($pendingProjects->isEmpty())

                <div class="dashboard-empty">
                    <div class="empty-icon">🎉</div>
                    <h3>Aucun projet en attente</h3>
                    <p>Tous les projets soumis ont été traités.</p>
                </div>

            @else

                <div class="admin-project-list">

                    @foreach($pendingProjects as $project)

                        <div class="admin-project-card">

                            <div class="admin-project-content">

                                <span class="status-badge status-pending">
                                    En attente de validation
                                </span>

                                <h3>{{ $project->title }}</h3>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($project->description, 160) }}
                                </p>

                                <div class="admin-project-meta">
                                    <span>
                                        <strong>Entrepreneur :</strong>
                                        {{ $project->user->name }}
                                    </span>

                                    <span>
                                        <strong>Catégorie :</strong>
                                        {{ $project->category }}
                                    </span>

                                    <span>
                                        <strong>Objectif :</strong>
                                        {{ number_format((float) $project->funding_goal, 0, ',', ' ') }} DT
                                    </span>
                                </div>

                                <div class="admin-project-actions">

                                    <a href="{{ route('projects.show', $project) }}"
                                       class="dashboard-outline-btn">
                                        Examiner
                                    </a>

                                    <form action="{{ route('admin.projects.updateStatus', $project) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="approved">

                                        <button type="submit" class="admin-approve-btn">
                                            ✓ Approuver
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.projects.updateStatus', $project) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment refuser ce projet ?')">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="rejected">

                                        <button type="submit" class="admin-reject-btn">
                                            ✕ Refuser
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

        {{-- Tous les projets --}}
        <div class="dashboard-section">

            <div class="section-heading">
                <div>
                    <h2>Vue globale des projets</h2>
                    <p>Consultez les projets présents sur EduFund.</p>
                </div>
            </div>

            @if($projects->isEmpty())

                <div class="dashboard-empty">
                    <h3>Aucun projet enregistré</h3>
                    <p>Les projets déposés apparaîtront ici.</p>
                </div>

            @else

                <div class="dashboard-table-wrapper">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Projet</th>
                                <th>Entrepreneur</th>
                                <th>Objectif</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($projects as $project)
                                <tr>
                                    <td>
                                        <strong>{{ $project->title }}</strong>
                                        <small>{{ $project->category }}</small>
                                    </td>

                                    <td>{{ $project->user->name }}</td>

                                    <td>
                                        {{ number_format((float) $project->funding_goal, 0, ',', ' ') }} DT
                                    </td>

                                    <td>
                                        @if($project->status === 'approved')
                                            <span class="status-badge status-approved">Approuvé</span>
                                        @elseif($project->status === 'rejected')
                                            <span class="status-badge status-rejected">Refusé</span>
                                        @else
                                            <span class="status-badge status-pending">En attente</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('projects.show', $project) }}"
                                           class="table-action">
                                            Consulter →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </div>

        {{-- Informations de sécurité --}}
        <div class="dashboard-section admin-notice">
            <div class="investor-info-icon">🔐</div>
            <div>
                <h3>Espace sécurisé</h3>
                <p>
                    La modération des projets est réservée aux administrateurs.
                    Vérifiez les informations avant chaque décision.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection
