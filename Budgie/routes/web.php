<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil (Publique)
Route::get('/', function () {
    return view('accueil');
});

// Inscription
Route::get('/inscription', [AuthController::class, 'showInscription'])->name('inscription');
Route::post('/inscription', [AuthController::class, 'storeInscription'])->name('inscription.store');

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'storeLogin'])->name('login.store');

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Espace protégé (Nécessite d'être connecté)
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Gestion des comptes (Oceane)
    Route::get('/comptes', [CompteController::class, 'index'])->name('comptes.index');
    Route::get('/comptes/nouveau', [CompteController::class, 'create'])->name('comptes.create');
    Route::post('/comptes', [CompteController::class, 'store'])->name('comptes.store');
    Route::get('/profil', function () { return view('profil'); })->name('profil');

    // Historique et détails d'un compte (Main)
    Route::get('/compte/{id}', [AccountController::class, 'showAccountHistory'])->name('account.show');

    // Simulation (Main)
    Route::get('/simulation', function () {
        return view('simulation');
    })->name('simulation');
    
});