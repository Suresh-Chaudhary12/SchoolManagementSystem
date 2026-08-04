<?php

use App\Http\Controllers\Frontend\AdmissionController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\StudentController;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC ROUTES ====================

// Home & About
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// School Routes
Route::get('/schools', [PageController::class, 'schools'])->name('frontend.schools');
Route::get('/schools/{id}', [PageController::class, 'schoolDetail'])->name('frontend.school.detail');

// Admission/Registration Routes
Route::get('/admission', [AdmissionController::class, 'showForm'])
    ->name('register');

Route::post('/admission', [AdmissionController::class, 'submit'])
    ->name('admission.request.submit');

// ==================== AUTH ROUTES ====================

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ==================== PROTECTED ROUTES ====================

Route::middleware(['auth'])->group(function () {
    // Student Dashboard
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])
        ->name('student.dashboard');
});


