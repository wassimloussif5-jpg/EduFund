@extends('layouts.app')

@section('title', 'Inscription - EduFund')

@section('content')

<style>
    .auth-page {
        min-height: 100vh;
        background: #FAF9FC;
        padding: 30px 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-wrapper {
        width: 100%;
        max-width: 1100px;
        min-height: 650px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(40, 20, 65, .08);
    }

    .auth-side {
        background: linear-gradient(145deg, #7041A6, #512B80);
        color: white;
        padding: 45px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .auth-brand {
        font-size: 28px;
        font-weight: 800;
    }

    .auth-brand span {
        color: #D9C2F0;
    }

    .auth-side-content h2 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .auth-side-content p {
        color: rgba(255, 255, 255, .85);
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .auth-feature {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 18px 0;
    }

    .auth-feature-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .auth-side-footer {
        font-size: 12px;
        color: rgba(255, 255, 255, .7);
    }

    .auth-form-side {
        padding: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-form-container {
        width: 100%;
        max-width: 430px;
    }

    .auth-form-title {
        color: #292235;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .auth-form-subtitle {
        color: #81788D;
        margin-bottom: 28px;
    }

    .auth-form-container .form-label {
        color: #292235;
        font-weight: 600;
        font-size: 14px;
    }

    .auth-form-container .form-control {
        border: 1px solid #E3DCEB;
        border-radius: 10px;
        padding: 12px 14px;
    }

    .auth-form-container .form-control:focus {
        border-color: #7041A6;
        box-shadow: 0 0 0 3px rgba(112, 65, 166, .12);
    }

    .auth-role-option {
        display: block;
        cursor: pointer;
    }

    .auth-role-option input {
        position: absolute;
        opacity: 0;
    }

    .auth-role-card {
        border: 1px solid #E3DCEB;
        border-radius: 12px;
        padding: 15px 8px;
        text-align: center;
        transition: .2s;
        height: 100%;
    }

    .auth-role-option input:checked + .auth-role-card {
        border: 2px solid #7041A6;
        background: #F5EFFB;
    }

    .auth-role-icon {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .auth-role-card strong {
        display: block;
        color: #292235;
        font-size: 14px;
    }

    .auth-role-card small {
        color: #81788D;
        font-size: 11px;
    }

    .auth-submit {
        background: #7041A6;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 13px;
        font-weight: 700;
    }

    .auth-submit:hover {
        background: #512B80;
        color: white;
    }

    .auth-login-link {
        color: #7041A6;
        text-decoration: none;
        font-weight: 600;
        margin-left: 5px;
    }

    .auth-login-link:hover {
        color: #512B80;
    }

    @media (max-width: 768px) {
        .auth-wrapper {
            grid-template-columns: 1fr;
        }

        .auth-side {
            display: none;
        }

        .auth-form-side {
            padding: 30px 20px;
        }
    }
</style>

<div class="auth-page">
    <div class="auth-wrapper">

        {{-- PARTIE GAUCHE --}}
        <div class="auth-side">

            <div class="auth-brand">
                Edu<span>Fund.</span>
            </div>

            <div class="auth-side-content">

                <h2>Chaque grande idée mérite une chance.</h2>

                <p>
                    EduFund connecte les entrepreneurs aux personnes
                    qui souhaitent investir dans des projets prometteurs.
                    Construisons ensemble les réussites de demain.
                </p>

                <div class="auth-feature">
                    <div class="auth-feature-icon">🚀</div>
                    <span>Donnez vie à vos idées et projets.</span>
                </div>

                <div class="auth-feature">
                    <div class="auth-feature-icon">🤝</div>
                    <span>Rencontrez des investisseurs engagés.</span>
                </div>

                <div class="auth-feature">
                    <div class="auth-feature-icon">📈</div>
                    <span>Suivez votre progression en toute simplicité.</span>
                </div>

            </div>

            <div class="auth-side-footer">
                © {{ date('Y') }} EduFund. Tous droits réservés.
            </div>

        </div>

        {{-- PARTIE FORMULAIRE --}}
        <div class="auth-form-side">

            <div class="auth-form-container">

                <h1 class="auth-form-title">Créer un compte</h1>

                <p class="auth-form-subtitle">
                    Rejoignez EduFund et commencez votre aventure.
                </p>

                {{-- ERREURS DE VALIDATION --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Veuillez vérifier les informations :</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORMULAIRE --}}
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    {{-- NOM --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Nom complet
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Votre nom complet"
                            maxlength="255"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Adresse email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="exemple@email.com"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CHOIX DU PROFIL --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Choisissez votre profil
                        </label>

                        <div class="row g-3">

                            {{-- ENTREPRENEUR --}}
                            <div class="col-6">
                                <label class="auth-role-option">

                                    <input
                                        type="radio"
                                        name="role"
                                        value="entrepreneur"
                                        {{ old('role') == 'entrepreneur' ? 'checked' : '' }}
                                        required
                                    >

                                    <div class="auth-role-card">
                                        <div class="auth-role-icon">🚀</div>
                                        <strong>Entrepreneur</strong>
                                        <small>Je cherche un financement</small>
                                    </div>

                                </label>
                            </div>

                            {{-- INVESTISSEUR --}}
                            <div class="col-6">
                                <label class="auth-role-option">

                                    <input
                                        type="radio"
                                        name="role"
                                        value="investisseur"
                                        {{ old('role') == 'investisseur' ? 'checked' : '' }}
                                        required
                                    >

                                    <div class="auth-role-card">
                                        <div class="auth-role-icon">💼</div>
                                        <strong>Investisseur</strong>
                                        <small>Je finance des projets</small>
                                    </div>

                                </label>
                            </div>

                        </div>

                        @error('role')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- MOT DE PASSE --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Mot de passe
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimum 8 caractères"
                            required
                        >

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CONFIRMATION --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            Confirmer le mot de passe
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Confirmez votre mot de passe"
                            required
                        >
                    </div>

                    {{-- BOUTON --}}
                    <button type="submit" class="btn auth-submit w-100">
                        Créer mon compte →
                    </button>

                </form>

                <div class="text-center mt-4">

                    <span class="text-muted small">
                        Vous avez déjà un compte ?
                    </span>

                    <a href="{{ route('login') }}" class="auth-login-link">
                        Se connecter
                    </a>

                </div>

                <div class="text-center mt-4">
                    <a
                        href="{{ route('home') }}"
                        class="text-muted small text-decoration-none"
                    >
                        ← Retour à l'accueil
                    </a>
                </div>

            </div>

        </div>

    </div>
</div>

@endsection