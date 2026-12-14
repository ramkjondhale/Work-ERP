<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'manager_id' => User::factory()->role(UserRole::Manager),
            'status' => ProjectStatus::InProgress,
            'start_date' => now()->subDays(10),
            'due_date' => now()->addDays(30),
        ];
    }
}
