<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'hr'])) {
        abort(400);
    }

    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

Route::middleware(['locale'])->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/role', [UserRoleController::class, 'update'])->name('users.updateRole');
    });

    Route::middleware(['auth', 'teacher'])->group(function () {
        Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    });

    Route::middleware(['auth', 'student'])->group(function () {
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::post('/applications/{task}', [ApplicationController::class, 'store'])
            ->name('applications.store');
    });

    Route::middleware(['auth', 'teacher'])->group(function () {

        Route::get('/applications', [ApplicationController::class, 'teacherView'])
            ->name('applications.teacher');

        Route::post('/applications/accept/{id}', [ApplicationController::class, 'accept'])
            ->name('applications.accept');
    });
});

require __DIR__.'/auth.php';
