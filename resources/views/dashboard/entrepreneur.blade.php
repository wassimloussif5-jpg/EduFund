
@extends('layouts.app')

@section('title', 'Espace Entrepreneur - EduFund')

@section('content')

<style>
    .entrepreneur-dashboard {
        min-height: 100vh;
        display: flex;
        background: #F8F7FB;
        color: #292235;
    }

    .ed-sidebar {
        width: 255px;
        min-height: 100vh;
        padding: 28px 18px;
        background: #512B80;
        color: white;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
    }

    .ed-logo {
        color: white;
        text-decoration: none;
        font-size: 27px;
        font-weight: 800;
        margin: 0 12px 42px;
    }

    .ed-logo span {
        color: #D5B8F1;
    }

    .ed-menu-title {
        color: #C9B5DF;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
        margin: 15px 12px 12px;
    }

    .ed-menu-link {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #E7DCF2;
        padding: 13px 14px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 5px;
        transition: .2s;
        border: none;
    }

    .ed-menu-link:hover,
    .ed-menu-link.active {
        background: #7041A6;
        color: white;
    }

    .ed-main {
        flex: 1;
        min-width: 0;
        padding: 32px 38px;
    }

    .ed-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .ed-title {
        font-size: 28px;
        font-weight: 800;
        color: #292235;
        margin-bottom: 7px;
    }

    .ed-subtitle {
        color: #81788D;
        font-size: 14px;
        margin: 0;
    }

    .ed-primary-btn {
        background: #7041A6;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 18px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s;
    }

    .ed-primary-btn:hover {
        background: #512B80;
        color: white;
        transform: translateY(-1px);
    }

    .ed-card {
        background: white;
        border: 1px solid #EDE7F3;
        border-radius: 16px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(40, 20, 65, .035);
    }

    .ed-stat-label {
        color: #81788D;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .ed-stat-value {
        color: #292235;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .ed-stat-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #F1EAF8;
        font-size: 21px;
        flex-shrink: 0;
    }

    .ed-section {
        scroll-margin-top: 25px;
    }

    .ed-section-title {
        font-size: 19px;
        font-weight: 800;
        color: #292235;
        margin-bottom: 6px;
    }

    .ed-project {
        border: 1px solid #EDE7F3;
        border-radius: 13px;
        padding: 19px;
        margin-top: 17px;
        background: white;
        transition: .2s;
    }

    .ed-project:hover {
        border-color: #C7A9E3;
        box-shadow: 0 5px 16px rgba(81, 43, 128, .07);
    }

    .ed-project-title {
        color: #292235;
        font-weight: 750;
        font-size: 16px;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .ed-category {
        color: #81788D;
        font-size: 12px;
    }

    .ed-status {
        display: inline-block;
        border-radius: 20px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ed-status.approuve {
        background: #E4F6EB;
        color: #21834B;
    }

    .ed-status.en_attente {
        background: #FFF3D8;
        color: #A66B00;
    }

    .ed-status.refuse {
        background: #FCE7E7;
        color: #B83232;
    }

    .ed-progress {
        height: 9px;
        background: #EEE8F3;
        border-radius: 20px;
        overflow: hidden;
    }

    .ed-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #7041A6, #A77BD0);
        border-radius: 20px;
    }

    .ed-project-meta {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 9px;
        font-size: 12px;
        color: #81788D;
    }

    .ed-investment {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border: 1px solid #EDE7F3;
        border-radius: 12px;
        padding: 16px;
        margin-top: 12px;
        background: white;
    }

    .ed-investment-name {
        font-size: 14px;
        font-weight: 700;
        color: #292235;
    }

    .ed-investment-info {
        font-size: 12px;
        color: #81788D;
        margin-top: 4px;
    }

    .ed-investment-amount {
        font-weight: 800;
        color: #7041A6;
        white-space: nowrap;
    }

    .ed-empty {
        text-align: center;
        padding: 42px 15px;
        color: #81788D;
    }

    .ed-empty-icon {
        font-size: 40px;
        margin-bottom: 13px;
    }

    .ed-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        background: rgba(255,255,255,.10);
        padding: 12px;
        border-radius: 12px;
        margin-top: auto;
    }

    .ed-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #D5B8F1;
        color: #512B80;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        flex-shrink: 0;
    }

    .ed-profile-name {
        font-size: 13px;
        font-weight: 700;
        color: white;
        overflow-wrap: anywhere;
    }

    .ed-profile-role {
        font-size: 11px;
        color: #D5B8F1;
    }

    .ed-profile-card {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 20px;
    }

    .ed-profile-card .ed-avatar {
        width: 58px;
        height: 58px;
        font-size: 21px;
    }

    .ed-section-space {
        margin-bottom: 25px;
    }

    @media(max-width: 1000px) {
        .ed-main {
            padding: 25px 20px;
        }
    }

    @media(max-width: 768px) {
        .entrepreneur-dashboard {
            display: block;
        }

        .ed-sidebar {
            width: 100%;
            min-height: auto;
            padding: 17px;
        }

        .ed-logo {
            margin: 0 8px 15px;
        }

        .ed-menu-title {
            display: none;
        }

        .ed-sidebar nav {
            display: flex;
            flex-wrap: wrap;
        }

        .ed-menu-link {
            padding: 9px 11px;
            font-size: 12px;
        }

        .ed-profile {
            margin-top: 12px;
        }

        .ed-main {
            padding: 22px 15px;
        }

        .ed-topbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .ed-title {
            font-size: 23px;
        }

        .ed-investment {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="entrepreneur-dashboard">

    <!-- MENU LATERAL -->
    <aside class="ed-sidebar">

        <a href="{{ route('home') }}" class="ed-logo">
            Edu<span>Fund.</span>
        </a>

        <div class="ed-menu-title">MENU PRINCIPAL</div>

        <nav>
            <a href="#overview" class="ed-menu-link active">
                📊 Tableau de bord
            </a>

            <a href="#mes-projets" class="ed-menu-link">
                📁 Mes projets
            </a>

            <a href="#financements" class="ed-menu-link">
                💰 Mes financements
            </a>

            <a href="#propositions" class="ed-menu-link">
                🤝 Propositions reçues
            </a>
        </nav>

        <div class="ed-menu-title">PARAMÈTRES</div>

        <nav>
            <a href="#profil" class="ed-menu-link">
                👤 Mon profil
            </a>
        </nav>

        <div class="ed-profile">
            <div class="ed-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <div class="ed-profile-name">{{ $user->name }}</div>
                <div class="ed-profile-role">Entrepreneur</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit"
                class="ed-menu-link w-100"
                style="background:transparent;text-align:left;cursor:pointer;">
                🚪 Déconnexion
            </button>
        </form>

    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="ed-main">

        <!-- EN-TÊTE -->
        <header class="ed-topbar" id="overview">
            <div>
                <h1 class="ed-title">
                    Bonjour, {{ $user->name }} 👋
                </h1>

                <p class="ed-subtitle">
                    Bienvenue dans votre espace Entrepreneur EduFund.
                    Suivez vos projets et vos financements.
                </p>
            </div>

            <a href="{{ route('projects.create') }}" class="ed-primary-btn">
                + Nouveau projet
            </a>
        </header>

        <!-- MESSAGE DE CONFIRMATION -->
        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-3">
                {{ session('error') }}
            </div>
        @endif

        <!-- STATISTIQUES -->
        <div class="row g-4 ed-section-space">

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <p class="ed-stat-label">Mes projets</p>
                            <h3 class="ed-stat-value">{{ $totalProjects }}</h3>
                            <small class="text-secondary">Projets créés</small>
                        </div>
                        <div class="ed-stat-icon">📁</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <p class="ed-stat-label">Financement obtenu</p>
                            <h3 class="ed-stat-value">
                                {{ number_format((float)$totalRaised, 2, ',', ' ') }}
                            </h3>
                            <small class="text-secondary">DT collectés</small>
                        </div>
                        <div class="ed-stat-icon">💰</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <p class="ed-stat-label">Investissements reçus</p>
                            <h3 class="ed-stat-value">{{ $totalInvestments }}</h3>
                            <small class="text-secondary">
                                {{ $totalInvestors }} investisseur(s)
                            </small>
                        </div>
                        <div class="ed-stat-icon">🤝</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <p class="ed-stat-label">Projets en attente</p>
                            <h3 class="ed-stat-value">{{ $pendingProjects }}</h3>
                            <small class="text-secondary">À valider</small>
                        </div>
                        <div class="ed-stat-icon">⏳</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- MES PROJETS -->
        <section class="ed-card ed-section ed-section-space" id="mes-projets">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="ed-section-title">Mes projets</h2>
                    <p class="ed-subtitle">
                        Gérez vos projets et suivez leur évolution.
                    </p>
                </div>

                <a href="{{ route('projects.create') }}" class="ed-primary-btn">
                    + Créer un projet
                </a>
            </div>

            @forelse($projects as $project)

                @php
                    $goal = (float) $project->funding_goal;
                    $raised = (float) $project->amount_raised;

                    $progress = $goal > 0
                        ? min(100, max(0, ($raised / $goal) * 100))
                        : 0;

                    $statusLabels = [
                        'approuve' => 'Approuvé',
                        'en_attente' => 'En attente',
                        'refuse' => 'Refusé',
                    ];

                    $statusLabel = $statusLabels[$project->status]
                        ?? ucfirst(str_replace('_', ' ', $project->status));
                @endphp

                <div class="ed-project">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                        <div>
                            <h3 class="ed-project-title">
                                {{ $project->title }}
                            </h3>

                            <span class="ed-category">
                                {{ $project->category }}
                            </span>
                        </div>

                        <span class="ed-status {{ $project->status }}">
                            {{ $statusLabel }}
                        </span>

                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2 mt-4 mb-2">
                        <span class="small text-secondary">
                            Financement collecté
                        </span>

                        <strong class="small">
                            {{ number_format($raised, 2, ',', ' ') }} DT /
                            {{ number_format($goal, 2, ',', ' ') }} DT
                        </strong>
                    </div>

                    <div class="ed-progress">
                        <div class="ed-progress-bar"
                             style="width: {{ $progress }}%;">
                        </div>
                    </div>

                    <div class="ed-project-meta">
                        <span>
                            {{ number_format($progress, 1, ',', ' ') }} % financé
                        </span>

                        <span>
                            {{ $project->investments_count }} investissement(s)
                        </span>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('projects.show', $project) }}"
                           class="ed-primary-btn">
                            Voir le projet →
                        </a>
                    </div>

                </div>

            @empty

                <div class="ed-empty">
                    <div class="ed-empty-icon">📂</div>

                    <h5 class="fw-bold" style="color:#292235;">
                        Aucun projet pour le moment
                    </h5>

                    <p>
                        Créez votre premier projet et présentez votre idée
                        aux investisseurs.
                    </p>

                    <a href="{{ route('projects.create') }}"
                       class="ed-primary-btn mt-2">
                        Créer mon premier projet
                    </a>
                </div>

            @endforelse

        </section>

        <!-- FINANCEMENTS -->
        <section class="ed-card ed-section ed-section-space" id="financements">

            <div>
                <h2 class="ed-section-title">Mes financements</h2>
                <p class="ed-subtitle">
                    Consultez les investissements reçus pour vos projets.
                </p>
            </div>

            <div class="row g-3 mt-3 mb-4">

                <div class="col-md-6">
                    <div class="ed-card">
                        <p class="ed-stat-label">Total collecté</p>

                        <h3 class="ed-stat-value">
                            {{ number_format((float)$totalRaised, 2, ',', ' ') }} DT
                        </h3>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="ed-card">
                        <p class="ed-stat-label">Investisseurs différents</p>

                        <h3 class="ed-stat-value">
                            {{ $totalInvestors }}
                        </h3>
                    </div>
                </div>

            </div>

            <h5 class="fw-bold mb-3" style="font-size:15px;">
                Historique des investissements
            </h5>

            @forelse($investments as $investment)

                <div class="ed-investment">

                    <div>
                        <div class="ed-investment-name">
                            {{ $investment->user->name ?? 'Investisseur' }}
                        </div>

                        <div class="ed-investment-info">
                            Projet :
                            {{ $investment->project->title ?? 'Projet' }}
                        </div>

                        <div class="ed-investment-info">
                            {{ $investment->created_at->format('d/m/Y à H:i') }}
                        </div>
                    </div>

                    <div class="ed-investment-amount">
                        + {{ number_format((float)$investment->amount, 2, ',', ' ') }} DT
                    </div>

                </div>

            @empty

                <div class="ed-empty">
                    <div class="ed-empty-icon">💰</div>

                    <h5 class="fw-bold" style="color:#292235;">
                        Aucun investissement reçu
                    </h5>

                    <p>
                        Les investissements apparaîtront ici lorsqu'un
                        investisseur participera au financement de vos projets.
                    </p>
                </div>

            @endforelse

            <p class="small text-secondary mt-3 mb-0">
                Les montants affichés correspondent aux investissements
                enregistrés sur la plateforme.
            </p>

        </section>

        <!-- PROPOSITIONS -->
        <section class="ed-card ed-section ed-section-space" id="propositions">

            <h2 class="ed-section-title">Propositions reçues</h2>

            <p class="ed-subtitle">
                Retrouvez ici les propositions de financement des investisseurs.
            </p>

            <div class="ed-empty">
                <div class="ed-empty-icon">🤝</div>

                <h5 class="fw-bold" style="color:#292235;">
                    Espace des propositions
                </h5>

                <p>
                    Le module de gestion des propositions sera disponible
                    après son développement.
                </p>
            </div>

        </section>

        <!-- PROFIL -->
        <section class="ed-card ed-section" id="profil">

            <h2 class="ed-section-title">Mon profil</h2>

            <p class="ed-subtitle">
                Informations de votre compte EduFund.
            </p>

            <div class="ed-profile-card">

                <div class="ed-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        {{ $user->name }}
                    </h5>

                    <p class="text-secondary mb-1">
                        {{ $user->email }}
                    </p>

                    <span class="ed-status approuve">
                        Entrepreneur
                    </span>
                </div>

            </div>

        </section>

        <footer class="text-center text-secondary mt-5 small">
            © {{ date('Y') }} EduFund. Tous droits réservés.
        </footer>

    </main>

</div>

@endsection
