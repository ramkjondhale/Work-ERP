<?php

namespace App\Http\Controllers;

use App\DTOs\ProjectData;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Http\Requests\StoreProjectRequest;
use App\Models\User;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $service) {}

    public function index(Request $request): View
    {
        $status = ProjectStatus::tryFrom($request->integer('status'));

        return view('projects.index', [
            'projects' => $this->service->list($status),
            'statuses' => ProjectStatus::cases(),
            'selected' => $status,
        ]);
    }

    public function create(): View
    {
        return view('projects.create', [
            'managers' => User::where('role', UserRole::Manager)->orderBy('name')->get(['id', 'name']),
            'developers' => User::where('role', UserRole::Developer)->with('manager:id,name')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->service->create(ProjectData::fromRequest($request));

        return redirect()->route('projects.index')->with('success', 'Project created.');
    }
}
