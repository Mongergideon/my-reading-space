<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureUserCookie;

// ── Set user cookie if not present ───────────────────────────────────────────
Route::middleware([EnsureUserCookie::class])->group(function () {

    // Home – course selector
    Route::get('/', [TestController::class, 'index'])->name('test.index');

    // Section selector for a course
    Route::get('/course/{categoryId}/sections', [TestController::class, 'sections'])->name('test.sections');

    // Start a test
    Route::post('/test/start', [TestController::class, 'start'])->name('test.start');

    // Take a test
    Route::get('/test/{sessionId}/take', [TestController::class, 'take'])->name('test.take');

    // Auto-save (AJAX)
    Route::post('/test/{sessionId}/autosave', [TestController::class, 'autosave'])->name('test.autosave');

    // Submit
    Route::post('/test/{sessionId}/submit', [TestController::class, 'submit'])->name('test.submit');

    // Results
    Route::get('/test/{resultId}/results', [TestController::class, 'results'])->name('test.results');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/name', [DashboardController::class, 'setName'])->name('dashboard.name');
});
