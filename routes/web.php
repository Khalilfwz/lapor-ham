<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/robots.txt', function () {
    $body = \App\Support\PortfolioLock::isEnabled()
        ? "User-agent: *\nDisallow: /\n"
        : "User-agent: *\nDisallow:\n";

    return response($body, 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('robots');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('demo.auth')
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('demo.auth')
    ->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1')
    ->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('demo.auth')
    ->name('logout');

// Forgot & Reset Password (Non-Enumerating)
Route::get('/lupa-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-sandi', [AuthController::class, 'sendResetLink'])
    ->middleware('throttle:3,1')
    ->name('password.email');
Route::get('/reset-sandi/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-sandi', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// Authenticated Citizen & Demo Mode Report Routes (citizen.auth mendelegasikan ke auth saat demo off)
Route::middleware('citizen.auth')->group(function () {
    Route::get('/laporan-saya', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/buat', [ReportController::class, 'create'])->name('reports.create');
    Route::get('/laporan/{id}', [ReportController::class, 'show'])
        ->whereNumber('id')
        ->name('reports.show');
    Route::get('/laporan/{id}/bukti', [ReportController::class, 'downloadEvidence'])
        ->whereNumber('id')
        ->name('reports.evidence');
});

Route::post('/laporan', [ReportController::class, 'store'])
    ->middleware(['throttle:5,1', 'citizen.auth'])
    ->name('reports.store');

// User Profile Management (tetap auth asli; 404 saat demo/lock)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin 2-Step MFA Verification Routes (requires auth + admin role)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/mfa', [AdminController::class, 'showMfa'])->name('admin.mfa.show');
    Route::post('/admin/mfa', [AdminController::class, 'verifyMfa'])->name('admin.mfa.verify');
    Route::post('/admin/mfa/resend', [AdminController::class, 'resendMfa'])
        ->middleware('throttle:3,1')
        ->name('admin.mfa.resend');
});

// Admin Protected Routes (requires auth + admin role + verified MFA)
Route::middleware(['auth', 'admin', 'admin.mfa'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/laporan/{id}', [AdminController::class, 'updateStatus'])
        ->whereNumber('id')
        ->name('admin.reports.update');
    Route::get('/admin/security-logs', [AdminController::class, 'securityLogs'])->name('admin.security-logs');
});