
@extends('layouts.app')

@section('title', 'EduFund - Donnons vie à vos idées')

@section('content')

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-edufund sticky-top">
    <div class="container">
        <a href="{{ route('home') }}" class="brand-logo">Edu<span>Fund.</span></a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false"
            aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="#accueil">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#projets">Projets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#fonctionnement">Comment ça marche</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#apropos">À propos</a>
                </li>
            </ul>

            <div class="d-flex gap-2 mt-3 mt-lg-0">
                <a href="{{ route('login') }}" class="btn-outline-custom">
                    Connexion
                </a>
                <a href="{{ route('register') }}" class="btn-primary-custom">
                    S'inscrire
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero-section" id="accueil">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="project-category">FINANCEMENT PARTICIPATIF</span>

                <h1 class="hero-title mt-4">
                    Vos idées méritent de
                    <span>devenir réalité.</span>
                </h1>

                <p class="hero-description">
                    EduFund connecte les étudiants et les entrepreneurs
                    avec des investisseurs prêts à soutenir leurs idées
                    et à construire l'avenir ensemble.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#projets" class="btn-primary-custom">
                        Découvrir les projets →
                    </a>
                    <a href="#fonctionnement" class="btn-outline-custom">
                        Comment ça marche ?
                    </a>
                </div>

                <div class="d-flex gap-4 mt-5">
                    <div>
                        <h4 class="fw-bold mb-0">100%</h4>
                        <small class="text-secondary">Digital</small>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Simple</h4>
                        <small class="text-secondary">Et accessible</small>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Ensemble</h4>
                        <small class="text-secondary">Vers la réussite</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <img class="hero-image"
                    src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1000"
                    alt="Équipe travaillant sur un projet">
            </div>
        </div>
    </div>
</section>

<!-- STATISTIQUES -->
<section class="section-padding">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-card">
                    <h3>Projets</h3>
                    <p>Des idées innovantes à découvrir</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <h3>Investisseurs</h3>
                    <p>Des personnes prêtes à contribuer</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <h3>Opportunités</h3>
                    <p>Un avenir à construire ensemble</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROJETS -->
<section class="section-padding bg-white" id="projets">
    <div class="container">
        <div class="text-center mb-5">
            <span class="project-category">DÉCOUVRIR</span>
            <h2 class="section-title mt-3">Des projets qui inspirent</h2>
            <p class="section-description">
                Découvrez des initiatives qui cherchent à grandir grâce à vous.
            </p>
        </div>

        <div class="row g-4">

            <!-- Projet 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <img class="project-image"
                        src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800"
                        alt="Projet technologique">

                    <div class="project-content">
                        <span class="project-category">Technologie</span>
                        <h5>Smart Campus</h5>
                        <p>
                            Une solution numérique innovante pour améliorer
                            la vie universitaire.
                        </p>

                        <div class="d-flex justify-content-between mb-2">
                            <small>Collecté : 3 500 DT</small>
                            <small>Objectif : 10 000 DT</small>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" style="width: 35%"></div>
                        </div>

                        <a href="{{ route('register') }}"
                            class="btn-primary-custom w-100 text-center mt-4">
                            Découvrir le projet
                        </a>
                    </div>
                </div>
            </div>

            <!-- Projet 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <img class="project-image"
                        src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=800"
                        alt="Projet entrepreneurial">

                    <div class="project-content">
                        <span class="project-category">Entrepreneuriat</span>
                        <h5>StartUp Connect</h5>
                        <p>
                            Une plateforme qui aide les jeunes entrepreneurs
                            à développer leurs activités.
                        </p>

                        <div class="d-flex justify-content-between mb-2">
                            <small>Collecté : 6 000 DT</small>
                            <small>Objectif : 12 000 DT</small>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" style="width: 50%"></div>
                        </div>

                        <a href="{{ route('register') }}"
                            class="btn-primary-custom w-100 text-center mt-4">
                            Découvrir le projet
                        </a>
                    </div>
                </div>
            </div>

            <!-- Projet 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <img class="project-image"
                        src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=800"
                        alt="Projet éducatif">

                    <div class="project-content">
                        <span class="project-category">Éducation</span>
                        <h5>Future Learning</h5>
                        <p>
                            Un projet qui rend les outils éducatifs
                            plus accessibles aux étudiants.
                        </p>

                        <div class="d-flex justify-content-between mb-2">
                            <small>Collecté : 2 000 DT</small>
                            <small>Objectif : 8 000 DT</small>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" style="width: 25%"></div>
                        </div>

                        <a href="{{ route('register') }}"
                            class="btn-primary-custom w-100 text-center mt-4">
                            Découvrir le projet
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FONCTIONNEMENT -->
<section class="section-padding" id="fonctionnement">
    <div class="container">
        <div class="text-center mb-5">
            <span class="project-category">NOTRE FONCTIONNEMENT</span>
            <h2 class="section-title mt-3">Comment fonctionne EduFund ?</h2>
            <p class="section-description">
                Trois étapes pour transformer une idée en réalité.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">01</div>
                    <h5 class="fw-bold">Créez votre compte</h5>
                    <p class="text-secondary">
                        Inscrivez-vous en tant qu'entrepreneur ou investisseur.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">02</div>
                    <h5 class="fw-bold">Découvrez les projets</h5>
                    <p class="text-secondary">
                        Explorez les idées et les opportunités de financement.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">03</div>
                    <h5 class="fw-bold">Financez une idée</h5>
                    <p class="text-secondary">
                        Proposez votre soutien et participez à la réussite des projets.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- À PROPOS -->
<section class="section-padding bg-white" id="apropos">
    <div class="container">
        <div class="cta-section">
            <h2 class="fw-bold mb-3">
                Votre prochaine grande idée commence ici.
            </h2>

            <p class="mb-4">
                Rejoignez une communauté qui croit au potentiel des idées.
            </p>

            <a href="{{ route('register') }}"
                class="btn btn-light fw-bold px-4 py-3">
                Rejoindre EduFund
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer-edufund">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-6">
                <a href="{{ route('home') }}" class="brand-logo text-white">
                    EduFund.
                </a>

                <p class="mt-3">
                    Une plateforme qui connecte les idées, les talents
                    et les opportunités.
                </p>
            </div>

            <div class="col-md-3">
                <h6 class="fw-bold">Navigation</h6>
                <p><a href="#accueil" class="text-white text-decoration-none">Accueil</a></p>
                <p><a href="#projets" class="text-white text-decoration-none">Projets</a></p>
                <p><a href="#fonctionnement" class="text-white text-decoration-none">Fonctionnement</a></p>
            </div>

            <div class="col-md-3">
                <h6 class="fw-bold">EduFund</h6>
                <p>Finançons les idées de demain.</p>
                <p>
                    <a href="{{ route('login') }}" class="text-white text-decoration-none">
                        Connexion
                    </a>
                </p>
                <p>
                    <a href="{{ route('register') }}" class="text-white text-decoration-none">
                        Inscription
                    </a>
                </p>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <p class="text-center mb-0">
            © {{ date('Y') }} EduFund. Tous droits réservés.
        </p>
    </div>
</footer>

@endsection
