@extends('layouts.app')

@section('content')

<div class="auth-page">
    <div class="auth-wrapper">

        <!-- PARTIE GAUCHE -->
        <div class="auth-side">

            <div class="auth-brand">
                Edu<span>Fund.</span>
            </div>

            <div class="auth-side-content">

                <h2>Bienvenue à nouveau !</h2>

                <p>
                    Retrouvez votre espace EduFund et continuez
                    à développer vos projets ou à découvrir
                    de nouvelles opportunités d'investissement.
                </p>

                <div class="auth-feature">
                    <div class="auth-feature-icon">🔐</div>
                    <span>Connectez-vous en toute simplicité.</span>
                </div>

                <div class="auth-feature">
                    <div class="auth-feature-icon">🚀</div>
                    <span>Suivez vos projets et vos financements.</span>
                </div>

                <div class="auth-feature">
                    <div class="auth-feature-icon">🤝</div>
                    <span>Développez votre réseau sur EduFund.</span>
                </div>

            </div>

            <div class="auth-side-footer">
                © {{ date('Y') }} EduFund. Tous droits réservés.
            </div>

        </div>


        <!-- PARTIE FORMULAIRE -->
        <div class="auth-form-side">

            <div class="auth-form-container">

                <h1 class="auth-form-title">
                    Se connecter
                </h1>

                <p class="auth-form-subtitle">
                    Entrez vos informations pour accéder à votre compte.
                </p>


                <!-- MESSAGE DE SUCCÈS -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


                <!-- ERREURS DE CONNEXION -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Connexion impossible !</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <!-- FORMULAIRE -->
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-4">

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
                            autocomplete="email"
                            required
                            autofocus
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- MOT DE PASSE -->
                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Mot de passe
                        </label>

                        <div class="input-group">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Votre mot de passe"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                id="togglePassword"
                                aria-label="Afficher ou masquer le mot de passe"
                            >
                                👁
                            </button>

                        </div>

                    </div>


                    <!-- BOUTON CONNEXION -->
                    <button
                        type="submit"
                        class="btn auth-submit w-100"
                    >
                        Se connecter →
                    </button>

                </form>


                <!-- LIEN INSCRIPTION -->
                <div class="text-center mt-4">

                    <span class="text-muted small">
                        Vous n'avez pas encore de compte ?
                    </span>

                    <a href="{{ route('register') }}" class="auth-login-link">
                        Créer un compte
                    </a>

                </div>


                <!-- RETOUR ACCUEIL -->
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


<!-- SCRIPT AFFICHER / MASQUER MOT DE PASSE -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');

    if (passwordInput && toggleButton) {

        toggleButton.addEventListener('click', function () {

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleButton.textContent = '👁';
            }

        });

    }

});
</script>

@endsection