<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// AUTH ROUTES (TANPA LOGIN)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
Route::post('/forgot-password', [AuthController::class, 'processForgotPassword'])->name('forgot-password.process');

// ==========================================
// ROUTES YANG WAJIB LOGIN (AUTH)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Profile Routes
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');

    // Dashboard & Navigasi Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/course', [DashboardController::class, 'course'])->name('course');
    Route::get('/participant', [DashboardController::class, 'participant'])->name('participant');
    Route::get('/enrollment', [DashboardController::class, 'enrollment'])->name('enrollment');
    Route::get('/akun-staff', [DashboardController::class, 'akunStaff'])->name('akun-staff');

    // Admin Routes (Full CRUD)
    Route::middleware(['check.role:admin'])->group(function () {
        Route::resource('courses', App\Http\Controllers\CourseController::class);
        Route::resource('participants', App\Http\Controllers\ParticipantController::class);
        Route::resource('enrollments', App\Http\Controllers\EnrollmentController::class);
        Route::resource('staff', App\Http\Controllers\StaffController::class);
    });

    // Operator Routes
    Route::middleware(['check.role:operator'])->group(function () {
        Route::get('/operator/participants', [App\Http\Controllers\ParticipantController::class, 'index'])
            ->name('operator.participants.index');
        Route::get('/operator/participants/create', [App\Http\Controllers\ParticipantController::class, 'create'])
            ->name('operator.participants.create');
        Route::post('/operator/participants', [App\Http\Controllers\ParticipantController::class, 'store'])
            ->name('operator.participants.store');
    });
});

// ==========================================
// PUBLIC REGISTRATION (TANPA LOGIN)
// ==========================================
Route::get('/registrasi-publik', [App\Http\Controllers\PublicRegistrationController::class, 'showForm'])
    ->name('public.register');
Route::post('/registrasi-publik', [App\Http\Controllers\PublicRegistrationController::class, 'store'])
    ->name('public.register.store');

// Alias /daftar (URL seperti punya teman)
Route::get('/daftar', [App\Http\Controllers\PublicRegistrationController::class, 'showForm'])
    ->name('public.register.daftar');