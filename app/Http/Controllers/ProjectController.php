<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['tasks', 'manager'])->latest()->paginate(10);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        DB::transaction(function () use ($request) {
            Project::create([
                'name' => $request->name,
                'description' => $request->description,
                'manager_id' => auth()->id(),
            ]);
        });

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }
}
