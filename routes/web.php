<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HelpRequestController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\MentorProfileController;
use App\Http\Controllers\MentorRequestController;
use App\Http\Controllers\MentoringSessionController;

Route::get('/', function () {
    return redirect()->route('mentors.index');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('auth.logout');

Route::get('/mentors', [MentorController::class, 'index'])->name('mentors.index');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/mentor/become', [MentorProfileController::class, 'create'])->name('mentor.become');
    Route::post('/mentor/become', [MentorProfileController::class, 'store'])->name('mentor.become.store');

    Route::get('/mentors/{mentor}/request', [HelpRequestController::class, 'create'])->name('help_requests.create');
    Route::post('/mentors/{mentor}/request', [HelpRequestController::class, 'store'])->name('help_requests.store');

    Route::get('/mentor/requests', [MentorRequestController::class, 'index'])->name('mentor.requests');
    Route::post('/mentor/requests/{helpRequest}/accept', [MentorRequestController::class, 'accept'])->name('mentor.requests.accept');
    Route::post('/mentor/requests/{helpRequest}/refuse', [MentorRequestController::class, 'refuse'])->name('mentor.requests.refuse');

    Route::get('/sessions', [MentoringSessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/{mentoringSession}', [MentoringSessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{mentoringSession}/complete', [MentoringSessionController::class, 'complete'])->name('sessions.complete');

    Route::get('/sessions/{mentoringSession}/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/sessions/{mentoringSession}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});
