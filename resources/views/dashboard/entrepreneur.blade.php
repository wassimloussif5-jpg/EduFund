
@extends('layouts.app')

@section('title', 'Espace Entrepreneur - EduFund')

@section('content')

<style>
    .entrepreneur-dashboard {
        min-height: 100vh;
        background: #FAF9FC;
        display: flex;
    }

    .ed-sidebar {
        width: 255px;
        min-height: 100vh;
        background: #512B80;
        color: white;
        padding: 28px 18px;
        display: flex;
        flex-direction: column;
    }

    .ed-logo {
        font-size: 27px;
        font-weight: 800;
        color: white;
        text-decoration: none;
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
    }

    .ed-menu-link:hover,
    .ed-menu-link.active {
        background: #7041A6;
        color: white;
    }

    .ed-main {
        flex: 1;
        min-width: 0;
        padding: 30px 35px;
    }

    .ed-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 35px;
    }

    .ed-title {
        font-size: 27px;
        font-weight: 800;
        color: #292235;
        margin-bottom: 7px;
    }

    .ed-subtitle {
        color: #81788D;
        font-size: 14px;
        margin: 0;
    }

    .ed-card {
        background: white;
        border: 1px solid #EDE7F3;
        border-radius: 16px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(40, 20, 65, .03);
    }

    .ed-stat-label {
        color: #81788D;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .ed-stat-value {
        color: #292235;
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .ed-stat-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #F1EAF8;
        font-size: 21px;
    }

    .ed-section-title {
        font-size: 19px;
        font-weight: 750;
        color: #292235;
    }

    .ed-primary-btn {
        background: #7041A6;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px 17px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    .ed-primary-btn:hover {
        background: #512B80;
        color: white;
    }

    .ed-empty {
        text-align: center;
        padding: 45px 15px;
        color: #81788D;
    }

    .ed-empty-icon {
        font-size: 42px;
        margin-bottom: 15px;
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
        width: 39px;
        height: 39px;
        border-radius: 50%;
        background: #B99AD9;
        color: #512B80;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .ed-profile-name {
        font-size: 13px;
        font-weight: 700;
        color: white;
    }

    .ed-profile-role {
        font-size: 11px;
        color: #D5B8F1;
    }

    .ed-section {
        scroll-margin-top: 25px;
    }

    @media(max-width: 768px) {
        .entrepreneur-dashboard {
            display: block;
        }

        .ed-sidebar {
            width: 100%;
            min-height: auto;
            padding: 15px;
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
    }
</style>

<div class="entrepreneur-dashboard">

    <!-- SIDEBAR -->
    <aside class="ed-sidebar">

        <a href="{{ route('home') }}" class="ed-logo">
            Edu<span>Fund.</span>
        </a>

        <div class="ed-menu-title">MENU PRINCIPAL</div>

        <nav>
            <a href="#overview" class="ed-menu-link active">
                📊 Tableau de bord
            </a>

            <a href="{{ route('projects.index') }}" class="ed-menu-link">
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
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <div class="ed-profile-name">
                    {{ auth()->user()->name }}
                </div>
                <div class="ed-profile-role">Entrepreneur</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="ed-menu-link w-100 border-0"
                style="background:transparent;text-align:left;">
                🚪 Déconnexion
            </button>
        </form>

    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="ed-main">

        <!-- HEADER -->
        <header class="ed-topbar" id="overview">
            <div>
                <h1 class="ed-title">
                    Bonjour, {{ auth()->user()->name }} 👋
                </h1>
                <p class="ed-subtitle">
                    Bienvenue dans votre espace Entrepreneur EduFund.
                </p>
            </div>

            <a href="{{ route('projects.create') }}" class="ed-primary-btn">
    + Nouveau projet
            </a>
        </header>

        <!-- STATISTIQUES -->
        <div class="row g-4 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="ed-stat-label">Mes projets</p>
                            <h3 class="ed-stat-value">—</h3>
                            <small class="text-secondary">À calculer</small>
                        </div>
                        <div class="ed-stat-icon">📁</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="ed-stat-label">Financement obtenu</p>
                            <h3 class="ed-stat-value">—</h3>
                            <small class="text-secondary">À calculer</small>
                        </div>
                        <div class="ed-stat-icon">💰</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="ed-stat-label">Propositions reçues</p>
                            <h3 class="ed-stat-value">—</h3>
                            <small class="text-secondary">À calculer</small>
                        </div>
                        <div class="ed-stat-icon">🤝</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="ed-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="ed-stat-label">Projets en attente</p>
                            <h3 class="ed-stat-value">—</h3>
                            <small class="text-secondary">À calculer</small>
                        </div>
                        <div class="ed-stat-icon">⏳</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- MES PROJETS -->
        <section class="ed-card mb-4 ed-section" id="mes-projets">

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

            <div class="ed-empty">
                <div class="ed-empty-icon">📂</div>
                <h5 class="fw-bold" style="color:#292235;">
                    Votre espace projets
                </h5>
                <p>
                    Vos projets apparaîtront ici après leur création.
                </p>
            </div>

        </section>

        <!-- FINANCEMENTS -->
        <section class="ed-card mb-4 ed-section" id="financements">
            <h2 class="ed-section-title">Mes financements</h2>
            <p class="ed-subtitle">
                Consultez les financements obtenus pour vos projets.
            </p>

            <div class="ed-empty">
                <div class="ed-empty-icon">💰</div>
                <h5 class="fw-bold" style="color:#292235;">
                    Suivi des financements
                </h5>
                <p>
                    Les informations de financement seront affichées ici.
                </p>
            </div>
        </section>

        <!-- PROPOSITIONS -->
        <section class="ed-card mb-4 ed-section" id="propositions">
            <h2 class="ed-section-title">Propositions reçues</h2>
            <p class="ed-subtitle">
                Retrouvez les propositions envoyées par les investisseurs.
            </p>

            <div class="ed-empty">
                <div class="ed-empty-icon">🤝</div>
                <h5 class="fw-bold" style="color:#292235;">
                    Vos propositions
                </h5>
                <p>
                    Les propositions des investisseurs apparaîtront ici.
                </p>
            </div>
        </section>

        <!-- PROFIL -->
        <section class="ed-card ed-section" id="profil">
            <h2 class="ed-section-title">Mon profil</h2>

            <div class="d-flex align-items-center gap-3 mt-4">
                <div class="ed-avatar" style="width:55px;height:55px;font-size:20px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        {{ auth()->user()->name }}
                    </h5>
                    <p class="text-secondary mb-0">
                        {{ auth()->user()->email }}
                    </p>
                </div>
            </div>

            <p class="text-secondary mt-3 mb-0">
                Votre espace de gestion du profil sera disponible prochainement.
            </p>
        </section>

        <footer class="text-center text-secondary mt-5 small">
            © {{ date('Y') }} EduFund. Tous droits réservés.
        </footer>

    </main>
</div>

@endsection
