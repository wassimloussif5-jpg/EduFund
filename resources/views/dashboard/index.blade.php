
@extends('layouts.app')

@section('title', 'Espace Investisseur | EduFund')

@section('content')

<style>
:root {
    --purple: #633b91;
    --purple-dark: #35204f;
    --purple-light: #f2ebf9;
    --background: #f8f7fa;
    --text: #30283b;
    --muted: #898194;
    --border: #eeeaf2;
}

.investor-page {
    min-height: 100vh;
    background: var(--background);
    padding: 30px;
}

.investor-layout {
    max-width: 1500px;
    margin: auto;
    display: grid;
    grid-template-columns: 245px minmax(0, 1fr);
    gap: 25px;
}

.investor-sidebar {
    background: white;
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 25px 17px;
    min-height: 750px;
    display: flex;
    flex-direction: column;
}

.sidebar-logo {
    color: var(--purple);
    font-size: 25px;
    font-weight: 900;
    padding: 5px 12px 35px;
}

.sidebar-logo span {
    color: var(--purple-dark);
}

.sidebar-label {
    color: #a69eaf;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    padding: 15px 12px 9px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    margin: 4px 0;
    color: #756d80;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-radius: 10px;
    transition: .2s;
}

.sidebar-link:hover,
.sidebar-link.active {
    background: var(--purple-light);
    color: var(--purple);
}

.sidebar-bottom {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid var(--border);
}

.logout-button {
    width: 100%;
    background: #fff1f2;
    color: #c34855;
    border: none;
    border-radius: 10px;
    padding: 12px;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
}

.investor-main {
    min-width: 0;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.topbar h1 {
    color: var(--purple-dark);
    font-size: 27px;
    font-weight: 850;
    margin: 0;
}

.topbar p {
    color: var(--muted);
    margin: 7px 0 0;
    font-size: 13px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 11px;
    background: white;
    border: 1px solid var(--border);
    padding: 8px 14px;
    border-radius: 13px;
}

.user-avatar {
    width: 39px;
    height: 39px;
    background: var(--purple-light);
    color: var(--purple);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
}

.welcome-banner {
    background: linear-gradient(115deg, #48276b, #8759b2);
    color: white;
    border-radius: 19px;
    padding: 35px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
}

.welcome-banner h2 {
    font-size: 27px;
    font-weight: 850;
}

.welcome-banner p {
    color: #eee5f7;
    max-width: 570px;
    font-size: 14px;
    line-height: 1.8;
}

.banner-button {
    display: inline-block;
    background: white;
    color: var(--purple);
    padding: 12px 19px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 800;
    font-size: 13px;
}

.banner-decoration {
    position: absolute;
    right: 50px;
    top: 5px;
    font-size: 130px;
    opacity: .12;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 28px 0 17px;
    gap: 12px;
}

.section-heading h3 {
    font-size: 18px;
    font-weight: 850;
    color: var(--purple-dark);
    margin: 0;
}

.section-heading a {
    color: var(--purple);
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.stat-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 21px;
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    background: var(--purple-light);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 16px;
}

.stat-card h4 {
    color: var(--purple-dark);
    font-size: 23px;
    font-weight: 850;
    margin-bottom: 5px;
}

.stat-card p {
    color: var(--muted);
    font-size: 12px;
    margin: 0;
}

.project-card,
.dashboard-panel {
    background: white;
    border: 1px solid var(--border);
    border-radius: 15px;
    overflow: hidden;
    height: 100%;
}

.project-content {
    padding: 20px;
}

.project-category {
    display: inline-block;
    background: var(--purple-light);
    color: var(--purple);
    font-size: 10px;
    font-weight: 800;
    padding: 6px 10px;
    border-radius: 7px;
}

.project-content h5 {
    color: var(--purple-dark);
    font-size: 17px;
    font-weight: 800;
    margin: 13px 0 8px;
}

.project-content p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
}

.project-progress {
    height: 7px;
    background: #eee9f3;
    border-radius: 20px;
    overflow: hidden;
}

.project-progress div {
    height: 100%;
    background: var(--purple);
    border-radius: 20px;
}

.project-button {
    display: block;
    text-align: center;
    background: var(--purple);
    color: white;
    padding: 11px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 700;
    font-size: 12px;
    margin-top: 18px;
}

.project-button:hover {
    color: white;
    background: var(--purple-dark);
}

.dashboard-panel {
    padding: 22px;
    overflow-x: auto;
}

.panel-title {
    color: var(--purple-dark);
    font-size: 16px;
    font-weight: 850;
    margin-bottom: 5px;
}

.panel-subtitle {
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 20px;
}

.investment-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 450px;
}

.investment-table th {
    color: var(--muted);
    font-size: 11px;
    font-weight: 700;
    padding: 12px;
    background: #faf9fc;
    text-align: left;
}

.investment-table td {
    color: var(--text);
    font-size: 12px;
    padding: 15px 12px;
    border-bottom: 1px solid var(--border);
}

.investment-amount {
    color: var(--purple);
    font-weight: 800;
}

.empty-state {
    text-align: center;
    padding: 35px 15px;
}

.empty-state-icon {
    font-size: 38px;
    margin-bottom: 12px;
}

.empty-state h4 {
    font-size: 15px;
    font-weight: 800;
    color: var(--purple-dark);
}

.empty-state p {
    color: var(--muted);
    font-size: 12px;
}

