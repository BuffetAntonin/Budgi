<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

const CONTROLLEUR = "App\\Http\\Controllers\\";

Route::get('/', [CONTROLLEUR . DashboardController::class, 'dashboard']);
Route::get('/compte/{id}', [CONTROLLEUR . AccountController::class, 'showAccountHistory'])->name('account.show');

Route::get('/simulation', function () {
    return view('simulation');
})->name('simulation');