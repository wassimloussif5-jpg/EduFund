
@extends('layouts.app')

@section('title', 'EduFund | Le financement des idées de demain')

@section('content')

<style>
:root {
    --ef-primary: #633b91;
    --ef-dark: #35204f;
    --ef-light: #f7f4fb;
    --ef-accent: #a77bd4;
    --ef-text: #292333;
    --ef-muted: #777184;
}

body {
    color: var(--ef-text);
    background: #fff;
    font-family: 'Inter', 'Segoe UI', sans-serif;
}

.navbar-edufund {
    background: rgba(255,255,255,.96);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid #eee9f4;
    padding: 17px 0;
}

.brand-logo {
    color: var(--ef-dark);
    font-size: 27px;
    font-weight: 800;
    text-decoration: none;
    letter-spacing: -1px;
}

.brand-logo span {
    color: var(--ef-primary);
}

.navbar-edufund .nav-link {
    color: #51495c;
    font-weight: 600;
    font-size: 14px;
    transition: .2s;
}

.navbar-edufund .nav-link:hover {
    color: var(--ef-primary);
}

.btn-primary-custom,
.btn-outline-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 22px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: .25s;
}

.btn-primary-custom {
    color: white;
    background: var(--ef-primary);
    border: 1px solid var(--ef-primary);
}

.btn-primary-custom:hover {
    background: var(--ef-dark);
    color: white;
    transform: translateY(-2px);
}

.btn-outline-custom {
    color: var(--ef-primary);
    background: white;
    border: 1px solid #ded2eb;
}

.btn-outline-custom:hover {
    background: var(--ef-light);
    color: var(--ef-dark);
}

