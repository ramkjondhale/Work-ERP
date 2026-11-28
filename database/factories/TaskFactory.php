<?php

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\User;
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
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => TaskStatus::ToDo,
            'priority' => fake()->randomElement(TaskPriority::cases()),
            'created_by' => User::factory()->manager(),
            'assigned_to' => null,
            'due_date' => fake()->dateTimeBetween('now', '+2 months'),
        ];
    }
}
