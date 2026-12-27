<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Project;
use App\Enums\TaskStatus;
use App\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'assigned_to' => User::factory(),
            'created_by' => User::factory(),
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'status' => TaskStatus::Open,
            'approval_status' => ApprovalStatus::NotSubmitted,
            'due_date' => fake()->date(),
        ];
    }
}