.hero-section {
    background:
        radial-gradient(circle at 85% 20%, #eadcf9 0, transparent 35%),
        linear-gradient(135deg, #fbf9fe, #f4effa);
    padding: 100px 0 90px;
    overflow: hidden;
}

.hero-badge {
    display: inline-block;
    background: #eee5f8;
    color: var(--ef-primary);
    border-radius: 30px;
    padding: 9px 15px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
}

.hero-title {
    color: var(--ef-dark);
    font-size: clamp(40px, 5vw, 65px);
    font-weight: 850;
    line-height: 1.13;
    letter-spacing: -2px;
}

.hero-title span {
    color: var(--ef-primary);
}

.hero-description {
    color: var(--ef-muted);
    font-size: 17px;
    line-height: 1.8;
    max-width: 540px;
}

.hero-image-wrapper {
    position: relative;
    padding: 12px;
    background: white;
    border-radius: 25px;
    box-shadow: 0 25px 70px rgba(62,35,91,.15);
    transform: rotate(1deg);
}

.hero-image {
    width: 100%;
    height: 410px;
    object-fit: cover;
    border-radius: 18px;
}

.hero-floating-card {
    position: absolute;
    bottom: 28px;
    left: -25px;
    background: white;
    padding: 17px 20px;
    border-radius: 14px;
    box-shadow: 0 12px 35px rgba(45,25,70,.13);
}

.section-padding {
    padding: 85px 0;
}

.section-label {
    color: var(--ef-primary);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.section-title {
    color: var(--ef-dark);
    font-size: clamp(29px, 4vw, 40px);
    font-weight: 800;
    letter-spacing: -1px;
}

.section-description {
    color: var(--ef-muted);
    max-width: 600px;
    margin: 12px auto 0;
    line-height: 1.8;
}

.stats-section {
    margin-top: -1px;
    background: white;
}

.stat-card {
    height: 100%;
    padding: 27px;
    border: 1px solid #eee8f4;
    border-radius: 16px;
    background: white;
    transition: .25s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(58,32,85,.08);
}

.stat-icon,
.feature-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: #f0e8f8;
    color: var(--ef-primary);
    font-size: 22px;
    margin-bottom: 18px;
}

.stat-card h3 {
    color: var(--ef-dark);
    font-size: 22px;
    font-weight: 800;
}

.stat-card p {
    color: var(--ef-muted);
    margin: 0;
    font-size: 14px;
}

.projects-section {
    background: #faf9fc;
}

.project-card {
    height: 100%;
    overflow: hidden;
    background: white;
    border: 1px solid #eee9f3;
    border-radius: 17px;
    transition: .3s;
}

.project-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 18px 40px rgba(55,31,80,.10);
}

.project-image {
    width: 100%;
    height: 205px;
    object-fit: cover;
}

.project-content {
    padding: 23px;
}

.project-category {
    display: inline-block;
    color: var(--ef-primary);
    background: #f0e8f8;
    padding: 7px 11px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 800;
}

.project-content h5 {
    margin-top: 15px;
    font-size: 20px;
    font-weight: 800;
    color: var(--ef-dark);
}

.project-content p {
    min-height: 65px;
    color: var(--ef-muted);
    font-size: 14px;
    line-height: 1.7;
}

.progress {
    height: 8px;
    background: #eee9f3;
    border-radius: 20px;
}

.progress-bar {
    background: var(--ef-primary);
    border-radius: 20px;
}

.feature-card {
    height: 100%;
    background: white;
    border: 1px solid #eee9f3;
    padding: 30px;
    border-radius: 17px;
    transition: .25s;
}

.feature-card:hover {
    border-color: #d7c4eb;
    box-shadow: 0 15px 35px rgba(55,31,80,.07);
    transform: translateY(-5px);
}

.feature-number {
    color: #d9c8ea;
    font-size: 35px;
    font-weight: 900;
    margin-bottom: 18px;
}

.feature-card h5 {
    color: var(--ef-dark);
    font-weight: 800;
}

.feature-card p {
    color: var(--ef-muted);
    line-height: 1.8;
    margin-bottom: 0;
}

.about-section {
    background: var(--ef-light);
}

.about-box {
    background: white;
    border-radius: 22px;
    padding: 55px;
    box-shadow: 0 15px 45px rgba(55,31,80,.06);
}

.cta-section {
    padding: 65px 25px;
    border-radius: 22px;
    text-align: center;
    color: white;
    background: linear-gradient(120deg, #392153, #70449c);
}

.cta-section h2 {
    font-size: clamp(27px, 4vw, 38px);
    font-weight: 850;
}

.cta-section p {
    color: #e5d9ef;
}

.footer-edufund {
    background: #28183b;
    color: #d5c9e0;
    padding: 65px 0 25px;
}

.footer-edufund h6 {
    color: white;
    font-weight: 800;
    margin-bottom: 20px;
}

.footer-edufund a {
    color: #d5c9e0;
    text-decoration: none;
    transition: .2s;
}

.footer-edufund a:hover {
    color: white;
}

.footer-edufund p {
    font-size: 14px;
    line-height: 1.8;
}

@media (max-width: 768px) {
    .hero-section {
        padding: 65px 0;
    }

    .hero-image {
        height: 280px;
    }

    .hero-floating-card {
        left: 10px;
        bottom: 10px;
    }

    .about-box {
        padding: 30px 20px;
    }
}
</style>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-edufund sticky-top">
    <div class="container">
        <a href="{{ route('home') }}" class="brand-logo">
            Edu<span>Fund.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false"
            aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="#accueil">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="#projets">Projets</a></li>
                <li class="nav-item"><a class="nav-link" href="#fonctionnement">Fonctionnement</a></li>
                <li class="nav-item"><a class="nav-link" href="#apropos">À propos</a></li>
            </ul>

            <div class="d-flex flex-wrap gap-2 mt-3 mt-lg-0">
                <a href="{{ route('login') }}" class="btn-outline-custom">Connexion</a>
                <a href="{{ route('register') }}" class="btn-primary-custom">Créer un compte</a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero-section" id="accueil">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-badge">✦ FINANCEMENT PARTICIPATIF</span>

                <h1 class="hero-title mt-4 mb-4">
                    Transformez vos idées en
                    <span>opportunités.</span>
                </h1>

                <p class="hero-description mb-4">
                    EduFund connecte les entrepreneurs et les investisseurs.
                    Découvrez des projets innovants, partagez vos ambitions
                    et participez à la création de demain.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#projets" class="btn-primary-custom">
                        Explorer les projets →
                    </a>
                    <a href="{{ route('register') }}" class="btn-outline-custom">
                        Commencer gratuitement
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4 mt-5">
                    <div>
                        <h4 class="fw-bold mb-1">Innovation</h4>
                        <small class="text-secondary">Des idées ambitieuses</small>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">Collaboration</h4>
                        <small class="text-secondary">Une communauté engagée</small>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">Impact</h4>
                        <small class="text-secondary">Des projets concrets</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrapper">
                    <img class="hero-image"
                        src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1000"
                        alt="Une équipe qui travaille sur un projet">
                </div>

                <div class="hero-floating-card">
                    <div class="fw-bold text-dark">Ensemble, nous avançons</div>
                    <small class="text-secondary">Une idée peut tout changer.</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIQUES / VALEURS -->
<section class="section-padding stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">💡</div>
                    <h3>Projets innovants</h3>
                    <p>Découvrez des idées qui méritent de se développer.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">🤝</div>
                    <h3>Communauté active</h3>
                    <p>Connectez-vous avec des entrepreneurs et investisseurs.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">🚀</div>
                    <h3>Nouvelles opportunités</h3>
                    <p>Contribuez au développement des idées de demain.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROJETS -->
<section class="section-padding projects-section" id="projets">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">DÉCOUVRIR</span>
            <h2 class="section-title mt-3">Des projets qui inspirent</h2>
            <p class="section-description">
                Explorez des initiatives et découvrez les opportunités
                de financement proposées par notre communauté.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <img class="project-image"
                        src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800"
                        alt="Projet technologique">

                    <div class="project-content">
                        <span class="project-category">TECHNOLOGIE</span>
                        <h5>Smart Campus</h5>
                        <p>Une solution numérique pour améliorer la vie universitaire.</p>

                        <div class="d-flex justify-content-between mb-2">
                            <small>Collecté : 3 500 DT</small>
                            <small>Objectif : 10 000 DT</small>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" style="width:35%"></div>
                        </div>

                        <a href="{{ route('register') }}"
                           class="btn-primary-custom w-100 mt-4">
                            Découvrir le projet →
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <img class="project-image"
                        src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=800"
                        alt="Projet entrepreneurial">

                    <div class="project-content">
                        <span class="project-category">ENTREPRENEURIAT</span>
                        <h5>StartUp Connect</h5>
                        <p>Une plateforme pour accompagner les jeunes entrepreneurs.</p>

                        <div class="d-flex justify-content-between mb-2">
                            <small>Collecté : 6 000 DT</small>
                            <small>Objectif : 12 000 DT</small>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" style="width:50%"></div>
                        </div>

                        <a href="{{ route('register') }}"
                           class="btn-primary-custom w-100 mt-4">
                            Découvrir le projet →
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <img class="project-image"
                        src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=800"
                        alt="Projet éducatif">

                    <div class="project-content">
                        <span class="project-category">ÉDUCATION</span>
                        <h5>Future Learning</h5>
                        <p>Des outils éducatifs accessibles pour les étudiants.</p>

                        <div class="d-flex justify-content-between mb-2">
                            <small>Collecté : 2 000 DT</small>
                            <small>Objectif : 8 000 DT</small>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" style="width:25%"></div>
                        </div>

                        <a href="{{ route('register') }}"
                           class="btn-primary-custom w-100 mt-4">
                            Découvrir le projet →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('register') }}" class="btn-outline-custom">
                Rejoindre EduFund pour explorer les projets →
            </a>
        </div>
    </div>
