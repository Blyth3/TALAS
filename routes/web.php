<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\TeacherController;

// Authentication Routes (public)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public home route - redirect based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {
    // Reading Assessment Dashboard (all authenticated users)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Teacher Routes (teachers only)
    Route::get('/teacher/materials', [TeacherController::class, 'materials'])->name('teacher.materials');
    Route::get('/teacher/materials/{library}', [TeacherController::class, 'showMaterial'])->name('teacher.material.show');
    Route::get('/teacher/materials/{library}/download', [TeacherController::class, 'downloadMaterial'])->name('teacher.material.download');
    Route::get('/teacher/materials/{library}/select', [TeacherController::class, 'selectClassAndStudents'])->name('teacher.material.select');
    Route::get('/teacher/assessment/{library}', [TeacherController::class, 'startAssessment'])->name('teacher.assessment');
    Route::post('/teacher/assessment/{library}', [TeacherController::class, 'submitAssessment'])->name('teacher.assessment.submit');
    Route::get('/teacher/results', [TeacherController::class, 'results'])->name('teacher.results');
    
    // Admin Routes (admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('libraries', LibraryController::class);
        Route::post('/libraries/{library}/questions', [LibraryController::class, 'addQuestions'])->name('libraries.questions.add');
    });
});
