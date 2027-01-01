<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicResumeController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

// Public marketing & template gallery
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/templates', [HomeController::class, 'templates'])->name('templates.index');

// Quick start (works for both guests & authenticated users)
Route::get('/start', [ResumeController::class, 'quickStart'])->name('resumes.quick-start');

// Public shareable CV
Route::get('/cv/{slug}', [PublicResumeController::class, 'show'])->name('public.resume.show');
Route::get('/cv/{slug}/pdf', [PublicResumeController::class, 'pdf'])->name('public.resume.pdf');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Resume Builder & Operations (owner-authorized via User or Guest Token)
Route::post('/resumes', [ResumeController::class, 'store'])->name('resumes.store');
Route::get('/editor/{resume}', [ResumeController::class, 'edit'])->name('resumes.edit');
Route::put('/editor/{resume}', [ResumeController::class, 'update'])->name('resumes.update');
Route::post('/editor/{resume}/photo', [ResumeController::class, 'uploadPhoto'])->name('resumes.photo');
Route::post('/editor/{resume}/duplicate', [ResumeController::class, 'duplicate'])->name('resumes.duplicate');
Route::delete('/editor/{resume}', [ResumeController::class, 'destroy'])->name('resumes.destroy');
Route::get('/editor/{resume}/export/json', [ResumeController::class, 'exportJson'])->name('resumes.export.json');
Route::get('/editor/{resume}/export/pdf', [ResumeController::class, 'exportPdf'])->name('resumes.export.pdf');
