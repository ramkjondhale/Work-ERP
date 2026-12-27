<?php

namespace Database\Factories;

use App\Models\User;
use App\Enums\ProjectStatus;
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
            'name' => fake()->company() . ' ERP',
            'description' => fake()->paragraph(),
            'manager_id' => User::factory(),
            'status' => ProjectStatus::Created,
            'start_date' => fake()->date(),
            'end_date' => fake()->date(),
        ];
    }
}
