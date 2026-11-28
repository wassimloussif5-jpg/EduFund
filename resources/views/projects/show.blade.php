
@extends('layouts.app')

@section('title', $project->title . ' | EduFund')

@section('content')

<style>
.project-detail-section {
    background: #F7F5FA;
    min-height: 100vh;
    padding: 45px 20px;
}

.project-detail-section .container {
    max-width: 1200px;
}

.back-link {
    display: inline-block;
    color: #7041A6;
    text-decoration: none;
    font-weight: 700;
    margin-bottom: 25px;
}

.back-link:hover {
    color: #512B80;
}

.project-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.7fr) minmax(300px, 0.9fr);
    gap: 25px;
    align-items: start;
}

.project-detail-main,
.funding-card,
.investment-form-card {
    background: white;
    border: 1px solid #EEE8F4;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(50, 30, 70, 0.05);
}

.project-detail-image {
    height: 260px;
    background: linear-gradient(135deg, #7041A6, #A17BC9);
}

.project-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.project-detail-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 35px;
    font-weight: 800;
}

.project-detail-content {
    padding: 30px;
}

.category-badge-detail {
    display: inline-block;
    background: #F1EAF8;
    color: #7041A6;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
}

.project-detail-content h1 {
    color: #292235;
    font-size: 30px;
    font-weight: 850;
    margin: 18px 0 12px;
    overflow-wrap: anywhere;
}

.project-author {
    color: #81788D;
    font-size: 14px;
}

.project-author strong {
    color: #7041A6;
}

.detail-divider {
    height: 1px;
    background: #EEE8F4;
    margin: 25px 0;
}

.project-detail-content h2,
.investment-form-card h2 {
    color: #292235;
    font-size: 19px;
    font-weight: 800;
    margin-bottom: 15px;
}

.project-full-description {
    color: #71697D;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.project-information {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.project-information div {
    background: #FAF8FC;
    border-radius: 12px;
    padding: 15px;
    min-width: 0;
}

.project-information span {
    display: block;
    color: #91889B;
    font-size: 12px;
    margin-bottom: 8px;
}

.project-information strong {
    color: #7041A6;
    font-size: 14px;
    overflow-wrap: anywhere;
}

.project-detail-sidebar {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.funding-card,
.investment-form-card {
    padding: 25px;
}

.funding-card-label {
    color: #81788D;
    font-size: 13px;
    font-weight: 700;
}

.funding-total {
    color: #7041A6;
    font-size: 35px;
    font-weight: 850;
    margin: 10px 0 20px;
    overflow-wrap: anywhere;
}

.funding-total small {
    font-size: 17px;
}

.funding-progress-track {
    height: 10px;
    background: #EEE8F4;
    border-radius: 20px;
    overflow: hidden;
}

.funding-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #7041A6, #A17BC9);
    border-radius: 20px;
}

.funding-percentage {
    color: #7041A6;
    font-size: 13px;
    font-weight: 800;
    margin: 10px 0 22px;
}

.funding-stat-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    border-top: 1px solid #F0ECF3;
    padding: 14px 0;
    font-size: 13px;
}

.funding-stat-row span {
    color: #81788D;
}

.funding-stat-row strong {
    color: #292235;
    text-align: right;
}

.investment-form-card p {
    color: #81788D;
    font-size: 13px;
    line-height: 1.7;
}

.form-group {
    margin-top: 18px;
}

.form-group label {
    display: block;
    color: #393044;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    border: 1px solid #E7E0ED;
    border-radius: 10px;
    padding: 12px;
    font-size: 14px;
    outline: none;
    background: #FFFEFF;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #7041A6;
    box-shadow: 0 0 0 3px rgba(112, 65, 166, 0.10);
}

.form-error {
    display: block;
    color: #DC3545;
    font-size: 12px;
    margin-top: 6px;
}

.investment-submit-btn {
    display: block;
    width: 100%;
    margin-top: 20px;
    padding: 13px 16px;
    border: none;
    border-radius: 10px;
    background: #7041A6;
    color: white;
    text-align: center;
    text-decoration: none;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
}

.investment-submit-btn:hover {
    background: #512B80;
    color: white;
}

.investment-note {
    margin-top: 15px;
    margin-bottom: 0;
    font-size: 11px !important;
    text-align: center;
}

@media (max-width: 850px) {
    .project-detail-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 550px) {
    .project-detail-section {
        padding: 25px 12px;
    }

    .project-detail-content {
        padding: 20px;
    }

    .project-detail-content h1 {
        font-size: 24px;
    }

    .project-information {
        grid-template-columns: 1fr;
    }

    .funding-card,
    .investment-form-card {
        padding: 20px;
    }
}
</style>

