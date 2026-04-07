<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil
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

// Comptes (protégé par auth)
Route::middleware('auth')->group(function () {
    Route::get('/comptes', [CompteController::class, 'index'])->name('comptes.index');
    Route::get('/comptes/nouveau', [CompteController::class, 'create'])->name('comptes.create');
    Route::post('/comptes', [CompteController::class, 'store'])->name('comptes.store');
    Route::get('/profil', function () { return view('profil'); })->name('profil');
});