<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TroubleshootController;
use App\Http\Controllers\ChatbotController;

Route::middleware(['auth'])->group(function () {

    Route::post('/requests/{id}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

Route::get('/',function(){
    return view('welcome');
})->name('home');

Route::get("register",[AuthController::class, "showRegisterForm"])->name("register");

Route::post("register",[AuthController::class, "register"])->name("register.post");

Route::get("dashboard", function () {return view ('dashboard');})->name("dashboard")->middleware('auth');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');


Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected Service Request Routes
Route::middleware('auth')->group(function () {
    Route::get('/requests/create', [ServiceRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [ServiceRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{id}', [ServiceRequestController::class, 'show'])->name('requests.show');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/provider/profile/update', [DashboardController::class, 'updateProviderProfile'])->name('provider.profile.update');
    Route::post('/requests/{id}/complete', [DashboardController::class, 'completeRequest'])->name('requests.complete');

    Route::post('/requests/{id}/review', [ReviewController::class, 'store'])->name('reviews.store');

    Route::post('/requests/{id}/hire', [ServiceRequestController::class, 'hire'])->name('requests.hire');

    Route::post('/requests/{id}/cancel', [DashboardController::class, 'cancelRequest'])->name('requests.cancel');

    Route::post('/admin/mechanics/{id}/toggle-verify', [DashboardController::class, 'toggleMechanicVerify'])->name('admin.mechanics.verify');
    Route::post('/admin/tow-services/{id}/toggle-verify', [DashboardController::class, 'toggleTowVerify'])->name('admin.tow.verify');
    Route::delete('/admin/users/{id}', [DashboardController::class, 'deleteUser'])->name('admin.users.delete');
    Route::delete('/admin/reviews/{id}', [DashboardController::class, 'deleteReview'])->name('admin.reviews.delete');
    Route::post('/admin/troubleshoot/store', [DashboardController::class, 'storeTroubleshootGuide'])->name('admin.troubleshoot.store');
    Route::delete('/admin/troubleshoot/{id}', [DashboardController::class, 'deleteTroubleshootGuide'])->name('admin.troubleshoot.delete');

    Route::get('/troubleshoot', [TroubleshootController::class, 'index'])->name('troubleshoot.index');

    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/ask', [ChatbotController::class, 'sendMessage'])->name('chatbot.ask');
    Route::post('/chatbot/reset', [ChatbotController::class, 'resetChat'])->name('chatbot.reset');
});

