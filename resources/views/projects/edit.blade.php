
@extends('layouts.app')

@section('title', 'Modifier le projet - EduFund')

@section('content')

<style>
    .edit-page {
        min-height: 100vh;
        background: #FAF9FC;
        padding: 40px 20px;
    }

    .edit-container {
        max-width: 850px;
        margin: auto;
    }

    .edit-card {
        background: white;
        border: 1px solid #EDE7F3;
        border-radius: 17px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(40,20,65,.04);
    }

    .edit-page h1 {
        color: #292235;
        font-size: 28px;
        font-weight: 800;
    }

    .edit-page p {
        color: #81788D;
    }

    .edit-page .form-label {
        color: #292235;
        font-weight: 650;
        font-size: 14px;
    }

    .edit-page .form-control,
    .edit-page .form-select {
        border: 1px solid #E3DCEB;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
    }

    .edit-page .form-control:focus,
    .edit-page .form-select:focus {
        border-color: #7041A6;
        box-shadow: 0 0 0 3px rgba(112,65,166,.12);
    }

    .edit-submit {
        background: #7041A6;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 13px 22px;
        font-weight: 650;
    }

    .edit-submit:hover {
        background: #512B80;
    }

    .edit-back {
        color: #7041A6;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<div class="edit-page">
    <div class="edit-container">

        <a href="{{ route('projects.index') }}" class="edit-back">
            ← Retour à mes projets
        </a>

        <div class="mt-4 mb-4">
            <h1>Modifier mon projet</h1>
            <p>Mettez à jour les informations de votre projet.</p>
        </div>

        <div class="edit-card">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('projects.update', $project) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- TITRE -->
                <div class="mb-4">
                    <label for="title" class="form-label">
                        Nom du projet *
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $project->title) }}"
                        maxlength="255"
                        required
                    >
                </div>

                <!-- CATÉGORIE -->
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
                        @foreach([
                            'Technologie',
                            'Éducation',
                            'Santé',
                            'Agriculture',
                            'Environnement',
                            'Commerce',
                            'Art et culture',
                            'Autre'
                        ] as $category)

                            <option value="{{ $category }}"
                                {{ old('category', $project->category) == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <!-- DESCRIPTION -->
                <div class="mb-4">
                    <label for="description" class="form-label">
                        Description *
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="6"
                        minlength="20"
                        required
                    >{{ old('description', $project->description) }}</textarea>
                </div>

                <!-- OBJECTIF FINANCIER -->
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
                            value="{{ old('funding_goal', $project->funding_goal) }}"
                            min="1"
                            step="0.01"
                            required
                        >

                        <span class="input-group-text">DT</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-3">

                    <a href="{{ route('projects.index') }}"
                       class="btn btn-light border px-4 py-2">
                        Annuler
                    </a>

                    <button type="submit" class="edit-submit">
                        Enregistrer les modifications →
                    </button>

                </div>

            </form>
        </div>

    </div>
</div>

@endsection
