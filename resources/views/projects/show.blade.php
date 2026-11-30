@extends('layouts.app')

@section('content')

@php
    $goal = (float) $project->funding_goal;
    $raised = (float) $project->amount_raised;
    $remaining = max(0, $goal - $raised);
    $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
@endphp

<style>
    .project-page {
        background: #faf8fc;
        min-height: 100vh;
        padding: 45px 20px;
        color: #30283a;
    }

    .project-container {
        max-width: 1100px;
        margin: auto;
    }

    .back-link {
        display: inline-block;
        color: #8060a8;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .back-link:hover {
        color: #604080;
    }

    .project-card {
        background: #fff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(70, 40, 90, .07);
        border: 1px solid #eee7f4;
    }

    .project-category {
        display: inline-block;
        background: #f1e9f8;
        color: #79549c;
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .project-title {
        font-size: 32px;
        font-weight: 800;
        color: #39264b;
        margin-bottom: 12px;
    }

    .project-description {
        color: #716879;
        line-height: 1.8;
        font-size: 15px;
        white-space: pre-line;
    }

    .project-owner {
        color: #887e91;
        font-size: 14px;
        margin-top: 20px;
    }

    .funding-section {
        margin-top: 30px;
        padding: 25px;
        background: #faf7fd;
        border: 1px solid #eee5f5;
        border-radius: 16px;
    }

    .funding-title {
        color: #39264b;
        font-size: 20px;
        font-weight: 750;
        margin-bottom: 20px;
    }

    .funding-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .funding-stat {
        background: white;
        padding: 17px;
        border-radius: 12px;
        border: 1px solid #eee7f4;
    }

    .funding-stat span {
        display: block;
        color: #887e91;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .funding-stat strong {
        color: #634181;
        font-size: 20px;
        font-weight: 800;
    }

    .progress-track {
        height: 13px;
        background: #e9e1ef;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #9671b7, #67418b);
        border-radius: 20px;
        transition: width .4s ease;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        color: #766a80;
        font-size: 13px;
        margin-top: 10px;
    }

    .investment-form-card {
        margin-top: 30px;
        padding: 28px;
        background: white;
        border: 1px solid #e9dff1;
        border-radius: 16px;
    }

    .investment-form-card h2 {
        font-size: 22px;
        color: #39264b;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .investment-form-card p {
        color: #80768a;
        line-height: 1.6;
        font-size: 14px;
    }

    .form-group {
        margin-top: 22px;
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 700;
        color: #493458;
        margin-bottom: 9px;
    }

    .form-group input {
        width: 100%;
        padding: 14px 16px;
        border: 1px solid #ded3e8;
        border-radius: 10px;
        outline: none;
        font-size: 15px;
    }

    .form-group input:focus {
        border-color: #9871b8;
        box-shadow: 0 0 0 3px rgba(152, 113, 184, .12);
    }

    .form-error {
        display: block;
        color: #c0392b;
        font-size: 13px;
        margin-top: 7px;
    }

    .investment-submit-btn {
        display: inline-block;
        background: #79549c;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 13px 24px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .investment-submit-btn:hover {
        background: #604080;
        color: white;
    }

    .investment-note {
        margin-top: 15px;
        font-size: 12px !important;
        color: #958a9e !important;
    }

    .alert {
        border-radius: 12px;
        margin-bottom: 20px;
    }

    @media (max-width: 700px) {
        .project-card {
            padding: 22px;
        }

        .project-title {
            font-size: 25px;
        }

        .funding-stats {
            grid-template-columns: 1fr;
        }

        .project-page {
            padding: 25px 12px;
        }
    }
</style>

<div class="project-page">
    <div class="project-container">

        <a href="{{ route('projects.explore') }}" class="back-link">
            ← Retour aux projets
        </a>

        {{-- Messages de confirmation et d'erreur --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="project-card">

            {{-- Informations du projet --}}
            <span class="project-category">
                {{ $project->category }}
            </span>

            <h1 class="project-title">
                {{ $project->title }}
            </h1>

            <div class="project-description">
                {{ $project->description }}
            </div>

            <div class="project-owner">
                Projet publié par :
                <strong>{{ $project->user->name ?? 'Entrepreneur' }}</strong>
            </div>

            {{-- Informations de financement --}}
            <div class="funding-section">

                <h2 class="funding-title">
                    État du financement
                </h2>

                <div class="funding-stats">

                    <div class="funding-stat">
                        <span>Montant collecté</span>
                        <strong>
                            {{ number_format($raised, 2, ',', ' ') }} DT
                        </strong>
                    </div>

                    <div class="funding-stat">
                        <span>Objectif de financement</span>
                        <strong>
                            {{ number_format($goal, 2, ',', ' ') }} DT
                        </strong>
                    </div>

                    <div class="funding-stat">
                        <span>Montant restant</span>
                        <strong>
                            {{ number_format($remaining, 2, ',', ' ') }} DT
                        </strong>
                    </div>

                </div>

                <div class="progress-track">
                    <div class="progress-fill"
                         style="width: {{ $progress }}%;">
                    </div>
                </div>

                <div class="progress-label">
                    <span>Progression du financement</span>
                    <strong>{{ number_format($progress, 1) }} %</strong>
                </div>

            </div>

            {{-- Formulaire d'investissement --}}
            @auth

                @if(auth()->user()->role === 'investisseur'
                    && (int) auth()->id() !== (int) $project->user_id
                    && $remaining > 0)

                    <div class="investment-form-card">

                        <h2>Investir dans ce projet</h2>

                        <p>
                            Participez au financement de ce projet.
                            Votre investissement sera ajouté directement
                            au montant collecté.
                        </p>

                        <form action="{{ route('investments.store', $project) }}"
                              method="POST">

                            @csrf

                            <div class="form-group">
                                <label for="amount">
                                    Montant à investir (DT)
                                </label>

                                <input
                                    type="number"
                                    id="amount"
                                    name="amount"
                                    min="0.01"
                                    max="{{ number_format($remaining, 2, '.', '') }}"
                                    step="0.01"
                                    value="{{ old('amount') }}"
                                    placeholder="Exemple : 500"
                                    required
                                >

                                @error('amount')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="investment-submit-btn">
                                Confirmer mon investissement
                            </button>

                        </form>

                        <p class="investment-note">
                            Le montant sera ajouté automatiquement au financement
                            du projet. Cette fonctionnalité enregistre
                            l'investissement dans la plateforme ; aucun paiement
                            bancaire réel n'est effectué.
                        </p>

                    </div>

                @elseif(auth()->user()->role === 'investisseur'
                    && (int) auth()->id() === (int) $project->user_id)

                    <div class="investment-form-card">
                        <p>
                            Vous ne pouvez pas investir dans votre propre projet.
                        </p>
                    </div>

                @elseif(auth()->user()->role === 'investisseur'
                    && $remaining <= 0)

                    <div class="investment-form-card">
                        <h2>Objectif atteint !</h2>
                        <p>
                            Ce projet a atteint son objectif de financement.
                            Merci pour votre intérêt.
                        </p>
                    </div>

                @endif

            @else

                <div class="investment-form-card">
                    <h2>Intéressé par ce projet ?</h2>

                    <p>
                        Connectez-vous en tant qu'investisseur pour participer
                        au financement de ce projet.
                    </p>

                    <a href="{{ route('login') }}"
                       class="investment-submit-btn">
                        Se connecter
                    </a>
                </div>

            @endauth

        </div>
    </div>
</div>

@endsection
