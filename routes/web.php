<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaladiyaController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SignalementController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:personne')->group(function () {
        Route::resource('signalements', SignalementController::class)->except(['show']);
    });

    Route::middleware('role:baladiya')->group(function () {
        Route::get('/baladiyas/signalements', [BaladiyaController::class, 'signalements'])->name('baladiyas.signalements');
        Route::post('/baladiyas/assigner/{signalement}', [BaladiyaController::class, 'assignerCompany'])->name('baladiyas.assigner');
        Route::delete('/baladiyas/signalements/{signalement}', [BaladiyaController::class, 'destroySignalement'])->name('baladiyas.signalements.destroy');
        Route::resource('companies', CompanyController::class)->only(['index', 'destroy']);
    });

    Route::middleware('role:company')->group(function () {
        Route::get('/companies/{company}/signalements', [CompanyController::class, 'signalements'])->name('companies.signalements');
        Route::post('/companies/changer-statut/{signalement}', [CompanyController::class, 'changerStatut'])->name('companies.changerStatut');
    });
});
