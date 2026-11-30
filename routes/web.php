
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\InvestmentController;


// ========================================
// PAGE D'ACCUEIL
// ========================================

Route::get('/', function () {
    return view('home');
})->name('home');


// ========================================
// AUTHENTIFICATION
// ========================================

Route::middleware('guest')->group(function () {

    // Inscription
    Route::get('/inscription', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/inscription', [AuthController::class, 'register'])
        ->name('register.store');

    // Connexion
    Route::get('/connexion', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/connexion', [AuthController::class, 'login'])
        ->name('login.store');
});


// ========================================
// DECONNEXION
// ========================================

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// PAGES ACCESSIBLES APRES CONNEXION
// ========================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ========================================
    // EXPLORER LES PROJETS
    // ========================================

    Route::get('/explorer', [ProjectController::class, 'explore'])
        ->name('projects.explore');


    // ========================================
    // ADMINISTRATION
    // ========================================

    Route::prefix('admin')->name('admin.')->group(function () {

        // Gestion des projets
        Route::get('/projects', [ProjectController::class, 'adminIndex'])
            ->name('projects.index');

        // Gestion des utilisateurs
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        // Activer / désactiver un utilisateur
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->name('users.toggleStatus');
    });


    // ========================================
    // GESTION DES PROJETS ENTREPRENEUR
    // ========================================

    Route::resource('projects', ProjectController::class)
        ->except(['show']);


    // ========================================
    // DETAILS D'UN PROJET
    // ========================================

    Route::get('/projects/{project}', [ProjectController::class, 'show'])
        ->name('projects.show');


    // ========================================
    // INVESTISSEUR : ENVOYER UNE PROPOSITION
    // ========================================

    Route::post('/projects/{project}/proposals', [ProposalController::class, 'store'])
        ->name('proposals.store');


    // ========================================
    // INVESTISSEUR : EFFECTUER UN INVESTISSEMENT
    // ========================================

    Route::post('/projects/{project}/investments', [InvestmentController::class, 'store'])
        ->name('investments.store');

});
