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

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authenticated routes
Route::middleware('auth')->group(function(){

    // Dashboard
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

    // Contacts CRUD
    Route::resource('contacts', ContactController::class);
    Route::get('contacts-import', [ContactController::class,'importForm'])->name('contacts.importForm');
    Route::post('contacts-import', [ContactController::class,'import'])->name('contacts.import');

    // Categories CRUD
    Route::resource('categories', CategoryController::class);

    // Messages
    Route::get('messages', [MessageWebController::class,'index'])->name('messages.index');
    Route::post('messages/send', [MessageWebController::class,'send'])->name('messages.send');
    Route::get('messages/history', [MessageWebController::class,'history'])->name('messages.history');

    /*
    |--------------------------------------------------------------------------
    | Admin (SuperAdmin uniquement)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:SuperAdmin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Users management
            Route::resource('users', UserController::class)->except(['show']);

            // Roles management
            Route::resource('roles', RoleController::class)->except(['show', 'destroy']);

            // Permissions
            Route::get('permissions', [PermissionController::class,'index'])->name('permissions.index');
            Route::post('permissions', [PermissionController::class,'store'])->name('permissions.store');
        });
});


// Auth routes (login, register, etc.)
require __DIR__.'/auth.php';
