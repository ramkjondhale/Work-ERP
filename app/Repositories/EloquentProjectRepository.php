<?php

namespace App\Repositories;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentProjectRepository implements ProjectRepositoryInterface
{
    public function paginate(?ProjectStatus $status, int $perPage = 10): LengthAwarePaginator
    {
        return Project::query()
            ->with('manager:id,name')
            ->withCount(['tasks', 'developers'])
            ->when($status, fn($query) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): Project
    {
        return Project::create($attributes);
    }

    public function syncDevelopers(Project $project, array $developerIds): void
    {
        $project->developers()->sync($developerIds);
    }
}
