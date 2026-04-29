<?php
// routes/web.php

use App\Http\Controllers\SignupController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::post('/signup', [SignupController::class, 'register'])->name('signup.register');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard routes with authentication middleware
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/workouts', [DashboardController::class, 'storeWorkout'])->name('workouts.store');
    Route::put('/workouts/{workout}', [DashboardController::class, 'updateWorkout'])->name('workouts.update');
    Route::delete('/workouts/{workout}', [DashboardController::class, 'destroyWorkout'])->name('workouts.destroy');
});
