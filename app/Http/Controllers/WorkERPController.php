<?php

namespace App\Http\Controllers;

class WorkERPController extends Controller
{
    public function dashboard()
    {
        return view('dashboard.index', [
            'totalProjects' => 12,
            'tasksInProgress' => 25,
            'pendingApprovals' => 8,
            'rejectedTasks' => 3,
        ]);
    }

    public function projects()
    {
        $projects = [
            [
                'name' => 'ERP Development',
                'manager' => 'John',
                'status' => 'In Progress',
            ],
            [
                'name' => 'CRM Development',
                'manager' => 'David',
                'status' => 'Completed',
            ],
            [
                'name' => 'HR Management',
                'manager' => 'Robert',
                'status' => 'Pending',
            ],
        ];

        return view('projects.index', compact('projects'));
    }

    public function tasks()
    {
        return view('tasks.index');
    }

    public function kanban()
    {
        return view('kanban.index');
    }

    public function users()
    {
        return view('users.index');
    }

    public function login()
    {
        return view('auth.login');
    }
}
