<?php

namespace App\Repositories\Contracts;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProjectRepositoryInterface
{
    public function paginate(?ProjectStatus $status, int $perPage = 10): LengthAwarePaginator;

    public function create(array $attributes): Project;

    /**
     * @param  array<int, int>  $developerIds
     */
    public function syncDevelopers(Project $project, array $developerIds): void;
}
