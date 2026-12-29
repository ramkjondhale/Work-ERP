<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard.index', ['totalProjects' => 12, 'tasksInProgress' => 25, 'pendingApprovals' => 8, 'rejectedTasks' => 3]);
})->name('dashboard');

Route::get('/projects', function () {
    $projects = [
        ['id' => 1, 'name' => 'Work ERP', 'manager' => 'John Smith', 'status' => 'In Progress', 'progress' => 65],
        ['id' => 2, 'name' => 'CRM System', 'manager' => 'David Miller', 'status' => 'Completed', 'progress' => 100],
        ['id' => 3, 'name' => 'HR Management', 'manager' => 'Robert Wilson', 'status' => 'Created', 'progress' => 0],
    ];
    return view('projects.index', compact('projects'));
})->name('projects.index');

Route::get('/kanban', function () {
    $tasks = collect([
        ['title' => 'Create login page', 'status' => 'Pending', 'developer' => 'Alex'],
        ['title' => 'Build dashboard', 'status' => 'In Progress', 'developer' => 'John'],
        ['title' => 'Create project module', 'status' => 'Completed', 'developer' => 'David'],
    ]);
    return view('kanban.index', compact('tasks'));
})->name('kanban.index');

Route::get('/tasks', function () {
    $tasks = [
        ['id' => 1, 'title' => 'Create login page', 'project' => 'Work ERP', 'developer' => 'Alex', 'status' => 'In Progress'],
        ['id' => 2, 'title' => 'Create project module', 'project' => 'Work ERP', 'developer' => 'John', 'status' => 'Pending'],
        ['id' => 3, 'title' => 'Create HR module', 'project' => 'HR Management', 'developer' => 'David', 'status' => 'Completed'],
    ];
    return view('tasks.index', compact('tasks'));
})->name('tasks.index');

Route::get('/users', function () {
    $users = [
        ['name' => 'John Smith', 'email' => 'john@example.com', 'role' => 'Manager'],
        ['name' => 'Alex Brown', 'email' => 'alex@example.com', 'role' => 'Developer'],
        ['name' => 'David Miller', 'email' => 'david@example.com', 'role' => 'TL'],
        ['name' => 'Robert Wilson', 'email' => 'robert@example.com', 'role' => 'CTO'],
    ];
    return view('users.index', compact('users'));
})->name('users.index');

Route::view('/login', 'auth.login')->name('login');

Route::post('/demo-submit', function () {
    return back()->with('success', 'Form submitted successfully.');
})->name('demo.submit');

Route::resource('tasks', TaskController::class);
