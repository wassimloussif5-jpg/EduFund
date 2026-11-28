<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduFund - Finançons vos idées')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @auth
    <nav class="navbar navbar-expand-lg navbar-dark"
         style="background:#512B80;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                EduFund
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarEduFund">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarEduFund">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link text-white"
                           href="{{ route('admin.users.index') }}">
                            👥 Gestion des utilisateurs
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white"
                           href="{{ route('admin.projects.index') }}">
                            📁 Gestion des projets
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm ms-lg-3">
                                Déconnexion
                            </button>
                        </form>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    @endauth

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
