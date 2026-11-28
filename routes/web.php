<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Citizen Reports
    Route::get('/laporan-saya', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/buat', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{id}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/laporan/{id}/bukti', [ReportController::class, 'downloadEvidence'])->name('reports.evidence');

    // Admin Dashboard & Audit Logs
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/laporan/{id}', [AdminController::class, 'updateStatus'])->name('admin.reports.update');
    Route::get('/admin/security-logs', [AdminController::class, 'securityLogs'])->name('admin.security-logs');
});