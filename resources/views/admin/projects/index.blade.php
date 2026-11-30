
@extends('layouts.app')

@section('title', 'Administration - EduFund')

@section('content')

<style>
    .admin-page {
        min-height: 100vh;
        background: #F8F7FB;
        padding: 35px 20px;
        color: #292235;
    }

    .admin-container {
        max-width: 1350px;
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
        color: #35204F;
    }

    .admin-header p {
        color: #81788D;
        margin-top: 7px;
    }

    .admin-banner {
        background: linear-gradient(115deg, #48276B, #8759B2);
        color: white;
        border-radius: 18px;
        padding: 28px;
        margin-bottom: 28px;
    }

    .admin-banner h2 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .admin-banner p {
        color: #EEE5F7;
        margin: 0;
        font-size: 13px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 15px;
        padding: 23px;
        box-shadow: 0 4px 15px rgba(40,20,65,.03);
    }

    .stat-card p {
        color: #81788D;
        margin: 0;
        font-size: 13px;
    }

    .stat-card h2 {
        font-size: 30px;
        font-weight: 800;
        color: #7041A6;
        margin: 12px 0 0;
    }

    .project-card {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 17px;
    }

    .project-top {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .project-card h3 {
        font-size: 18px;
        font-weight: 800;
        color: #35204F;
        margin-bottom: 10px;
    }

    .project-meta {
        color: #81788D;
        font-size: 12px;
        line-height: 1.9;
    }

    .project-description {
        color: #5E5668;
        line-height: 1.7;
        font-size: 13px;
        margin: 18px 0;
        overflow-wrap: anywhere;
    }

    .status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .approved {
        background: #E1F6E9;
        color: #21834A;
    }

    .pending {
        background: #FFF3D9;
        color: #A66B00;
    }

    .rejected {
        background: #FCE5E5;
        color: #B83B3B;
    }

    .project-finance {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 18px;
    }

    .finance-item {
        background: #FAF8FC;
        border: 1px solid #F0EBF5;
        padding: 14px;
        border-radius: 11px;
    }

    .finance-item span {
        display: block;
        color: #81788D;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .finance-item strong {
        color: #7041A6;
        font-size: 16px;
    }

    .progress-bar {
        height: 8px;
        background: #EEE8F3;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 12px;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #7041A6, #A77BD0);
    }

    .empty {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 16px;
        padding: 45px 20px;
        text-align: center;
        color: #81788D;
    }

    .btn-logout {
        border: 1px solid #F2DADA;
        background: #FFF0F0;
        color: #C34848;
        border-radius: 9px;
        padding: 11px 16px;
        font-weight: 700;
        cursor: pointer;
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

    .admin-footer {
        text-align: center;
        padding: 25px;
        color: #81788D;
        font-size: 12px;
    }

    @media(max-width: 700px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .project-finance {
            grid-template-columns: 1fr;
        }

        .admin-header h1 {
            font-size: 23px;
        }
    }
</style>

<div class="admin-page">
    <div class="admin-container">

        <header class="admin-header">
            <div>
                <h1>Administration EduFund</h1>
                <p>Gérez les comptes et consultez les projets de la plateforme.</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    ↪ Déconnexion
                </button>
            </form>
        </header>

        <section class="admin-banner">
            <h2>Bienvenue dans votre espace administrateur 👋</h2>
            <p>Suivez l'activité des utilisateurs et les projets publiés sur EduFund.</p>
        </section>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="stats">

            <div class="stat-card">
                <p>Comptes actifs</p>
                <h2>{{ $activeUsers }}</h2>
            </div>

            <div class="stat-card">
                <p>Comptes non actifs</p>
                <h2>{{ $inactiveUsers }}</h2>
            </div>

            <div class="stat-card">
                <p>Projets publiés</p>
                <h2>{{ $approvedCount }}</h2>
            </div>

        </div>

        <h2 style="font-size:21px;font-weight:800;margin-bottom:18px;color:#35204F;">
            Tous les projets
        </h2>

        @forelse($projects as $project)

            @php
                $goal = (float) $project->funding_goal;
                $raised = (float) $project->amount_raised;

                $percentage = $goal > 0
                    ? min(100, max(0, ($raised / $goal) * 100))
                    : 0;
            @endphp

            <article class="project-card">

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

                            Catégorie : {{ $project->category }}
                            <br>

                            Date :
                            {{ $project->created_at?->format('d/m/Y') ?? 'Non disponible' }}
                        </div>
                    </div>

                    <div>
                        @if($project->status === 'approuve')
                            <span class="status approved">✓ Publié</span>
                        @elseif($project->status === 'en_attente')
                            <span class="status pending">En attente</span>
                        @elseif($project->status === 'refuse')
                            <span class="status rejected">Refusé</span>
                        @else
                            <span class="status pending">{{ $project->status }}</span>
                        @endif
                    </div>
                </div>

                <p class="project-description">
                    {{ $project->description }}
                </p>

                <div class="project-finance">
                    <div class="finance-item">
                        <span>Objectif de financement</span>
                        <strong>{{ number_format($goal, 2, ',', ' ') }} DT</strong>
                    </div>

                    <div class="finance-item">
                        <span>Montant collecté</span>
                        <strong>{{ number_format($raised, 2, ',', ' ') }} DT</strong>
                    </div>
                </div>

                <div style="display:flex;justify-content:space-between;margin-top:17px;">
                    <small style="color:#81788D;">Progression du financement</small>
                    <strong style="font-size:12px;color:#7041A6;">
                        {{ number_format($percentage, 1, ',', ' ') }} %
                    </strong>
                </div>

                <div class="progress-bar">
                    <div class="progress-fill"
                         style="width:{{ $percentage }}%">
                    </div>
                </div>

                @if($project->status === 'approuve')
                    <div style="margin-top:15px;color:#21834A;font-size:12px;">
                        ✓ Ce projet est publié et visible par les investisseurs.
                    </div>
                @elseif($project->status === 'en_attente')
                    <div style="margin-top:15px;color:#A66B00;font-size:12px;">
                        Ce projet est en attente de validation.
                    </div>
                @elseif($project->status === 'refuse')
                    <div style="margin-top:15px;color:#B83B3B;font-size:12px;">
                        Ce projet a été refusé.
                    </div>
                @endif

            </article>

        @empty

            <div class="empty">
                <h3>Aucun projet pour le moment</h3>
                <p>Les projets des entrepreneurs apparaîtront ici.</p>
            </div>

        @endforelse

        <div class="mt-4">
            {{ $projects->links() }}
        </div>

        <footer class="admin-footer">
            EduFund © {{ date('Y') }} — Investir dans les idées de demain.
        </footer>

    </div>
</div>

@endsection