</section>

<!-- FONCTIONNEMENT -->
<section class="section-padding" id="fonctionnement">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">SIMPLE ET ACCESSIBLE</span>
            <h2 class="section-title mt-3">Comment fonctionne EduFund ?</h2>
            <p class="section-description">
                Trois étapes pour passer de l'idée à l'opportunité.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-number">01</div>
                    <div class="feature-icon">👤</div>
                    <h5>Créez votre compte</h5>
                    <p>Inscrivez-vous en tant qu'entrepreneur ou investisseur.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-number">02</div>
                    <div class="feature-icon">🔎</div>
                    <h5>Explorez les projets</h5>
                    <p>Découvrez les initiatives et consultez leurs objectifs.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-number">03</div>
                    <div class="feature-icon">🤝</div>
                    <h5>Participez à leur réussite</h5>
                    <p>En tant qu'investisseur, soutenez les projets qui vous intéressent.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- À PROPOS -->
<section class="section-padding about-section" id="apropos">
    <div class="container">
        <div class="about-box">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="section-label">À PROPOS D'EDUFUND</span>
                    <h2 class="section-title mt-3">
                        Chaque grande réussite commence par une idée.
                    </h2>
                    <p class="text-secondary mt-3" style="line-height:1.9">
                        EduFund est une plateforme de financement participatif
                        qui facilite la rencontre entre les porteurs de projets
                        et les personnes souhaitant soutenir leurs ambitions.
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="cta-section">
                        <h2>Votre idée mérite une chance.</h2>
                        <p class="mt-3 mb-4">
                            Rejoignez EduFund et faites partie d'une communauté
                            tournée vers l'innovation.
                        </p>
                        <a href="{{ route('register') }}"
                           class="btn btn-light fw-bold px-4 py-3">
                            Rejoindre EduFund →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer-edufund">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <a href="{{ route('home') }}" class="brand-logo text-white">
                    EduFund.
                </a>

                <p class="mt-3">
                    Une plateforme qui connecte les idées,
                    les entrepreneurs et les investisseurs.
                </p>
            </div>

            <div class="col-md-3">
                <h6>Navigation</h6>
                <p><a href="#accueil">Accueil</a></p>
                <p><a href="#projets">Projets</a></p>
                <p><a href="#fonctionnement">Fonctionnement</a></p>
                <p><a href="#apropos">À propos</a></p>
            </div>

            <div class="col-md-4">
                <h6>Votre espace EduFund</h6>
                <p><a href="{{ route('login') }}">Connexion</a></p>
                <p><a href="{{ route('register') }}">Créer un compte</a></p>
                <p>Ensemble, finançons les idées de demain.</p>
            </div>
        </div>

        <hr class="border-secondary mt-4">

        <p class="text-center mb-0">
            © {{ date('Y') }} EduFund. Tous droits réservés.
        </p>
    </div>
</footer>

@endsection
