
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', fn() => view('welcome'));

// Login routes (public)
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'Login'])
    ->name('login.submit');


// All routes below require the user to be logged in.
Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');


    // Admin Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');


    // Inspector Dashboard
    Route::get('/inspector/dashboard', [DashboardController::class, 'inspector'])
        ->middleware('role:inspector')
        ->name('inspector.dashboard');


    // Operator Dashboard
    Route::get('/operator/dashboard', [DashboardController::class, 'operator'])
        ->middleware('role:operator')
        ->name('operator.dashboard');


    // Admin User Management
    Route::middleware(['role:admin'])->group(function () {

        // Display all users
        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('users.index');

             // Display all users
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])
            ->middleware('permission:users.edit')
            ->name('users.edit');

        // Show create user form
        Route::get('/users/create', [UserController::class, 'create'])
            ->middleware('permission:users.create')
            ->name('users.create');

        // Save new user
        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:users.create')
            ->name('users.store');

    });

});
