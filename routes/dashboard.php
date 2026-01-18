<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\ExperienceController;
use App\Http\Controllers\Dashboard\LanguageController;
use App\Http\Controllers\Dashboard\MessageController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\SkillController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->middleware(['auth', 'verified'])->group(function () {
    Route::get(
        '/',
        [DashboardController::class, 'index']
    )->name('dashboard');
    Route::get(
        '/messages',
        [DashboardController::class, 'messages']
    )->name('messages');

    Route::get(
        '/messages/{message}',
        [DashboardController::class, 'show_messages']
    )->name('messages.show');
    Route::get(
        '/settings',
        [DashboardController::class, 'settings']
    )->name('settings');
    Route::put(
        '/settings',
        [DashboardController::class, 'save_settings']
    );
    Route::resources([
        'experiences' => ExperienceController::class,
        'educations' => EducationController::class,
        'projects' => ProjectController::class,
        'skills' => SkillController::class,
        'languages' => LanguageController::class,
        // 'messages' => MessageController::class
    ]);
});