@media(max-width: 1000px) {
    .investor-layout {
        grid-template-columns: 205px minmax(0, 1fr);
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 750px) {
    .investor-page {
        padding: 12px;
    }

    .investor-layout {
        display: block;
    }

    .investor-sidebar {
        min-height: auto;
        margin-bottom: 20px;
    }

    .sidebar-bottom {
        margin-top: 20px;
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

<div class="investor-page">
    <div class="investor-layout">

        <!-- SIDEBAR -->
        <aside class="investor-sidebar">

            <div class="sidebar-logo">Edu<span>Fund.</span></div>

            <div class="sidebar-label">MENU PRINCIPAL</div>

            <a href="{{ route('dashboard') }}" class="sidebar-link active">
                ◫ Tableau de bord
            </a>

            <a href="{{ route('projects.explore') }}" class="sidebar-link">
                ⌕ Explorer les projets
            </a>

            <a href="#investissements" class="sidebar-link">
                ◈ Mes investissements
            </a>

            <div class="sidebar-label">MON COMPTE</div>

            <a href="#profil" class="sidebar-link">
                ♙ Mon profil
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

        <!-- CONTENU -->
        <main class="investor-main">

            <header class="topbar">
                <div>
                    <h1>Tableau de bord</h1>
                    <p>Suivez vos investissements et découvrez de nouvelles opportunités.</p>
                </div>

                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <strong style="font-size:13px">{{ $user->name }}</strong>
                        <div style="font-size:11px;color:#898194">Investisseur</div>
                    </div>
                </div>
            </header>

            <!-- BANNIÈRE -->
            <section class="welcome-banner">
                <div class="banner-decoration">◈</div>

                <h2>Bonjour, {{ $user->name }} 👋</h2>

                <p>
                    Votre prochaine opportunité commence ici.
                    Explorez des projets innovants et participez à leur développement.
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

                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <h4>{{ number_format((float) $totalInvested, 2, ',', ' ') }} DT</h4>
                    <p>Montant total investi</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📁</div>
                    <h4>{{ $totalProjectsFunded }}</h4>
                    <p>Projets soutenus</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <h4>{{ $investments->count() }}</h4>
                    <p>Opérations enregistrées</p>
                </div>

            </div>

            <!-- PROJETS -->
            <div class="section-heading">
                <h3>Projets à découvrir</h3>
                <a href="{{ route('projects.explore') }}">Voir tous les projets →</a>
            </div>

            <div class="row g-3">

                @forelse($projects as $project)

                    @php
                        $goal = (float) $project->funding_goal;
                        $raised = (float) $project->amount_raised;
                        $percentage = $goal > 0
                            ? min(100, ($raised / $goal) * 100)
                            : 0;
                    @endphp

                    <div class="col-md-6 col-xl-4">
                        <div class="project-card">

                            <div class="project-content">

                                <span class="project-category">
                                    {{ $project->category }}
                                </span>

                                <h5>{{ $project->title }}</h5>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($project->description, 100) }}
                                </p>

                                <div class="d-flex justify-content-between mb-2">
                                    <small style="font-size:11px">
                                        {{ number_format($raised, 2, ',', ' ') }} DT
                                    </small>

                                    <small style="font-size:11px;color:#898194">
                                        {{ number_format($goal, 2, ',', ' ') }} DT
                                    </small>
                                </div>

                                <div class="project-progress">
                                    <div style="width:{{ $percentage }}%"></div>
                                </div>

                                <small class="text-secondary">
                                    {{ number_format($percentage, 1) }} % financé
                                </small>

                                <a href="{{ route('projects.show', $project) }}"
                                   class="project-button">
                                    Voir le projet →
                                </a>

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="dashboard-panel">
                            <div class="empty-state">
                                <div class="empty-state-icon">🚀</div>
                                <h4>Aucun projet disponible pour le moment</h4>
                                <p>Les projets approuvés apparaîtront ici.</p>
                            </div>
                        </div>
                    </div>

                @endforelse

            </div>

            <!-- HISTORIQUE -->
            <div class="section-heading" id="investissements">
                <h3>Mes investissements récents</h3>
            </div>

            <section class="dashboard-panel">

                <div class="panel-title">Historique des investissements</div>

                <div class="panel-subtitle">
                    Retrouvez les opérations enregistrées sur votre compte.
                </div>

                @if($investments->isNotEmpty())

                    <table class="investment-table">
                        <thead>
                            <tr>
                                <th>Projet</th>
                                <th>Montant</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($investments as $investment)
                                <tr>
                                    <td>
                                        {{ $investment->project?->title ?? 'Projet indisponible' }}
                                    </td>

                                    <td class="investment-amount">
                                        {{ number_format((float) $investment->amount, 2, ',', ' ') }} DT
                                    </td>

                                    <td>
                                        {{ $investment->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                @else

                    <div class="empty-state">
                        <div class="empty-state-icon">💼</div>
                        <h4>Vous n'avez pas encore investi</h4>
                        <p>
                            Découvrez les projets disponibles et réalisez
                            votre premier investissement.
                        </p>

                        <a href="{{ route('projects.explore') }}"
                           class="project-button"
                           style="display:inline-block;padding:11px 20px">
                            Explorer les projets →
                        </a>
                    </div>

                @endif

            </section>

            <!-- PROFIL -->
            <div class="section-heading" id="profil">
                <h3>Mon profil</h3>
            </div>

            <section class="dashboard-panel">
                <div class="panel-title">{{ $user->name }}</div>
                <div class="panel-subtitle">{{ $user->email }}</div>
                <span class="project-category">INVESTISSEUR</span>
            </section>

            <div class="text-center py-4">
                <small class="text-secondary">
                    EduFund © {{ date('Y') }} — Investir dans les idées de demain.
                </small>
            </div>

        </main>
    </div>
</div>

@endsection
