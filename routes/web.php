<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// dashboard
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

// login
Route::get('login', [AuthController::class, 'login'])->name('login');

// user
Route::get('user', [UserController::class, 'index'])->name('user');

// tugas
Route::get('tugas', [TugasController::class, 'index'])->name('tugas');

