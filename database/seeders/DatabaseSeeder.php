<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->role(UserRole::CTO)->create([
            'name' => 'Chris CTO',
            'email' => 'cto@workerp.test',
        ]);
        User::factory()->role(UserRole::HR)->create([
            'name' => 'Hannah HR',
            'email' => 'hr@workerp.test',
        ]);

        foreach ([1, 2] as $i) {
            $manager = User::factory()->role(UserRole::Manager)->create([
                'name' => "Manager $i",
                'email' => "manager{$i}@workerp.test",
            ]);

            $teamLead = User::factory()->role(UserRole::TeamLead)->create([
                'name' => "Team Lead $i",
                'email' => "tl{$i}@workerp.test",
                'manager_id' => $manager->id,
            ]);

            $developers = User::factory(3)->role(UserRole::Developer)->create([
                'manager_id' => $manager->id,
            ]);

            $projects = Project::factory(2)->create(['manager_id' => $manager->id]);

            foreach ($projects as $project) {
                $project->members()->attach(
                    $developers->pluck('id')->push($teamLead->id)->all()
                );

                Task::factory(4)->create([
                    'project_id' => $project->id,
                    'created_by' => $manager->id,
                    'assigned_to' => $developers->random()->id,
                ]);
            }
        }
    }
}
