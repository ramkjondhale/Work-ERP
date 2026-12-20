<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkERPController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\LoginController;

// Route::get('/projects', [WorkERPController::class, 'projects'])->name('projects.index');
Route::get('/tasks', [WorkERPController::class, 'tasks'])->name('tasks.index');
Route::get('/kanban', [WorkERPController::class, 'kanban'])->name('kanban.index');
Route::get('/users', [WorkERPController::class, 'users'])->name('users.index');
Route::get('/login', [WorkERPController::class, 'login'])->name('login');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/project/create', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [WorkERPController::class, 'dashboard'])->name('dashboard');
});
