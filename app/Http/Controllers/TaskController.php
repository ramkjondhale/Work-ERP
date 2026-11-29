<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $status = TaskStatus::tryFrom($request->integer('status'));

        $tasks = Task::query()
            ->with(['project:id,name', 'assignee:id,name'])
            ->ofStatus($status)
            ->when(
                $request->filled('project_id'),
                fn($query) => $query->where('project_id', $request->integer('project_id'))
            )
            ->when(
                $request->filled('search'),
                fn($query) => $query->where('title', 'like', '%' . $request->string('search') . '%')
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', [
            'tasks' => $tasks,
            'statuses' => TaskStatus::cases(),
            'projects' => Project::orderBy('name')->get(['id', 'name']),
            'selectedStatus' => $status,
        ]);
    }
}
