<?php

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Account;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\SimulationController;
use App\Http\Controllers\RevenusController;
use App\Http\Controllers\DepensesController;
use App\Http\Controllers\SubscriptionController;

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

Route::get('/email/verify', function () {
    return view('verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect()->route('dashboard')->with('success', 'Votre adresse e-mail a été vérifiée avec succès.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

// Déconnexion (Accessible uniquement si on est connecté, logique !)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

//Espace protégé (Nécessite d'être CONNECTÉ et vérifié)
//Route::middleware(['auth', 'verified'])->group(function () {
Route::middleware(['auth'])->group(function () {
    Route::post('/subscription/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::get('/subscription/checkout', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::get('/subscription/success', [SubscriptionController::class, 'success'])->name('subscription.success');
    // Dashboard(compte)
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/comptes/nouveau', [CompteController::class, 'create'])->name('comptes.create');
    Route::post('/comptes', [CompteController::class, 'store'])->name('comptes.store');
    Route::get('/profil', function () {
        return view('profil', [
            'accountCount' => Auth::user()->accounts()->count(),
        ]);
    })->name('profil');
    Route::get('/profil/editer', [AuthController::class, 'editProfile'])->name('profil.edit');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profil.update');
    Route::delete('/profil', [AuthController::class, 'destroyProfile'])->name('profil.destroy');

    // Historique et détails d'un compte (Main)
    Route::get('/compte/{id}', [AccountController::class, 'showAccountHistory'])->name('account.show');
    Route::get('/compte/{id}/editer', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/compte/{id}', [AccountController::class, 'update'])->name('account.update');
    Route::delete('/compte/{id}', [AccountController::class, 'destroy'])->name('account.destroy');
    Route::get('/compte/{id}/gerer', [AccountController::class, 'manageTransactions'])->name('account.manage');

    // Revenus
    Route::get('/revenus/nouveau', [RevenusController::class, 'create'])->name('revenus.create');
    Route::post('/revenus', [RevenusController::class, 'store'])->name('revenus.store');
    Route::get('/revenus/{id}/editer', [RevenusController::class, 'edit'])->name('revenus.edit');
    Route::put('/revenus/{id}', [RevenusController::class, 'update'])->name('revenus.update');
    Route::delete('/revenus/{id}', [RevenusController::class, 'destroy'])->name('revenus.destroy');

    // Dépenses
    Route::get('/depenses/nouveau', [DepensesController::class, 'create'])->name('depenses.create');
    Route::post('/depenses', [DepensesController::class, 'store'])->name('depenses.store');
    Route::get('/depenses/{id}/editer', [DepensesController::class, 'edit'])->name('depenses.edit');
    Route::put('/depenses/{id}', [DepensesController::class, 'update'])->name('depenses.update');
    Route::delete('/depenses/{id}', [DepensesController::class, 'destroy'])->name('depenses.destroy');
    
    Route::post('/accounts/{id}/share', [AccountController::class, 'shareAccount'])->name('accounts.share');
    // Simulation (Main)
    Route::get('/simulation', [SimulationController::class, 'index'])->name('simulation');
    // Ajoute ceci avec tes autres routes
    Route::delete('/accounts/{accountId}/share/{userId}', [AccountController::class, 'removeShare'])->name('accounts.share.remove');
});