@php
    $goal = (float) $project->funding_goal;
    $raised = (float) $project->amount_raised;
    $remaining = max(0, $goal - $raised);
    $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
@endphp

<section class="project-detail-section">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <a href="{{ route('projects.explore') }}" class="back-link">
            ← Retour aux projets
        </a>

        <div class="project-detail-layout">

            <div class="project-detail-main">

                <div class="project-detail-image">
                    @if($project->image)
                        <img
                            src="{{ asset('storage/' . $project->image) }}"
                            alt="{{ $project->title }}"
                        >
                    @else
                        <div class="project-detail-placeholder">
                            <span>EduFund</span>
                        </div>
                    @endif
                </div>

                <div class="project-detail-content">

                    <span class="category-badge-detail">
                        {{ $project->category }}
                    </span>

                    <h1>{{ $project->title }}</h1>

                    <div class="project-author">
                        Projet proposé par
                        <strong>{{ $project->user->name ?? 'Entrepreneur' }}</strong>
                    </div>

                    <div class="detail-divider"></div>

                    <h2>À propos du projet</h2>

                    <div class="project-full-description">
                        {!! nl2br(e($project->description)) !!}
                    </div>

                    <div class="detail-divider"></div>

                    <h2>Informations du projet</h2>

                    <div class="project-information">

                        <div>
                            <span>Catégorie</span>
                            <strong>{{ $project->category }}</strong>
                        </div>

                        <div>
                            <span>Date de publication</span>
                            <strong>{{ $project->created_at->format('d/m/Y') }}</strong>
                        </div>

                        <div>
                            <span>Statut</span>
                            <strong>
                                {{ $project->status === 'approuve' ? 'Approuvé' : $project->status }}
                            </strong>
                        </div>

                    </div>
                </div>
            </div>

            <aside class="project-detail-sidebar">

                <div class="funding-card">

                    <span class="funding-card-label">
                        Financement collecté
                    </span>

                    <div class="funding-total">
                        {{ number_format($raised, 2, ',', ' ') }}
                        <small>DT</small>
                    </div>

                    <div class="funding-progress-track">
                        <div
                            class="funding-progress-fill"
                            style="width: {{ $progress }}%">
                        </div>
                    </div>

                    <div class="funding-percentage">
                        {{ number_format($progress, 1, ',', ' ') }} % financé
                    </div>

                    <div class="funding-stat-row">
                        <span>Objectif</span>
                        <strong>{{ number_format($goal, 2, ',', ' ') }} DT</strong>
                    </div>

                    <div class="funding-stat-row">
                        <span>Montant restant</span>
                        <strong>{{ number_format($remaining, 2, ',', ' ') }} DT</strong>
                    </div>

                </div>

                @auth

                    @if(auth()->user()->role === 'investisseur' && auth()->id() !== $project->user_id && $remaining > 0)

                        <div class="investment-form-card">

                            <h2>Investir dans ce projet</h2>

                            <p>
                                Envoyez une proposition à l'entrepreneur.
                                Votre proposition sera examinée avant validation.
                            </p>

                            <form action="{{ route('proposals.store', $project) }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="amount">Montant proposé (DT)</label>

                                    <input
                                        type="number"
                                        id="amount"
                                        name="amount"
                                        min="1"
                                        max="{{ $remaining }}"
                                        step="0.01"
                                        value="{{ old('amount') }}"
                                        placeholder="Exemple : 500"
                                        required
                                    >

                                    @error('amount')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="message">Message à l'entrepreneur</label>

                                    <textarea
                                        id="message"
                                        name="message"
                                        rows="4"
                                        placeholder="Présentez votre proposition..."
                                    >{{ old('message') }}</textarea>

                                    @error('message')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="investment-submit-btn">
                                    Envoyer ma proposition
                                </button>
                            </form>

                            <p class="investment-note">
                                Cette proposition est une simulation.
                                Aucun paiement réel ne sera effectué.
                            </p>

                        </div>

                    @elseif(auth()->user()->role === 'investisseur' && auth()->id() === $project->user_id)

                        <div class="investment-form-card">
                            <p>Vous ne pouvez pas investir dans votre propre projet.</p>
                        </div>

                    @elseif(auth()->user()->role === 'investisseur' && $remaining <= 0)

                        <div class="investment-form-card">
                            <p>Ce projet a atteint son objectif de financement.</p>
                        </div>

                    @endif

                @else

                    <div class="investment-form-card">
                        <h2>Intéressé par ce projet ?</h2>

                        <p>
                            Connectez-vous en tant qu'investisseur
                            pour envoyer une proposition.
                        </p>

                        <a href="{{ route('login') }}" class="investment-submit-btn">
                            Se connecter
                        </a>
                    </div>

                @endauth

            </aside>
        </div>
    </div>
</section>

@endsection
