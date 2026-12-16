<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkERPController;

Route::get('/dashboard', [WorkERPController::class, 'dashboard'])->name('dashboard');
Route::get('/projects', [WorkERPController::class, 'projects'])->name('projects.index');
Route::get('/tasks', [WorkERPController::class, 'tasks'])->name('tasks.index');
Route::get('/kanban', [WorkERPController::class, 'kanban'])->name('kanban.index');
Route::get('/users', [WorkERPController::class, 'users'])->name('users.index');
Route::get('/login', [WorkERPController::class, 'login'])->name('login');
