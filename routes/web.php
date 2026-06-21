<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ForgotPasswordController;


// ==========================================
// 1. GUEST ACCESS ROUTES (Authentication & Modals)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showWelcome'])->name('welcome');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::post('/login/step1', [AuthController::class, 'processLoginStep1'])->name('login.step1.submit');
    Route::post('/login/step2', [AuthController::class, 'processLoginStep2'])->name('login.step2.submit');

    // Forgot Password OTP flow
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('forgot.password');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('forgot.password.submit');
    Route::get('/verify-otp', [ForgotPasswordController::class, 'showVerifyForm'])->name('otp.verify');
    Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('otp.verify.submit');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset.submit');
});

// ==========================================
// 2. AUTHENTICATED GENERAL ROUTES
// ==========================================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // ======================================
    // 2.1 NASABAH / CUSTOMER SEGMENT
    // ======================================
    Route::get('/dashboard', [NasabahController::class, 'dashboard'])->name('nasabah.dashboard');
    Route::get('/nasabah/apply', [NasabahController::class, 'input'])->name('nasabah.input');
    Route::post('/nasabah/hitung', [NasabahController::class, 'hitung'])->name('nasabah.hitung');
    Route::get('/nasabah/hasil/{id}', [NasabahController::class, 'hasil'])->name('nasabah.hasil');
    Route::get('/nasabah/simulasi', [NasabahController::class, 'simulasi'])->name('nasabah.simulasi');
    Route::get('/nasabah/riwayat', [NasabahController::class, 'riwayat'])->name('nasabah.riwayat');

    // ======================================
    // 2.2 ADMIN SEGMENT
    // ======================================
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/nasabah/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.nasabah.status');
    Route::delete('/admin/nasabah/{id}/delete', [AdminController::class, 'delete'])->name('admin.nasabah.delete');
});
