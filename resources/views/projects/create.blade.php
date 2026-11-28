
@extends('layouts.app')

@section('title', 'Nouveau projet - EduFund')

@section('content')

<style>
    .create-page {
        min-height: 100vh;
        background: #FAF9FC;
        padding: 40px 20px;
    }

    .create-container {
        max-width: 850px;
        margin: auto;
    }

    .create-header {
        margin-bottom: 25px;
    }

    .create-header h1 {
        color: #292235;
        font-size: 28px;
        font-weight: 800;
    }

    .create-header p {
        color: #81788D;
    }

    .create-card {
        background: white;
        border: 1px solid #EDE7F3;
        border-radius: 17px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(40, 20, 65, .04);
    }

    .form-label {
        color: #292235;
        font-weight: 650;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .form-control,
    .form-select {
        border: 1px solid #E3DCEB;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #7041A6;
        box-shadow: 0 0 0 3px rgba(112, 65, 166, .12);
    }

    .form-text {
        color: #81788D;
        font-size: 12px;
    }

    .submit-btn {
        background: #7041A6;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 13px 22px;
        font-weight: 650;
        cursor: pointer;
    }

    .submit-btn:hover {
        background: #512B80;
        color: white;
    }

    .back-btn {
        color: #7041A6;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    @media (max-width: 600px) {
        .create-page {
            padding: 25px 12px;
        }

        .create-card {
            padding: 20px;
        }
    }
</style>

<div class="create-page">
    <div class="create-container">

        <div class="create-header">
            <a href="{{ route('projects.index') }}" class="back-btn">
                ← Retour à mes projets
            </a>

            <h1 class="mt-4">Créer un nouveau projet</h1>

            <p>
                Présentez votre idée et définissez votre objectif de financement.
            </p>
        </div>

        <div class="create-card">

            <div class="mb-4">
                <h5 class="fw-bold" style="color:#512B80;">
                    Informations du projet
                </h5>

                <p class="text-secondary small">
                    Remplissez les informations ci-dessous pour soumettre votre projet.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Veuillez corriger les erreurs suivantes :</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                {{-- NOM DU PROJET --}}
                <div class="mb-4">
                    <label for="title" class="form-label">
                        Nom du projet *
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control"
                        placeholder="Ex : Application de gestion intelligente"
                        value="{{ old('title') }}"
                        maxlength="255"
                        required
                    >
                </div>

                {{-- CATÉGORIE --}}
                <div class="mb-4">
                    <label for="category" class="form-label">
                        Catégorie *
                    </label>

                    <select
                        id="category"
                        name="category"
                        class="form-select"
                        required
                    >
                        <option value="">Choisir une catégorie</option>

                        @php
                            $categories = [
                                'Technologie',
                                'Santé',
                                'Éducation',
                                'Agriculture',
                                'Environnement',
                                'Commerce',
                                'Finance',
                                'Industrie',
                                'Services',
                                'Innovation sociale'
                            ];
                        @endphp

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category }}"
                                {{ old('category') == $category ? 'selected' : '' }}
                            >
                                {{ $category }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- DESCRIPTION --}}
                <div class="mb-4">
                    <label for="description" class="form-label">
                        Description du projet *
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="6"
                        minlength="20"
                        placeholder="Expliquez votre idée, le problème que vous souhaitez résoudre et votre solution..."
                        required
                    >{{ old('description') }}</textarea>

                    <div class="form-text">
                        Minimum 20 caractères. Soyez précis pour convaincre les investisseurs.
                    </div>
                </div>

                {{-- OBJECTIF DE FINANCEMENT --}}
                <div class="mb-4">
                    <label for="funding_goal" class="form-label">
                        Objectif de financement (DT) *
                    </label>

                    <div class="input-group">
                        <input
                            type="number"
                            id="funding_goal"
                            name="funding_goal"
                            class="form-control"
                            placeholder="Ex : 15000"
                            value="{{ old('funding_goal') }}"
                            min="1"
                            step="0.01"
                            required
                        >

                        <span class="input-group-text">DT</span>
                    </div>

                    <div class="form-text">
                        Indiquez le montant nécessaire pour réaliser votre projet.
                    </div>
                </div>

                {{-- INFORMATION --}}
                <div
                    class="alert mb-4"
                    style="background:#F5EFFB;color:#512B80;border:1px solid #E8DDF3;"
                >
                    <strong>À savoir :</strong>
                    Votre projet sera soumis à validation avant son approbation sur EduFund.
                </div>

                {{-- BOUTONS --}}
                <div class="d-flex flex-wrap justify-content-between gap-3">

                    <a
                        href="{{ route('projects.index') }}"
                        class="btn btn-light border px-4 py-2"
                    >
                        Annuler
                    </a>

                    <button type="submit" class="submit-btn">
                        Publier mon projet →
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection
