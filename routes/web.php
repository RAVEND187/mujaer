<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\CourseOfferingController;
use App\Http\Controllers\PdfMaterialController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // University Management Routes
    Route::resource('departments', DepartmentController::class);
    Route::resource('study_programs', StudyProgramController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('lecturers', LecturerController::class);
    Route::resource('course_offerings', CourseOfferingController::class);
    Route::resource('pdf_materials', PdfMaterialController::class);
});

require __DIR__.'/auth.php';
