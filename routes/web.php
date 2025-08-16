<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// --- Public Routes ---
// These routes are accessible to everyone.

// The root of the site redirects to the login page.
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');


// --- Protected Routes ---
// This group requires the user to be authenticated (logged in).
Route::middleware('auth')->group(function () {

    // The main dashboard page.
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Routes for managing users.
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    // You can add more protected routes here in the future.
});
