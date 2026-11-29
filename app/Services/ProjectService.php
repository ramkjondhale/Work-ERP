<?php

namespace App\Services;

use App\DTOs\ProjectData;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function __construct(private ProjectRepositoryInterface $projects) {}

    public function list(?ProjectStatus $status): LengthAwarePaginator
    {
        return $this->projects->paginate($status);
    }

    public function create(ProjectData $data): Project
    {
        return DB::transaction(function () use ($data) {
            $project = $this->projects->create([
                'name' => $data->name,
                'description' => $data->description,
                'manager_id' => $data->managerId,
                'status' => ProjectStatus::Created,
                'deadline' => $data->deadline,
            ]);

            $this->projects->syncDevelopers($project, $data->developerIds);

            return $project;
        });
    }
}
