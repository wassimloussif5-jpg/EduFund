@extends('layouts.app')

@section('title', 'Mes projets - EduFund')

@section('content')
<div class="mb-4">
    <a href="{{ route('dashboard') }}"
       style="
           display: inline-flex;
           align-items: center;
           gap: 8px;
           padding: 10px 18px;
           background: #F5EFFB;
           color: #7041A6;
           border: 1px solid #E8DDF3;
           border-radius: 10px;
           text-decoration: none;
           font-weight: 600;
       ">
        ← Retour au tableau de bord
    </a>
</div>

<style>
    .projects-page {
        background: #FAF9FC;
        min-height: 100vh;
        padding: 40px 20px;
    }

    .projects-container {
        max-width: 1150px;
        margin: auto;
    }

    .projects-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 30px;
    }

    .projects-heading h1 {
        color: #292235;
        font-size: 28px;
        font-weight: 800;
    }

    .projects-heading p {
        color: #81788D;
        margin: 8px 0 0;
    }

    .project-btn {
        background: #7041A6;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        border: none;
    }

    .project-btn:hover {
        background: #512B80;
        color: white;
    }

    .project-card {
        background: white;
        border: 1px solid #EDE7F3;
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 18px;
        box-shadow: 0 4px 15px rgba(40,20,65,.03);
    }

    .project-card h3 {
        color: #292235;
        font-size: 19px;
        font-weight: 750;
    }

    .project-category {
        display: inline-block;
        background: #F1EAF8;
        color: #7041A6;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .project-description {
        color: #81788D;
        font-size: 14px;
        line-height: 1.7;
        margin: 12px 0 20px;
    }

    .project-progress {
        height: 8px;
        background: #EEE8F4;
        border-radius: 20px;
        overflow: hidden;
        margin: 12px 0;
    }

    .project-progress-bar {
        height: 100%;
        background: #7041A6;
        border-radius: 20px;
    }

    .project-status {
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    .status-pending {
        background: #FFF4D8;
        color: #987000;
    }

    .status-approved {
        background: #DFF5E8;
        color: #21834A;
    }

    .status-rejected {
        background: #FCE5E5;
        color: #C33D3D;
    }

    .project-action {
        border: 1px solid #EDE7F3;
        background: white;
        color: #7041A6;
        border-radius: 8px;
        padding: 8px 13px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .project-action:hover {
        background: #F1EAF8;
        color: #512B80;
    }

    .project-delete {
        border: 1px solid #F2DADA;
        background: white;
        color: #C33D3D;
        border-radius: 8px;
        padding: 8px 13px;
        font-size: 13px;
        font-weight: 600;
    }

    .project-empty {
        background: white;
        border: 1px solid #EDE7F3;
        border-radius: 15px;
        padding: 65px 20px;
        text-align: center;
    }

    .project-empty-icon {
        font-size: 50px;
        margin-bottom: 15px;
    }

    @media(max-width: 600px) {
        .projects-page {
            padding: 25px 12px;
        }

        .projects-heading h1 {
            font-size: 23px;
        }
    }
</style>

<div class="projects-page">
    <div class="projects-container">

        <!-- EN-TÊTE -->
        <div class="projects-heading">
            <div>
                <h1>Mes projets</h1>
                <p>Gérez vos projets et suivez leur progression.</p>
            </div>

            <a href="{{ route('projects.create') }}" class="project-btn">
                + Nouveau projet
            </a>
        </div>

        <!-- MESSAGE DE SUCCÈS -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERREURS -->
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- LISTE DES PROJETS -->
        @forelse($projects as $project)

            @php
                $goal = (float) $project->funding_goal;
                $raised = (float) $project->amount_raised;

                $percentage = $goal > 0
                    ? min(100, ($raised / $goal) * 100)
                    : 0;

                $statusLabels = [
                    'en_attente' => 'En attente',
                    'approuve' => 'Approuvé',
                    'refuse' => 'Refusé',
                ];

                $statusClasses = [
                    'en_attente' => 'status-pending',
                    'approuve' => 'status-approved',
                    'refuse' => 'status-rejected',
                ];
            @endphp

            <div class="project-card">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div>
                        <span class="project-category">
                            {{ $project->category }}
                        </span>

                        <h3>{{ $project->title }}</h3>
                    </div>

                    <span class="project-status {{ $statusClasses[$project->status] ?? 'status-pending' }}">
                        {{ $statusLabels[$project->status] ?? $project->status }}
                    </span>

                </div>

                <p class="project-description">
                    {{ \Illuminate\Support\Str::limit($project->description, 180) }}
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-secondary">Objectif de financement</small>
                        <h5 class="fw-bold mt-1">
                            {{ number_format($goal, 2, ',', ' ') }} DT
                        </h5>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary">Montant collecté</small>
                        <h5 class="fw-bold mt-1">
                            {{ number_format($raised, 2, ',', ' ') }} DT
                        </h5>
                    </div>
                </div>

                <div class="project-progress">
                    <div class="project-progress-bar"
                         style="width: {{ $percentage }}%">
                    </div>
                </div>

                <small class="text-secondary">
                    {{ number_format($percentage, 1, ',', ' ') }} % financé
                </small>

                <hr style="border-color:#EDE7F3;">

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('projects.edit', $project) }}"
                       class="project-action">
                        ✏️ Modifier
                    </a>

                    <form action="{{ route('projects.destroy', $project) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="project-delete">
                            🗑️ Supprimer
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="project-empty">
                <div class="project-empty-icon">📂</div>

                <h3 class="fw-bold" style="color:#292235;">
                    Aucun projet pour le moment
                </h3>

                <p class="text-secondary mt-2">
                    Commencez par créer votre premier projet sur EduFund.
                </p>

                <a href="{{ route('projects.create') }}"
                   class="project-btn d-inline-block mt-3">
                    + Créer mon premier projet
                </a>
            </div>

        @endforelse

    </div>
</div>

@endsection
