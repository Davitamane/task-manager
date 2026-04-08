<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'redirectRoot']);

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.submit');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::post('/locale', [LocaleController::class, 'switch'])->name('locale.switch');

    Route::get('/dashboard', [TaskController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [TaskController::class, 'store'])->name('tasks.store');
    Route::post('/dashboard/delete-old', [TaskController::class, 'deleteOld'])->name('tasks.delete-old');
    Route::get('/dashboard/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/dashboard/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/dashboard/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/dashboard/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::get('/create', [TaskController::class, 'create'])->name('tasks.create');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
