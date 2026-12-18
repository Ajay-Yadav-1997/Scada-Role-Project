<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'Login'])->name('login.submit');


Route::middleware(['auth', 'permission:users.view'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});

Route::middleware(['auth', 'permission:users.create'])->group(function () {
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});



// Route::middleware(['auth', 'permission:users.create'])->group(function () {

//     Route::get('/users/create', function () {
//         return 'Create User - Access Granted';
//     });

// });



Route::get('/test-permission', function () {

    // Get the admin user from database.
    $user = User::where('email', 'admin@gmail.com')->firstOrFail();

    // Check whether admin has users.view permission.
    if ($user->hasPermission('users.view')) {
        return 'Access Granted: You can view users.';
    }

    return abort(403, 'Access Denied.');
});