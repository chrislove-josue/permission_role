<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {

    // Tableau de bord dynamique selon le rôle/permission
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Partenariats via DashboardController
    Route::middleware('can:gestion partenariat')->group(function () {
        Route::get('/dashboard/partenariat/create', [DashboardController::class, 'create'])
            ->name('dashboard.partenariat.create');
        Route::post('/dashboard/partenariat', [DashboardController::class, 'store'])
            ->name('dashboard.partenariat.store');
        Route::get('/dashboard/partenariat/{partenariat}/edit', [DashboardController::class, 'edit'])
            ->name('dashboard.partenariat.edit');
        Route::put('/dashboard/partenariat/{partenariat}', [DashboardController::class, 'update'])
            ->name('dashboard.partenariat.update');
        Route::delete('/dashboard/partenariat/{partenariat}', [DashboardController::class, 'destroy'])
            ->name('dashboard.partenariat.destroy');
    });

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes (login, register, etc.)
require __DIR__.'/auth.php';
