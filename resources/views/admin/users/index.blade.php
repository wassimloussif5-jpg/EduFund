@extends('layouts.app')

@section('title', 'Gestion des utilisateurs - EduFund')

@section('content')

<style>
    .users-page {
        min-height: 100vh;
        background: #F7F5FA;
        padding: 35px 20px;
        color: #292235;
    }

    .users-container {
        max-width: 1250px;
        margin: auto;
    }

    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 30px;
    }

    .users-header h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
    }

    .users-header p {
        color: #81788D;
        margin-top: 7px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 15px;
        padding: 22px;
    }

    .stat-card p {
        color: #81788D;
        margin: 0;
    }

    .stat-card h2 {
        font-size: 28px;
        font-weight: 800;
        color: #7041A6;
        margin: 8px 0 0;
    }

    .filter-card {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .form-group label {
        display: block;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .form-control {
        width: 100%;
        border: 1px solid #E5DFEC;
        border-radius: 9px;
        padding: 11px 12px;
        outline: none;
        background: white;
    }

    .form-control:focus {
        border-color: #7041A6;
    }

    .btn-search,
    .btn-reset {
        border: none;
        border-radius: 9px;
        padding: 11px 17px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
        text-align: center;
    }

    .btn-search {
        background: #7041A6;
        color: white;
    }

    .btn-reset {
        background: #F0ECF5;
        color: #7041A6;
    }

    .table-card {
        background: white;
        border: 1px solid #EEE9F3;
        border-radius: 15px;
        overflow: hidden;
    }

    .table-header {
        padding: 20px 22px;
        border-bottom: 1px solid #EEE9F3;
    }

    .table-header h2 {
        font-size: 20px;
        font-weight: 800;
        margin: 0;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    th, td {
        padding: 16px 18px;
        text-align: left;
        border-bottom: 1px solid #F0ECF5;
        vertical-align: middle;
    }

    th {
        background: #FAF9FC;
        color: #81788D;
        font-size: 12px;
        text-transform: uppercase;
    }

    td {
        font-size: 14px;
    }

    .user-name {
        font-weight: 800;
        color: #352944;
    }

    .user-email {
        color: #81788D;
        font-size: 12px;
    }

    .badge-role,
    .badge-active,
    .badge-inactive {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-role {
        background: #F0E9FA;
        color: #7041A6;
    }

    .badge-active {
        background: #E1F6E9;
        color: #21834A;
    }

    .badge-inactive {
        background: #FCE5E5;
        color: #B83B3B;
    }

    .btn-activate,
    .btn-deactivate {
        border: none;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-activate {
        background: #E1F6E9;
        color: #21834A;
    }

    .btn-deactivate {
        background: #FFF0F0;
        color: #B83B3B;
    }

    .empty {
        padding: 45px 20px;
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

    .pagination-container {
        padding: 20px;
    }

    @media(max-width: 850px) {
        .filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .stats {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 550px) {
        .filter-form {
            grid-template-columns: 1fr;
        }

        .users-header h1 {
            font-size: 23px;
        }
    }
</style>

<div class="users-page">
    <div class="users-container">

        {{-- EN-TÊTE --}}
        <div class="users-header">
            <div>
                <h1>Gestion des utilisateurs</h1>
                <p>Consultez et gérez les comptes des entrepreneurs et investisseurs.</p>
            </div>

            <a href="{{ route('admin.projects.index') }}" class="btn-reset">
                ← Gestion des projets
            </a>
        </div>

        {{-- MESSAGE DE SUCCÈS --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="stats">

            <div class="stat-card">
                <p>Total des utilisateurs</p>
                <h2>{{ $totalUsers }}</h2>
            </div>

            <div class="stat-card">
                <p>Comptes actifs</p>
                <h2>{{ $activeUsers }}</h2>
            </div>

            <div class="stat-card">
                <p>Comptes désactivés</p>
                <h2>{{ $inactiveUsers }}</h2>
            </div>

        </div>

        {{-- RECHERCHE ET FILTRES --}}
        <div class="filter-card">

            <form method="GET"
                  action="{{ route('admin.users.index') }}"
                  class="filter-form">

                <div class="form-group">
                    <label>Rechercher un utilisateur</label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Nom ou adresse e-mail..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="form-group">
                    <label>Rôle</label>

                    <select name="role" class="form-control">
                        <option value="">Tous les rôles</option>

                        <option value="entrepreneur"
                            {{ request('role') === 'entrepreneur' ? 'selected' : '' }}>
                            Entrepreneur
                        </option>

                        <option value="investisseur"
                            {{ request('role') === 'investisseur' ? 'selected' : '' }}>
                            Investisseur
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Statut</label>

                    <select name="status" class="form-control">
                        <option value="">Tous les statuts</option>

                        <option value="actif"
                            {{ request('status') === 'actif' ? 'selected' : '' }}>
                            Actif
                        </option>

                        <option value="desactive"
                            {{ request('status') === 'desactive' ? 'selected' : '' }}>
                            Désactivé
                        </option>
                    </select>
                </div>

                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-search">
                        Rechercher
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="btn-reset">
                        Réinitialiser
                    </a>
                </div>

            </form>
        </div>

        {{-- TABLEAU DES UTILISATEURS --}}
        <div class="table-card">

            <div class="table-header">
                <h2>Liste des utilisateurs</h2>
            </div>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Rôle</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>
                                <td>
                                    <div class="user-name">
                                        {{ $user->name }}
                                    </div>

                                    <div class="user-email">
                                        {{ $user->email }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge-role">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $user->created_at
                                        ? $user->created_at->format('d/m/Y')
                                        : 'Non disponible' }}
                                </td>

                                <td>
                                    @if($user->is_active)
                                        <span class="badge-active">
                                            Actif
                                        </span>
                                    @else
                                        <span class="badge-inactive">
                                            Désactivé
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.users.toggleStatus', $user->id) }}"
                                        onsubmit="return confirm('Confirmer cette modification du compte ?');"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if($user->is_active)
                                            <button type="submit" class="btn-deactivate">
                                                Désactiver
                                            </button>
                                        @else
                                            <button type="submit" class="btn-activate">
                                                Réactiver
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">
                                    <div class="empty">
                                        <h3>Aucun utilisateur trouvé</h3>
                                        <p>Essayez de modifier vos critères de recherche.</p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="pagination-container">
                {{ $users->links() }}
            </div>

        </div>

        <div style="text-align:center;padding:25px;color:#81788D;font-size:12px;">
            EduFund © {{ date('Y') }} — Investir dans les idées de demain.
        </div>

    </div>
</div>

@endsection
