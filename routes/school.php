<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\School\DashboardController;
use App\Http\Controllers\School\ProfileController;
use App\Http\Controllers\School\StudentController;
use App\Http\Controllers\School\TeacherController;
use App\Http\Controllers\School\CourseController;

Route::middleware(['auth', 'school'])->prefix('school')->name('school.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});