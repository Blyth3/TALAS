<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\LocationController;

// Authentication Routes (public - only for guests)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Terms and Agreement Route (public)
    Route::get('/terms', [AuthController::class, 'showTerms'])->name('terms');
    
    // Simple Password Reset Routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'simpleReset'])->name('password.simple-reset');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public home route - redirect based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {
    // Reading Assessment Dashboard (all authenticated users)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/location-data', [DashboardController::class, 'locationData'])->name('dashboard.location-data');
    
    // Debug route for profile pictures
    Route::get('/debug/profile-pictures', function() {
        $user = auth()->user();
        if (!$user) {
            return 'Not authenticated';
        }
        
        $profilePictures = \App\Models\User::whereNotNull('profile_picture')->get(['id', 'name', 'profile_picture']);
        
        $debug = [
            'app_url' => config('app.url'),
            'storage_url' => config('filesystems.disks.public.url'),
            'current_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'profile_picture' => $user->profile_picture,
                'storage_url' => $user->profile_picture ? \Storage::url($user->profile_picture) : null
            ],
            'all_users_with_pictures' => $profilePictures->map(function($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'profile_picture' => $u->profile_picture,
                    'storage_url' => \Storage::url($u->profile_picture)
                ];
            })
        ];
        
        return response()->json($debug, 200, [], JSON_PRETTY_PRINT);
    });
    
    // Profile Routes (all authenticated users)
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    
    // Teacher Routes (teachers only)
    Route::get('/teacher/materials', [TeacherController::class, 'materials'])->name('teacher.materials');
    Route::get('/teacher/materials/{library}', [TeacherController::class, 'showMaterial'])->name('teacher.material.show');
    Route::get('/teacher/materials/{library}/download', [TeacherController::class, 'downloadMaterial'])->name('teacher.material.download');
    Route::get('/teacher/materials/{library}/select', [TeacherController::class, 'selectClassAndStudents'])->name('teacher.material.select');
    Route::get('/teacher/assessment/{library}', [TeacherController::class, 'startAssessment'])->name('teacher.assessment');
    Route::get('/teacher/assessment/{library}/reading-phase', [TeacherController::class, 'readingPhase'])->name('teacher.assessment.reading-phase');
    Route::get('/teacher/assessment/{library}/reading-level', [TeacherController::class, 'readingLevelEvaluation'])->name('teacher.assessment.reading-level');
    Route::post('/teacher/assessment/{library}/reading-level', [TeacherController::class, 'processReadingLevelEvaluation'])->name('teacher.assessment.reading-level.process');
    Route::get('/teacher/assessment/{library}/questions', [TeacherController::class, 'showQuestions'])->name('teacher.assessment.questions');
    Route::post('/teacher/assessment/{library}', [TeacherController::class, 'submitAssessment'])->name('teacher.assessment.submit');
    Route::get('/teacher/assessment/results/{assessment}', [TeacherController::class, 'showAssessmentResults'])->name('teacher.assessment.results');
    Route::get('/teacher/results', [TeacherController::class, 'results'])->name('teacher.results');
    
    // Teacher Class Management Routes
    Route::get('/teacher/classes', [TeacherController::class, 'classes'])->name('teacher.classes');
    Route::get('/teacher/classes/create', [TeacherController::class, 'createClass'])->name('teacher.class.create');
    Route::post('/teacher/classes', [TeacherController::class, 'storeClass'])->name('teacher.class.store');
    Route::delete('/teacher/classes/{classRoom}', [TeacherController::class, 'deleteClass'])->name('teacher.class.delete');
    Route::post('/teacher/classes/{classRoom}/archive', [TeacherController::class, 'archiveClass'])->name('teacher.class.archive');
    Route::post('/teacher/classes/{classRoom}/unarchive', [TeacherController::class, 'unarchiveClass'])->name('teacher.class.unarchive');
    Route::get('/teacher/classes/{classRoom}/students', [TeacherController::class, 'classStudents'])->name('teacher.class.students');
    
    // Teacher Student Management Routes
    Route::get('/teacher/classes/{classRoom}/students/create', [TeacherController::class, 'createStudent'])->name('teacher.student.create');
    Route::post('/teacher/classes/{classRoom}/students', [TeacherController::class, 'storeStudent'])->name('teacher.student.store');
    Route::get('/teacher/classes/{classRoom}/students/{student}/edit', [TeacherController::class, 'editStudent'])->name('teacher.student.edit');
    Route::put('/teacher/classes/{classRoom}/students/{student}', [TeacherController::class, 'updateStudent'])->name('teacher.student.update');
    Route::delete('/teacher/classes/{classRoom}/students/{student}', [TeacherController::class, 'deleteStudent'])->name('teacher.student.delete');
    
    // Reading Coordinator Routes (reading coordinators only)
    Route::middleware('role:school_coordinator')->group(function () {
        Route::get('/coordinator/school', [DashboardController::class, 'index'])->name('coordinator.school.dashboard');
    });
    
    Route::middleware('role:district_coordinator')->group(function () {
        Route::get('/coordinator/district', [DashboardController::class, 'index'])->name('coordinator.district.dashboard');
    });
    
    Route::middleware('role:division_coordinator')->group(function () {
        Route::get('/coordinator/division', [DashboardController::class, 'index'])->name('coordinator.division.dashboard');
    });
    
    Route::middleware('role:clmd_coordinator')->group(function () {
        Route::get('/coordinator/clmd', [DashboardController::class, 'index'])->name('coordinator.clmd.dashboard');
    });
    
    // Location Management Routes (all authenticated users)
    Route::get('/api/regions', [LocationController::class, 'getRegions'])->name('api.regions');
    Route::get('/api/divisions/{region}', [LocationController::class, 'getDivisions'])->name('api.divisions');
    Route::get('/api/districts/{division}', [LocationController::class, 'getDistricts'])->name('api.districts');
    Route::get('/api/schools/{district}', [LocationController::class, 'getSchools'])->name('api.schools');

    // CLMD Admin Routes (CLMD coordinator only)
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::post('users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
        Route::post('users/{user}/reactivate', [UserController::class, 'reactivate'])->name('users.reactivate');
        Route::resource('libraries', LibraryController::class);
        Route::get('/libraries/export/{format}', [LibraryController::class, 'export'])->name('libraries.export');
        Route::post('/libraries/{library}/questions', [LibraryController::class, 'addQuestions'])->name('libraries.questions.add');
        Route::get('/libraries/questions/{question}/edit', [LibraryController::class, 'editQuestion'])->name('libraries.questions.edit');
        Route::put('/libraries/questions/{question}', [LibraryController::class, 'updateQuestion'])->name('libraries.questions.update');
        Route::delete('/libraries/questions/{question}', [LibraryController::class, 'deleteQuestion'])->name('libraries.questions.destroy');
        Route::get('/libraries/{library}/manage', [LibraryController::class, 'manage'])->name('libraries.manage');
        Route::get('/libraries/{library}/questions', [LibraryController::class, 'questions'])->name('libraries.questions');
        
        // Activity Log Routes
        Route::get('/activity-logs', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/activity-logs/{activityLog}', [App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('activity-logs.show');
        Route::get('/activity-logs-export', [App\Http\Controllers\Admin\ActivityLogController::class, 'export'])->name('activity-logs.export');
        Route::get('/activity-logs-stats', [App\Http\Controllers\Admin\ActivityLogController::class, 'getStats'])->name('activity-logs.stats');
    });
});
