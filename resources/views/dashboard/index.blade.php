
@extends('layouts.app')

@section('title', 'Dashboard - EduFund')

@section('content')

<style>
    :root {
        --edu-purple: #7041A6;
        --edu-dark: #292235;
        --edu-muted: #81788D;
        --edu-bg: #F7F5FA;
        --edu-border: #EEE9F3;
    }

    .investor-dashboard {
        background: var(--edu-bg);
        min-height: 100vh;
        padding: 30px;
        color: var(--edu-dark);
    }

    .investor-layout {
        display: flex;
        max-width: 1500px;
        margin: auto;
        gap: 25px;
    }

    .investor-sidebar {
        width: 245px;
        flex-shrink: 0;
        background: white;
        border: 1px solid var(--edu-border);
        border-radius: 18px;
        padding: 25px 17px;
        min-height: 820px;
    }

    .edu-logo {
        font-size: 25px;
        font-weight: 900;
        color: var(--edu-purple);
        padding: 5px 12px 30px;
    }

    .edu-logo span {
        color: var(--edu-dark);
    }

    .sidebar-label {
        color: #A59BAF;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        padding: 15px 12px 10px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        margin: 5px 0;
        color: #756B80;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        border-radius: 10px;
        transition: .2s;
    }

    .sidebar-link:hover,
    .sidebar-link.active {
        background: #F1EAF8;
        color: var(--edu-purple);
    }

    .sidebar-icon {
        font-size: 18px;
        width: 22px;
        text-align: center;
    }

    .sidebar-bottom {
        margin-top: 180px;
        border-top: 1px solid var(--edu-border);
        padding-top: 15px;
    }

    .investor-main {
        flex: 1;
        min-width: 0;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .topbar h1 {
        font-size: 27px;
        font-weight: 850;
        margin: 0;
    }

    .topbar p {
        color: var(--edu-muted);
        margin: 7px 0 0;
        font-size: 14px;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .icon-button {
        width: 43px;
        height: 43px;
        background: white;
        border: 1px solid var(--edu-border);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .user-avatar {
        width: 43px;
        height: 43px;
        background: #E9DDF5;
        color: var(--edu-purple);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .welcome-banner {
        background: linear-gradient(115deg, #7041A6, #956BC2);
        color: white;
        border-radius: 19px;
        padding: 32px;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner h2 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .welcome-banner p {
        opacity: .9;
        margin-bottom: 20px;
    }

    .banner-button {
        display: inline-block;
        background: white;
        color: var(--edu-purple);
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
    }

    .banner-decoration {
        position: absolute;
        right: 55px;
        top: 10px;
        font-size: 115px;
        opacity: .12;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 28px 0 17px;
        gap: 10px;
    }

    .section-heading h3 {
        font-size: 19px;
        font-weight: 800;
        margin: 0;
    }

    .section-heading a {
        color: var(--edu-purple);
        font-size: 13px;
        text-decoration: none;
        font-weight: 700;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    .stat-box {
        background: white;
        border: 1px solid var(--edu-border);
        border-radius: 15px;
        padding: 21px;
        min-height: 135px;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        background: #F1EAF8;
    }

    .stat-box h4 {
        font-size: 23px;
        font-weight: 850;
        margin: 0 0 5px;
    }

    .stat-box p {
        color: var(--edu-muted);
        font-size: 13px;
        margin: 0;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 18px;
        margin-top: 18px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid var(--edu-border);
        border-radius: 16px;
        padding: 22px;
    }

    .panel-title {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .panel-subtitle {
        color: var(--edu-muted);
        font-size: 13px;
        margin-bottom: 20px;
    }

    .empty-state {
        text-align: center;
        padding: 25px 10px;
    }

    .empty-state-icon {
        font-size: 40px;
        margin-bottom: 12px;
    }

    .empty-state h4 {
        font-size: 15px;
        font-weight: 800;
    }

    .empty-state p {
        font-size: 13px;
        color: var(--edu-muted);
    }

    .empty-state a {
        display: inline-block;
        background: var(--edu-purple);
        color: white;
        padding: 10px 16px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        margin-top: 8px;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px 0;
        border-bottom: 1px solid var(--edu-border);
        text-decoration: none;
        color: var(--edu-dark);
    }

    .quick-link:last-child {
        border-bottom: none;
    }

    .quick-icon {
        width: 42px;
        height: 42px;
        background: #F1EAF8;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .quick-link strong {
        display: block;
        font-size: 13px;
    }

    .quick-link small {
        color: var(--edu-muted);
        font-size: 12px;
    }

    .logout-button {
        width: 100%;
        background: #FFF1F1;
        color: #C34848;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: 700;
        text-align: left;
    }

    .logout-button:hover {
        background: #FCE3E3;
    }

    @media(max-width: 1000px) {
        .investor-sidebar {
            width: 205px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 750px) {
        .investor-dashboard {
            padding: 12px;
        }

        .investor-layout {
            display: block;
        }

        .investor-sidebar {
            width: 100%;
            min-height: auto;
            margin-bottom: 20px;
        }

        .sidebar-bottom {
            margin-top: 20px;
        }

        .content-grid {
            grid-template-columns: 1fr;
        }

        .topbar h1 {
            font-size: 22px;
        }

        .welcome-banner {
            padding: 25px 20px;
        }

        .banner-decoration {
            display: none;
        }
    }

    @media(max-width: 450px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@if($user->role === 'investisseur')

<div class="investor-dashboard">
    <div class="investor-layout">

        <!-- SIDEBAR -->
        <aside class="investor-sidebar">

            <div class="edu-logo">Edu<span>Fund.</span></div>

            <div class="sidebar-label">MENU PRINCIPAL</div>

            <a href="{{ route('dashboard') }}" class="sidebar-link active">
                <span class="sidebar-icon">⌂</span>
                Tableau de bord
            </a>

            <!-- CORRIGÉ : accès à la page d'exploration -->
            <a href="{{ route('projects.explore') }}" class="sidebar-link">
                <span class="sidebar-icon">⌕</span>
                Explorer les projets
            </a>

            <a href="#propositions" class="sidebar-link">
                <span class="sidebar-icon">▤</span>
                Mes propositions
            </a>

            <a href="#investissements" class="sidebar-link">
                <span class="sidebar-icon">◈</span>
                Investissements
            </a>

            <div class="sidebar-label">MON COMPTE</div>

            <a href="#profil" class="sidebar-link">
                <span class="sidebar-icon">♙</span>
                Mon profil
            </a>

            <div class="sidebar-bottom">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">
                        ↪ Déconnexion
                    </button>
                </form>
            </div>

        </aside>

        <!-- CONTENU PRINCIPAL -->
        <main class="investor-main">

            <header class="topbar">
                <div>
                    <h1>Tableau de bord</h1>
                    <p>Bienvenue dans votre espace investisseur EduFund.</p>
                </div>

                <div class="topbar-right">
                    <div class="icon-button" title="Notifications">♧</div>

                    <div class="user-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong style="font-size:13px;">
                            {{ $user->name }}
                        </strong>
                        <div style="font-size:11px;color:#81788D;">
                            Investisseur
                        </div>
                    </div>
                </div>
            </header>

            <!-- BANNIÈRE -->
            <section class="welcome-banner">
                <div class="banner-decoration">◈</div>

                <h2>Bonjour, {{ $user->name }} 👋</h2>

                <p>
                    Découvrez des projets prometteurs et participez
                    au financement des idées de demain.
                </p>

                <a href="{{ route('projects.explore') }}" class="banner-button">
                    Découvrir les projets →
                </a>
            </section>

            <!-- STATISTIQUES -->
            <div class="section-heading">
                <h3>Vue d'ensemble</h3>
            </div>

            <div class="stats-grid">

                <div class="stat-box">
                    <div class="stat-top">
                        <span style="color:#81788D;font-size:13px;font-weight:600;">
                            Total investi
                        </span>
                        <div class="stat-icon">💰</div>
                    </div>
                    <h4>— DT</h4>
                    <p>Vos investissements cumulés</p>
                </div>

                <div class="stat-box">
                    <div class="stat-top">
                        <span style="color:#81788D;font-size:13px;font-weight:600;">
                            Projets financés
                        </span>
                        <div class="stat-icon">📁</div>
                    </div>
                    <h4>—</h4>
                    <p>Nombre de projets soutenus</p>
                </div>

                <div class="stat-box">
                    <div class="stat-top">
                        <span style="color:#81788D;font-size:13px;font-weight:600;">
                            Propositions
                        </span>
                        <div class="stat-icon">📨</div>
                    </div>
                    <h4>—</h4>
                    <p>Vos propositions de financement</p>
                </div>

            </div>

            <!-- DEUX COLONNES -->
            <div class="content-grid">

                <section class="dashboard-panel" id="explorer">
                    <div class="panel-title">Découvrir les opportunités</div>
                    <div class="panel-subtitle">
                        Trouvez les projets qui correspondent à vos intérêts.
                    </div>

                    <div class="empty-state">
                        <div class="empty-state-icon">🚀</div>
                        <h4>Prêt à découvrir de nouveaux projets ?</h4>
                        <p>
                            Explorez les idées entrepreneuriales et
                            découvrez les opportunités de financement.
                        </p>

                        <!-- CORRIGÉ : accès à la page d'exploration -->
                        <a href="{{ route('projects.explore') }}">
                            Explorer les projets →
                        </a>
                    </div>
                </section>

                <section class="dashboard-panel">
                    <div class="panel-title">Accès rapide</div>
                    <div class="panel-subtitle">
                        Retrouvez facilement vos espaces.
                    </div>

                    <a href="#propositions" class="quick-link">
                        <div class="quick-icon">📨</div>
                        <div>
                            <strong>Mes propositions</strong>
                            <small>Suivre vos demandes de financement</small>
                        </div>
                    </a>

                    <a href="#investissements" class="quick-link">
                        <div class="quick-icon">💼</div>
                        <div>
                            <strong>Mes investissements</strong>
                            <small>Consulter votre portefeuille</small>
                        </div>
                    </a>

                    <a href="#profil" class="quick-link">
                        <div class="quick-icon">👤</div>
                        <div>
                            <strong>Mon profil</strong>
                            <small>Vos informations personnelles</small>
                        </div>
                    </a>
                </section>

            </div>

            <!-- PROPOSITIONS -->
            <div class="section-heading" id="propositions">
                <h3>Mes propositions récentes</h3>
            </div>

            <section class="dashboard-panel">
                <div class="empty-state">
                    <div class="empty-state-icon">📨</div>
                    <h4>Aucune proposition affichée</h4>
                    <p>
                        Vos propositions de financement apparaîtront
                        ici lorsque cette fonctionnalité sera connectée.
                    </p>
                </div>
            </section>

            <!-- INVESTISSEMENTS -->
            <div class="section-heading" id="investissements">
                <h3>Mes investissements</h3>
            </div>

            <section class="dashboard-panel">
                <div class="empty-state">
                    <div class="empty-state-icon">💼</div>
                    <h4>Votre portefeuille d'investissement</h4>
                    <p>
                        Vous retrouverez ici l'historique et le suivi
                        de vos investissements.
                    </p>
                </div>
            </section>

            <div id="profil" style="text-align:center;padding:25px;color:#81788D;font-size:12px;">
                EduFund © {{ date('Y') }} — Investir dans les idées de demain.
            </div>

        </main>
    </div>
</div>

@else

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <span class="project-category">ESPACE PERSONNEL</span>
            <h1 class="section-title mt-3">{{ $title }}</h1>
            <p class="text-secondary">{{ $description }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-outline-custom">
                Déconnexion
            </button>
        </form>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4">
        <h4 class="fw-bold">Bienvenue, {{ $user->name }} !</h4>
        <p class="text-secondary mb-2">
            Vous êtes connecté à votre compte EduFund.
        </p>
        <span class="badge bg-primary align-self-start">
            {{ ucfirst($user->role) }}
        </span>
    </div>

    @if($user->role === 'entrepreneur')

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <h3>Mes projets</h3>
                    <p>Gérez vos projets entrepreneuriaux.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <h3>Financements</h3>
                    <p>Suivez les financements reçus.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <h3>Propositions</h3>
                    <p>Consultez les propositions des investisseurs.</p>
                </div>
            </div>
        </div>

    
@elseif($user->role === 'admin')

    <div class="row g-4">
        {{-- GESTION DES UTILISATEURS --}}
<div class="col-md-6">
    <div class="card border-0 shadow-sm p-4 h-100">
        <div class="mb-3" style="font-size:35px;">👥</div>

        <h4 class="fw-bold">Gestion des utilisateurs</h4>

        <p class="text-secondary">
            Consultez les comptes des entrepreneurs et des investisseurs.
        </p>

        <a href="{{ route('admin.users.index') }}"
           class="btn mt-auto"
           style="background:#7041A6;color:white;">
            Gérer les utilisateurs →
        </a>
    </div>
</div>

{{-- GESTION DES UTILISATEURS --}}
<div class="col-md-6">
    <div class="card border-0 shadow-sm p-4 h-100">
        <div class="mb-3" style="font-size:35px;">
            👥
        </div>

        <h4 class="fw-bold">Gestion des utilisateurs</h4>

        <p class="text-secondary">
            Consultez les entrepreneurs et les investisseurs,
            recherchez leurs comptes et gérez leur statut.
        </p>

        <a href="{{ route('admin.users.index') }}"
           class="btn mt-auto"
           style="background:#7041A6;color:white;">
            Voir les comptes utilisateurs →
        </a>
    </div>
</div>


        {{-- GESTION DES PROJETS --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="mb-3" style="font-size:35px;">
                    📁
                </div>

                <h4 class="fw-bold">Gestion des projets</h4>

                <p class="text-secondary">
                    Consultez les projets soumis par les entrepreneurs,
                    approuvez-les ou refusez-les.
                </p>

                <a href="{{ route('admin.projects.index') }}"
                   class="btn mt-auto"
                   style="background:#7041A6;color:white;">
                    Gérer les projets →
                </a>
            </div>
        </div>

        {{-- STATISTIQUES --}}
        <div class="col-md-12">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold">Administration EduFund</h4>

                <p class="text-secondary mb-0">
                    Bienvenue dans votre espace administrateur.
                    Utilisez les outils ci-dessus pour gérer la plateforme.
                </p>
            </div>
        </div>

    </div>


    @endif

</div>

@endif

@endsection
