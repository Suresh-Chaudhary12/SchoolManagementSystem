<?php

use App\Http\Controllers\Frontend\AdmissionController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\StudentController;
use Illuminate\Support\Facades\Route;



Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');



Route::get('/admission', [AdmissionController::class, 'showForm'])
    ->name('register');

Route::post('/admission', [AdmissionController::class, 'submit'])
    ->name('admission.request.submit');


    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);


    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])
        ->name('student.dashboard');


