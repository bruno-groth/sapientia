<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ConceptController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\LearningPathController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\StudyController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\SubdomainController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion'     => PHP_VERSION,
    ]);
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Users (tenant-scoped)
    Route::resource('users', UserController::class)->except(['show']);

    // ─── Knowledge Hierarchy ───────────────────────────────────────────────
    Route::resource('domains', DomainController::class);
    Route::resource('subdomains', SubdomainController::class)->only(['store', 'update', 'destroy']);
    Route::resource('topics', TopicController::class)->only(['store', 'update', 'destroy']);
    Route::resource('concepts', ConceptController::class)->only(['store', 'update', 'destroy']);

    // ─── Study Mode ───────────────────────────────────────────────────────
    Route::get('concepts/{concept}/study', [StudyController::class, 'show'])->name('concepts.study');
    Route::post('concepts/{concept}/study-session', [StudyController::class, 'storeSession'])->name('concepts.store-session');

    // ─── Books ────────────────────────────────────────────────────────────
    Route::resource('books', BookController::class);

    // ─── Notes ────────────────────────────────────────────────────────────
    Route::resource('notes', NoteController::class);

    // ─── Learning Paths ───────────────────────────────────────────────────────
    Route::resource('learning-paths', LearningPathController::class)->except(['create', 'edit']);
    Route::post('learning-paths/{learningPath}/activate', [LearningPathController::class, 'activate'])->name('learning-paths.activate');
    Route::post('learning-paths/{learningPath}/deactivate', [LearningPathController::class, 'deactivate'])->name('learning-paths.deactivate');
    Route::post('learning-paths/{learningPath}/concepts', [LearningPathController::class, 'addConcept'])->name('learning-paths.concepts.add');
    Route::delete('learning-paths/{learningPath}/concepts/{item}', [LearningPathController::class, 'removeConcept'])->name('learning-paths.concepts.remove');
    Route::put('learning-paths/{learningPath}/reorder', [LearningPathController::class, 'reorder'])->name('learning-paths.reorder');

    // ─── Study Sessions (Calendar) ────────────────────────────────────────
    Route::resource('study-sessions', StudySessionController::class)->except(['show']);

    // ─── Progress ─────────────────────────────────────────────────────────
    Route::get('/progress', ProgressController::class)->name('progress.index');

    // ─── Module-gated routes ───────────────────────────────────────────────
    // Route::middleware('module:analytics')->group(function () {
    //     Route::get('analytics', AnalyticsController::class)->name('analytics.index');
    // });

    // ─── Admin routes (SaaS owner only — super-admin) ─────────────────────
    Route::prefix('admin')->name('admin.')->middleware('permission:manage-tenants')->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\AdminDashboardController::class, '__invoke'])->name('dashboard');
        Route::resource('tenants', TenantController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
