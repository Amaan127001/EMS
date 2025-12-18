<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TestController;

Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/', [AuthController::class, 'showRegister'])->name('home');
// Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');

// Auth
Route::middleware('guest')->group(function () {
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.post');
});

// Dashboard (auth)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::post('/profile/update/{user}', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/addresses/{user}', [DashboardController::class, 'updateAddresses'])->name('profile.addresses');

    // Qualifications
    Route::post('/qualifications', [DashboardController::class, 'addQualification'])->name('qualifications.add');
    Route::put('/qualifications/{qualification}', [DashboardController::class, 'updateQualification'])->name('qualifications.update');
    Route::delete('/qualifications/{qualification}', [DashboardController::class, 'removeQualification'])->name('qualifications.remove');
    // Route::post('/qualifications/{qualification}/toggle-select', [DashboardController::class, 'toggleSelectQualification'])->name('qualifications.toggleSelect');

    // Experiences
    Route::post('/experiences', [DashboardController::class, 'addExperience'])->name('experiences.add');
    Route::put('/experiences/{experience}', [DashboardController::class, 'updateExperience'])->name('experiences.update');
    Route::delete('/experiences/{experience}', [DashboardController::class, 'removeExperience'])->name('experiences.remove');
    // Route::post('/experiences/{experience}/toggle-select', [DashboardController::class, 'toggleSelectExperience'])->name('experiences.toggleSelect');
});

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'showLogin'])->name('admin.index');
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth','is_admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/users/{id}', [AdminController::class, 'viewUser'])->name('admin.users.show');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    });
});
