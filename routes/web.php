<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'index']);

Route::post('/register', [AuthController::class, 'create']);

Route::get('/login', [AuthController::class, 'showLogin']);

Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
