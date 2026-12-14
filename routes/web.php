<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PreviewController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ui-test', function () {
    return redirect('preview/dashboard');
});

Route::prefix('preview')->name('preview.')->group(function () {
    Route::get('/dashboard', [PreviewController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [PreviewController::class, 'projects'])->name('projects');
    Route::get('/board', [PreviewController::class, 'board'])->name('board');
    Route::get('/approvals', [PreviewController::class, 'approvals'])->name('approvals');
});
