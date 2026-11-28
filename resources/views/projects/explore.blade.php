
@extends('layouts.app')

@section('title', 'Explorer les projets - EduFund')

@section('content')

<style>
    .explore-page {
        background: #F7F5FA;
        min-height: 100vh;
        padding: 45px 20px;
        color: #292235;
    }

    .explore-container {
        max-width: 1250px;
        margin: auto;
    }

    .explore-header {
        background: linear-gradient(115deg, #7041A6, #956BC2);
        color: white;
        padding: 38px;
        border-radius: 20px;
        margin-bottom: 30px;
    }

    .explore-header h1 {
        font-size: 30px;
        font-weight: 850;
        margin-bottom: 10px;
    }

    .explore-header p {
        opacity: .9;
        margin: 0;
    }

    .search-panel {
        background: white;
        padding: 22px;
        border: 1px solid #EEE9F3;
        border-radius: 16px;
        margin-bottom: 30px;
    }

    .search-panel label {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .search-panel .form-control,
    .search-panel .form-select {
        min-height: 46px;
        border: 1px solid #E7E0ED;
        border-radius: 9px;
    }

    .btn-search {
        background: #7041A6;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 22px;
        font-weight: 700;
        width: 100%;
    }

    .btn-search:hover {
        background: #593187;
        color: white;
    }

    .project-card {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        transition: .25s;
    }

    .project-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(50, 30, 70, .09);
    }

    .project-card-body {
        padding: 23px;
    }

    .category-badge {
        display: inline-block;
        background: #F1EAF8;
        color: #7041A6;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .project-title {
        font-size: 19px;
        font-weight: 800;
        margin: 17px 0 10px;
        color: #292235;
    }

    .project-description {
        color: #81788D;
        font-size: 13px;
        line-height: 1.7;
        min-height: 65px;
    }

    .project-owner {
        color: #81788D;
        font-size: 12px;
        margin: 15px 0;
    }

    .funding-info {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .funding-info strong {
        color: #7041A6;
    }

    .progress {
        height: 9px;
        background: #EEE9F3;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-bar {
        background: linear-gradient(90deg, #7041A6, #A17BC9);
        border-radius: 20px;
    }

    .project-footer {
        border-top: 1px solid #F0ECF3;
        padding: 17px 23px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-project {
        background: #7041A6;
        color: white;
        padding: 10px 15px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: .2s;
    }

    .btn-project:hover {
        background: #593187;
        color: white;
    }

    .empty-projects {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 16px;
        padding: 60px 20px;
        text-align: center;
    }

    .empty-projects .icon {
        font-size: 55px;
        margin-bottom: 15px;
    }

    .empty-projects h3 {
        font-weight: 800;
        font-size: 21px;
    }

    .empty-projects p {
        color: #81788D;
    }

    .pagination {
        margin-top: 30px;
        justify-content: center;
    }

    .pagination .page-link {
        color: #7041A6;
    }

    .pagination .active .page-link {
        background: #7041A6;
        border-color: #7041A6;
        color: white;
    }

    @media(max-width: 600px) {
        .explore-header {
            padding: 25px;
        }

        .explore-header h1 {
            font-size: 23px;
        }
    }
</style>

<div class="explore-page">
    <div class="explore-container">

        <!-- EN-TETE -->
        <div class="explore-header">
            <h1>Découvrez les projets 🚀</h1>
            <p>
                Explorez les initiatives entrepreneuriales et trouvez
                les projets que vous souhaitez soutenir.
            </p>
        </div>

        <!-- RETOUR AU DASHBOARD -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-1">Explorer les opportunités</h3>
                <p class="text-secondary mb-0">
                    {{ $projects->total() }} projet(s) approuvé(s)
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary">
                ← Retour au tableau de bord
            </a>
        </div>

        <!-- RECHERCHE ET FILTRES -->
        <form action="{{ route('projects.explore') }}"
              method="GET"
              class="search-panel">

            <div class="row g-3 align-items-end">

                <div class="col-md-6">
                    <label for="search">Rechercher un projet</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Entrez le titre du projet..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4">
                    <label for="category">Catégorie</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">Toutes les catégories</option>

                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn-search">
                        🔍 Rechercher
                    </button>
                </div>

            </div>

            @if(request('search') || request('category'))
                <div class="mt-3">
                    <a href="{{ route('projects.explore') }}"
                       class="text-decoration-none"
                       style="color:#7041A6;font-size:13px;">
                        ✕ Effacer les filtres
                    </a>
                </div>
            @endif

        </form>

        <!-- LISTE DES PROJETS -->
        @if($projects->count() > 0)

            <div class="row g-4">

                @foreach($projects as $project)

                    @php
                        $goal = (float) $project->funding_goal;
                        $raised = (float) $project->amount_raised;

                        $percentage = $goal > 0
                            ? min(100, ($raised / $goal) * 100)
                            : 0;
                    @endphp

                    <div class="col-lg-4 col-md-6">

                        <div class="project-card">

                            <div class="project-card-body">

                                <span class="category-badge">
                                    {{ $project->category }}
                                </span>

                                <h3 class="project-title">
                                    {{ $project->title }}
                                </h3>

                                <p class="project-description">
                                    {{ \Illuminate\Support\Str::limit($project->description, 130) }}
                                </p>

                                <div class="project-owner">
                                    👤 Proposé par :
                                    <strong>
                                        {{ $project->user->name ?? 'Entrepreneur' }}
                                    </strong>
                                </div>

                                <div class="funding-info">
                                    <span>Collecté</span>
                                    <strong>
                                        {{ number_format($raised, 2, ',', ' ') }} DT
                                    </strong>
                                </div>

                                <div class="progress">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width: {{ $percentage }}%"
                                         aria-valuenow="{{ $percentage }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>

                                <div class="funding-info mt-3">
                                    <span>
                                        Objectif :
                                        {{ number_format($goal, 2, ',', ' ') }} DT
                                    </span>

                                    <strong>
                                        {{ number_format($percentage, 1, ',', ' ') }} %
                                    </strong>
                                </div>

                            </div>

                            <div class="project-footer">
                                <span class="text-secondary"
                                      style="font-size:12px;">
                                    Projet approuvé
                                </span>

                                <!-- BOUTON DECOUVRIR CORRIGE -->
                                <a href="{{ route('projects.show', $project->id) }}"
                                   class="btn-project">
                                    Découvrir →
                                </a>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- PAGINATION -->
            <div>
                {{ $projects->links() }}
            </div>

        @else

            <div class="empty-projects">
                <div class="icon">🔎</div>

                <h3>Aucun projet trouvé</h3>

                <p>
                    Aucun projet approuvé ne correspond à votre recherche.
                    Revenez plus tard ou modifiez vos filtres.
                </p>

                <a href="{{ route('projects.explore') }}"
                   class="btn-project">
                    Voir tous les projets
                </a>
            </div>

        @endif

    </div>
</div>

@endsection
