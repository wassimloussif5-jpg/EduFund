
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-lg rounded-4">

                <div class="card-header text-white text-center py-4"
                     style="background: linear-gradient(135deg, #7541a5, #a678c5); border-radius: 16px 16px 0 0;">

                    <h2 class="fw-bold mb-2">Créer un nouveau projet</h2>

                    <p class="mb-0">
                        Présentez votre idée et donnez-lui vie avec EduFund.
                    </p>

                </div>

                <div class="card-body p-4 p-md-5">

                    {{-- Message de publication immédiate --}}
                    <div class="alert alert-success rounded-3 mb-4">
                        <strong>Publication immédiate !</strong>
                        Votre projet sera publié automatiquement après son enregistrement.
                        Les investisseurs pourront le découvrir directement.
                    </div>

                    {{-- Messages d'erreur --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulaire --}}
                    <form action="{{ route('projects.store') }}" method="POST">
                        @csrf

                        {{-- Titre --}}
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                Titre du projet
                            </label>

                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="form-control form-control-lg"
                                placeholder="Exemple : Application intelligente"
                                value="{{ old('title') }}"
                                required
                            >

                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Catégorie --}}
                        <div class="mb-4">
                            <label for="category" class="form-label fw-semibold">
                                Catégorie du projet
                            </label>

                            <select
                                name="category"
                                id="category"
                                class="form-select form-select-lg"
                                required
                            >
                                <option value="">Choisir une catégorie</option>

                                @foreach ([
                                    'Technologie',
                                    'Santé',
                                    'Éducation',
                                    'Agriculture',
                                    'Environnement',
                                    'Commerce',
                                    'Finance',
                                    'Industrie',
                                    'Services',
                                    'Innovation sociale',
                                    'Art et culture',
                                    'Autre'
                                ] as $category)

                                    <option value="{{ $category }}"
                                        {{ old('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>

                                @endforeach
                            </select>

                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Description du projet
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                rows="6"
                                placeholder="Décrivez votre idée, ses objectifs et son impact..."
                                required
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Objectif de financement --}}
                        <div class="mb-4">
                            <label for="funding_goal" class="form-label fw-semibold">
                                Objectif de financement (DT)
                            </label>

                            <input
                                type="number"
                                name="funding_goal"
                                id="funding_goal"
                                class="form-control form-control-lg"
                                placeholder="Exemple : 5000"
                                min="1"
                                step="0.01"
                                value="{{ old('funding_goal') }}"
                                required
                            >

                            @error('funding_goal')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Boutons --}}
                        <div class="d-flex flex-column flex-md-row gap-3 mt-5">

                            <button
                                type="submit"
                                class="btn btn-lg text-white flex-grow-1"
                                style="background-color: #7541a5;"
                            >
                                <i class="fas fa-rocket me-2"></i>
                                Publier mon projet
                            </button>

                            <a
                                href="{{ route('projects.index') }}"
                                class="btn btn-outline-secondary btn-lg"
                            >
                                Annuler
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
