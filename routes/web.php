<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes with role-based access control
// Administrator routes
Route::middleware(['auth', 'role:Administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

// Operative routes
Route::middleware(['auth', 'role:Operativo'])->prefix('operativo')->name('operativo.')->group(function () {
    Route::get('/dashboard', [OperativoDashboardController::class, 'index'])->name('dashboard');
});

// Route accessible by both Administrators and Operatives
Route::middleware(['auth', 'role:Administrador,Operativo'])->get('/reports', function () {
    return view('reports');
})->name('reports');