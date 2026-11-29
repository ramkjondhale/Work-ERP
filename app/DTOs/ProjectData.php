<?php

namespace App\DTOs;

use App\Http\Requests\StoreProjectRequest;

final readonly class ProjectData
{
    /**
     * @param  array<int, int>  $developerIds
     */
    public function __construct(
        public string $name,
        public ?string $description,
        public int $managerId,
        public ?string $deadline,
        public array $developerIds = [],
    ) {}

    public static function fromRequest(StoreProjectRequest $request): self
    {
        $data = $request->validated();

        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            managerId: (int) $data['manager_id'],
            deadline: $data['deadline'] ?? null,
            developerIds: array_map('intval', $data['developer_ids'] ?? []),
        );
    }
}
