<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; // <-- TAMBAHAN BARU

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// AUTH ROUTES
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
Route::post('/forgot-password', [AuthController::class, 'processForgotPassword'])->name('forgot-password.process');

// ==========================================
// PROFILE ROUTES
// ==========================================
Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
Route::post('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');

// ==========================================
// DASHBOARD & NAVIGASI ROUTES (BARU)
// ==========================================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/course', [DashboardController::class, 'course'])->name('course');
Route::get('/participant', [DashboardController::class, 'participant'])->name('participant');
Route::get('/enrollment', [DashboardController::class, 'enrollment'])->name('enrollment');
Route::get('/akun-staff', [DashboardController::class, 'akunStaff'])->name('akun-staff');