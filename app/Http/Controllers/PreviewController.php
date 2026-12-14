<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PreviewController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            ['label' => 'Total Projects', 'value' => 12, 'icon' => 'fa-folder-open', 'color' => 'info'],
            ['label' => 'Open Tasks', 'value' => 48, 'icon' => 'fa-list-check', 'color' => 'warning'],
            ['label' => 'Waiting for Approval', 'value' => 7, 'icon' => 'fa-hourglass-half', 'color' => 'danger'],
            ['label' => 'Completed This Month', 'value' => 21, 'icon' => 'fa-circle-check', 'color' => 'success'],
        ];

        return view('preview.dashboard', compact('stats'));
    }

    public function projects(): View
    {
        $projects = [
            ['name' => 'Inventory Portal', 'manager' => 'Amit Shah', 'status' => 'In Progress', 'tasks' => 14],
            ['name' => 'Leave Management', 'manager' => 'Neha Rao', 'status' => 'Created', 'tasks' => 3],
            ['name' => 'Document Vault', 'manager' => 'Amit Shah', 'status' => 'Completed', 'tasks' => 22],
            ['name' => 'Legacy Migration', 'manager' => 'Neha Rao', 'status' => 'Failed', 'tasks' => 9],
        ];

        return view('preview.projects', compact('projects'));
    }

    public function board(): View
    {
        $columns = [
            'To Do' => [
                ['title' => 'Design login page', 'assignee' => 'Ravi'],
                ['title' => 'Create user seeder', 'assignee' => 'Sneha'],
            ],
            'In Progress' => [
                ['title' => 'Build project list API', 'assignee' => 'Ravi'],
            ],
            'Waiting for Approval' => [
                ['title' => 'Task filter feature', 'assignee' => 'Sneha'],
            ],
            'Done' => [],
        ];

        return view('preview.board', compact('columns'));
    }

    public function approvals(): View
    {
        $approvals = [
            ['task' => 'Task filter feature', 'level' => 'Team Lead', 'by' => 'Karan', 'result' => 'Approved', 'comment' => 'Looks good.'],
            ['task' => 'Task filter feature', 'level' => 'Manager', 'by' => 'Amit Shah', 'result' => 'Rejected', 'comment' => 'Add validation first.'],
        ];

        return view('preview.approvals', compact('approvals'));
    }
}
