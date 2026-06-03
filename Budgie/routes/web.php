<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Ne pas oublier d'ajouter cette ligne pour Auth::check()
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\RevenusController;
use App\Http\Controllers\DepensesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }    
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    
    // Inscription
    Route::get('/inscription', [AuthController::class, 'showInscription'])->name('inscription');
    Route::post('/inscription', [AuthController::class, 'storeInscription'])->name('inscription.store');

    // Connexion
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'storeLogin'])->name('login.store');

});

// Déconnexion (Accessible uniquement si on est connecté, logique !)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

//Espace protégé (Nécessite d'être CONNECTÉ)
Route::middleware('auth')->group(function () {
    
    // Dashboard(compte)
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/comptes/nouveau', [CompteController::class, 'create'])->name('comptes.create');
    Route::post('/comptes', [CompteController::class, 'store'])->name('comptes.store');
    Route::get('/profil', function () { return view('profil'); })->name('profil');

    // Historique et détails d'un compte (Main)
    Route::get('/compte/{id}', [AccountController::class, 'showAccountHistory'])->name('account.show');

    // Revenus
    Route::get('/revenus/nouveau', [RevenusController::class, 'create'])->name('revenus.create');
    Route::post('/revenus', [RevenusController::class, 'store'])->name('revenus.store');

    // Dépenses
    Route::get('/depenses/nouveau', [DepensesController::class, 'create'])->name('depenses.create');
    Route::post('/depenses', [DepensesController::class, 'store'])->name('depenses.store');

    // Simulation (Main)
    Route::get('/simulation', function () {
        return view('simulation');
    })->name('simulation');
    
});