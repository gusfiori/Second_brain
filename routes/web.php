<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
    ? redirect()->route('dashboard')
    : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'index'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'create'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::patch('/notes/{note}/pin', [NoteController::class, 'togglePin'])
        ->name('notes.toggle-pin');

    Route::get('/notes/archived', [NoteController::class, 'archived'])
        ->name('notes.archived');

    Route::patch('/notes/{note}/restore', [NoteController::class, 'restore'])
        ->name('notes.restore');

    Route::patch('/notes/{note}/archive', [NoteController::class, 'archive'])
        ->name('notes.archive');

    Route::resource('notes', NoteController::class)
        ->only(['index', 'create', 'store', 'show', 'update', 'edit', 'destroy']);

    Route::resource('topics', TopicController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
});
