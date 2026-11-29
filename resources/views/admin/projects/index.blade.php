@extends('layouts.app')

@section('title', 'Gestion des projets - EduFund')

@section('content')

<style>
    .admin-page {
        min-height: 100vh;
        background: #F7F5FA;
        padding: 35px 20px;
        color: #292235;
    }

    .admin-container {
        max-width: 1250px;
        margin: auto;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 30px;
    }

    .admin-header h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
    }

    .admin-header p {
        color: #81788D;
        margin-top: 7px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card,
    .project-card {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 15px;
        padding: 22px;
    }

    .stat-card h2 {
        font-size: 28px;
        font-weight: 800;
        margin: 8px 0 0;
        color: #7041A6;
    }

    .stat-card p {
        color: #81788D;
        margin: 0;
    }

    .project-card {
        margin-bottom: 16px;
    }

    .project-top {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .project-card h3 {
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .project-meta {
        color: #81788D;
        font-size: 13px;
        margin-bottom: 12px;
        line-height: 1.8;
    }

    .project-description {
        color: #5E5668;
        line-height: 1.6;
        margin: 15px 0;
        overflow-wrap: anywhere;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .pending {
        background: #FFF3D9;
        color: #A66B00;
    }

    .approved {
        background: #E1F6E9;
        color: #21834A;
    }

    .rejected {
        background: #FCE5E5;
        color: #B83B3B;
    }

    .empty {
        background: white;
        border-radius: 15px;
        padding: 40px;
        text-align: center;
        color: #81788D;
    }

    .alert-success {
        background: #E1F6E9;
        color: #21834A;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #FCE5E5;
        color: #B83B3B;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .btn-logout {
        border: 1px solid #F2DADA;
        background: #FFF0F0;
        color: #C34848;
        border-radius: 8px;
        padding: 10px 16px;
        font-weight: 700;
        cursor: pointer;
    }

    @media(max-width: 700px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .admin-header h1 {
            font-size: 23px;
        }
    }
</style>

<div class="admin-page">
    <div class="admin-container">

        {{-- EN-TÊTE --}}
        <div class="admin-header">
            <div>
                <h1>Administration EduFund</h1>
                <p>Consultez les projets publiés par les entrepreneurs.</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn-logout">
                    ↪ Déconnexion
                </button>
            </form>
        </div>

        {{-- MESSAGES --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="stats">

            <div class="stat-card">
                <p>Total des projets</p>
                <h2>{{ $totalCount }}</h2>
            </div>

            <div class="stat-card">
                <p>Projets publiés</p>
                <h2>{{ $approvedCount }}</h2>
            </div>

            <div class="stat-card">
                <p>Projets en attente</p>
                <h2>{{ $pendingCount }}</h2>
            </div>

        </div>

        {{-- LISTE DES PROJETS --}}
        <h2 style="font-size:21px;font-weight:800;margin-bottom:18px;">
            Tous les projets
        </h2>

        @forelse($projects as $project)

            <div class="project-card">

                <div class="project-top">

                    <div>
                        <h3>{{ $project->title }}</h3>

                        <div class="project-meta">
                            Entrepreneur :
                            {{ $project->user->name ?? 'Utilisateur inconnu' }}
                            <br>

                            Email :
                            {{ $project->user->email ?? 'Non disponible' }}
                            <br>

                            Catégorie :
                            {{ $project->category }}
                            <br>

                            Date de création :
                            {{ $project->created_at?->format('d/m/Y') ?? 'Non disponible' }}
                        </div>
                    </div>

                    <div>
                        @if($project->status === 'approuve')
                            <span class="status approved">
                                ✓ Publié
                            </span>

                        @elseif($project->status === 'en_attente')
                            <span class="status pending">
                                En attente
                            </span>

                        @elseif($project->status === 'refuse')
                            <span class="status rejected">
                                Refusé
                            </span>

                        @else
                            <span class="status pending">
                                {{ $project->status }}
                            </span>
                        @endif
                    </div>

                </div>

                <p class="project-description">
                    {{ $project->description }}
                </p>

                <p>
                    <strong>Objectif de financement :</strong>
                    {{ number_format((float) $project->funding_goal, 2, ',', ' ') }} DT
                </p>

                <p>
                    <strong>Montant collecté :</strong>
                    {{ number_format((float) $project->amount_raised, 2, ',', ' ') }} DT
                </p>

                {{-- INFORMATION : PUBLICATION AUTOMATIQUE --}}
                @if($project->status === 'approuve')
                    <div style="
                        background:#F1EAF8;
                        color:#7041A6;
                        padding:12px 15px;
                        border-radius:9px;
                        margin-top:15px;
                        font-size:13px;
                    ">
                        ✓ Ce projet est publié et visible par les investisseurs.
                    </div>
                @elseif($project->status === 'en_attente')
                    <div style="
                        background:#FFF3D9;
                        color:#A66B00;
                        padding:12px 15px;
                        border-radius:9px;
                        margin-top:15px;
                        font-size:13px;
                    ">
                        Ce projet est encore en attente. Vérifiez son statut dans le contrôleur.
                    </div>
                @endif

            </div>

        @empty

            <div class="empty">
                <h3>Aucun projet pour le moment</h3>

                <p>
                    Les projets créés par les entrepreneurs
                    apparaîtront ici.
                </p>
            </div>

        @endforelse

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $projects->links() }}
        </div>

        <div style="text-align:center;padding:25px;color:#81788D;font-size:12px;">
            EduFund © {{ date('Y') }} — Investir dans les idées de demain.
        </div>

    </div>
</div>

@endsection
