<?php

use App\Http\Controllers\Frontend\AdmissionController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\StudentController;
use App\Http\Controllers\Frontend\TeacherController;
use Illuminate\Support\Facades\Route;



// Home & About
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// School Routes
Route::get('/schools', [PageController::class, 'schools'])->name('frontend.schools');
Route::get('/schools/{id}', [PageController::class, 'schoolDetail'])->name('frontend.school.detail');


Route::get('/admission', [AdmissionController::class, 'showForm'])
    ->name('register');

Route::post('/admission', [AdmissionController::class, 'submit'])
    ->name('admission.request.submit');



Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgetPasswordForm'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');



Route::middleware(['auth:student'])->prefix('student')->name('student.')->group(function () {
    // Student Dashboard
    Route::get('/dashboard', [StudentController::class, 'dashboard'])
        ->name('dashboard');
         Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::get('/attendance', [StudentController::class, 'attendance'])->name('attendance');
    Route::get('/results', [StudentController::class, 'results'])->name('results');
    Route::get('/fees', [StudentController::class, 'fees'])->name('fees');
    Route::get('/notices', [StudentController::class, 'notices'])->name('notices');
Route::get('/timetable', [StudentController::class, 'timetable'])->name('timetable');
Route::patch('/profile/photo',[StudentController::class, 'updateProfilePhoto'])->name('profile.photo.update');
  Route::patch('/password/update', [StudentController::class, 'updatePassword'])->name('password.update');

});


Route::middleware(['auth:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    // Teacher Dashboard
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])
        ->name('dashboard');
    Route::get('/profile', [TeacherController::class, 'profile'])
        ->name('profile');
         Route::get('/attendance', [TeacherController::class, 'attendance'])->name('attendance');
        Route::get('/subjects', [TeacherController::class, 'subjects'])->name('subjects');
        Route::get('/results', [TeacherController::class, 'results'])->name('results');
        Route::get('/exams', [TeacherController::class, 'exams'])->name('exams');
        Route::get('/fees', [TeacherController::class, 'fees'])->name('fees');
        Route::get('/notices', [TeacherController::class, 'notices'])->name('notices');
});
