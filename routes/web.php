<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExtensionController;
use App\Http\Controllers\TypeController;
use Illuminate\Support\Facades\Route;

// Accessible uniquement aux visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // 5 tentatives par minute au maximum
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Accessible uniquement aux utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('cards', CardController::class);
    Route::resource('extensions', ExtensionController::class);
    Route::resource('types', TypeController::class);
});
