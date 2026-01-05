<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ExamController;
// Dentro do grupo de rotas com middleware auth
Route::get('/exams/neuro', function () {
    return Inertia::render('Exams/Neuro');
})->name('exams.neuro');

Route::post('/exams/neuro', [ExamController::class, 'storeNeuro'])->name('exams.store.neuro');
// Verifique se o ->name('exams.index') está presente ao final
Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Rota para processar o upload
    Route::post('/exams/upload', [ExamController::class, 'store'])->name('exams.store');
});
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});
