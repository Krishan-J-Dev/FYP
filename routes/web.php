<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get("register",[AuthController::class, "showRegisterForm"])->name("register");

Route::post("register",[AuthController::class, "register"])->name("register.post");

Route::get("dashboard", function () {return view ('dashboard');})->name("dashboard")->middleware('auth');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected Service Request Routes
Route::middleware('auth')->group(function () {
    Route::get('/requests/create', [ServiceRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [ServiceRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{id}', [ServiceRequestController::class, 'show'])->name('requests.show');

// NEW: Hire Mechanic Route
    Route::post('/requests/{id}/hire', [ServiceRequestController::class, 'hire'])->name('requests.hire');
});

