<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\ExamAttemptController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');
Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store'])->name('login.store');
Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

Route::get('/register/student', [RegistrationController::class, 'createStudent'])->name('register.student');
Route::post('/register/student', [RegistrationController::class, 'storeStudent'])->name('register.student.store');
Route::get('/register/faculty', [RegistrationController::class, 'createFaculty'])->name('register.faculty');
Route::post('/register/faculty', [RegistrationController::class, 'storeFaculty'])->name('register.faculty.store');

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function (): void {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/exams', [StudentController::class, 'exams'])->name('exams');
    Route::get('/exam/{exam}', [ExamAttemptController::class, 'show'])->name('exam.show');
    Route::post('/exam/{exam}/autosave', [ExamAttemptController::class, 'autosave'])->name('exam.autosave');
    Route::post('/exam/{exam}/submit', [ExamAttemptController::class, 'submit'])->name('exam.submit');
    Route::get('/results', [ResultController::class, 'studentResults'])->name('results');
});

Route::middleware(['auth', 'role:faculty'])->prefix('faculty')->name('faculty.')->group(function (): void {
    Route::get('/dashboard', [FacultyController::class, 'dashboard'])->name('dashboard');
    Route::get('/exams/create', [FacultyController::class, 'createExam'])->name('exams.create');
    Route::post('/exams', [FacultyController::class, 'storeExam'])->name('exams.store');
    Route::get('/exams/upload', [FacultyController::class, 'uploadQuestionsForm'])->name('exams.upload');
    Route::post('/exams/upload', [FacultyController::class, 'uploadQuestions'])->name('exams.upload.store');
    Route::get('/attempts', [FacultyController::class, 'attempts'])->name('attempts');
    Route::get('/results/manage', [ResultController::class, 'facultyManage'])->name('results.manage');
    Route::post('/results/{exam}/publish', [ResultController::class, 'publish'])->name('results.publish');
    Route::post('/results/{exam}/unpublish', [ResultController::class, 'unpublish'])->name('results.unpublish');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
    Route::get('/monitor/exams', [AdminController::class, 'monitorExams'])->name('monitor.exams');
});
