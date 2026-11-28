<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ProposalController;

// PAGE D'ACCUEIL
Route::get('/', function () {
    return view('home');
})->name('home');


// AUTHENTIFICATION
Route::middleware('guest')->group(function () {

    Route::get('/inscription', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/inscription', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/connexion', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/connexion', [AuthController::class, 'login'])
        ->name('login.store');
});


// DECONNEXION
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// PAGES ACCESSIBLES APRES CONNEXION
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // EXPLORER LES PROJETS
    Route::get('/explorer', [ProjectController::class, 'explore'])
        ->name('projects.explore');


    // ADMINISTRATION
    Route::prefix('admin')->name('admin.')->group(function () {

        // GESTION DES PROJETS
        Route::get('/projects', [ProjectController::class, 'adminIndex'])
            ->name('projects.index');

        Route::patch('/projects/{project}/approve', [ProjectController::class, 'approve'])
            ->name('projects.approve');

        Route::patch('/projects/{project}/reject', [ProjectController::class, 'reject'])
            ->name('projects.reject');


        // GESTION DES UTILISATEURS
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->name('users.toggleStatus');
    });


    // GESTION DES PROJETS DE L'ENTREPRENEUR
    // Cette déclaration doit rester avant /projects/{project}
    Route::resource('projects', ProjectController::class)
        ->except(['show']);


    // DETAILS D'UN PROJET
    Route::get('/projects/{project}', [ProjectController::class, 'show'])
        ->name('projects.show');


    // INVESTISSEUR : ENVOYER UNE PROPOSITION
    Route::post('/projects/{project}/proposals', [ProposalController::class, 'store'])
        ->name('proposals.store');

});
