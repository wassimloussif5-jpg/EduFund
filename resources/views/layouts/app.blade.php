<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'EduFund | Finançons les idées de demain')</title>

    <meta name="description" content="EduFund connecte les entrepreneurs et les investisseurs pour donner vie aux projets innovants.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        :root {
            --ef-primary: #633b91;
            --ef-dark: #35204f;
            --ef-light: #f7f4fb;
            --ef-border: #eee8f4;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #faf9fc;
            color: #292333;
            margin: 0;
        }

        .main-navbar {
            background: #fff;
            border-bottom: 1px solid var(--ef-border);
            box-shadow: 0 3px 15px rgba(40, 24, 59, .04);
            padding: 14px 0;
        }

        .main-navbar .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: var(--ef-dark);
            letter-spacing: -1px;
        }

        .main-navbar .navbar-brand span {
            color: var(--ef-primary);
        }

        .main-navbar .nav-link {
            color: #62596c;
            font-weight: 600;
            font-size: 13px;
            padding: 10px 13px !important;
            transition: .2s;
        }

        .main-navbar .nav-link:hover {
            color: var(--ef-primary);
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 13px;
            background: var(--ef-light);
            border-radius: 30px;
            color: var(--ef-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--ef-primary);
            color: white;
            font-weight: 800;
        }

        .btn-navbar {
            background: var(--ef-primary);
            color: white;
            border: 1px solid var(--ef-primary);
            padding: 10px 17px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-navbar:hover {
            background: var(--ef-dark);
            color: white;
        }

        .btn-logout {
            background: white;
            color: #b43b55;
            border: 1px solid #f0d6dc;
            padding: 9px 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-logout:hover {
            background: #fff3f5;
        }

        @media (max-width: 991px) {
            .navbar-user {
                margin-top: 12px;
                width: fit-content;
            }

            .navbar-actions {
                margin-top: 15px;
                align-items: flex-start !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVIGATION CONNECTÉE -->
    @auth
    <nav class="navbar navbar-expand-lg main-navbar sticky-top">
        <div class="container">

            <a class="navbar-brand" href="{{ route('dashboard') }}">
                Edu<span>Fund.</span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarEduFund"
                    aria-controls="navbarEduFund"
                    aria-expanded="false"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarEduFund">

                <ul class="navbar-nav mx-auto">

                    @if(auth()->user()->role === 'admin')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                Tableau de bord
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.users.index') }}">
                                Utilisateurs
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.projects.index') }}">
                                Projets
                            </a>
                        </li>

                    @elseif(auth()->user()->role === 'entrepreneur')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                Tableau de bord
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('projects.index') }}">
                                Mes projets
                            </a>
                        </li>

                    @elseif(auth()->user()->role === 'investisseur')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                Tableau de bord
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('projects.index') }}">
                                Découvrir les projets
                            </a>
                        </li>

                    @endif

                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3 navbar-actions">

                    <div class="navbar-user">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div>
                            <div>{{ auth()->user()->name }}</div>
                            <small class="text-secondary">
                                @if(auth()->user()->role === 'admin')
                                    Administrateur
                                @elseif(auth()->user()->role === 'entrepreneur')
                                    Entrepreneur
                                @elseif(auth()->user()->role === 'investisseur')
                                    Investisseur
                                @endif
                            </small>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-logout">
                            Déconnexion
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- CONTENU PRINCIPAL -->
    <main>
        @yield('content')
    </main>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')

</body>
</html>
