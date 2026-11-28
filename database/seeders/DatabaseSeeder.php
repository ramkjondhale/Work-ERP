<?php

namespace Database\Seeders;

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
        User::factory()->cto()->create([
            'name' => 'Rohan Kapoor',
            'email' => 'cto@example.com',
        ]);

        User::factory()->hr()->create([
            'name' => 'Anita Rao',
            'email' => 'hr@example.com',
        ]);

        $managers = collect([
            ['name' => 'Priya Sharma', 'email' => 'priya@example.com'],
            ['name' => 'Karan Mehta', 'email' => 'karan@example.com'],
        ])->map(fn(array $data) => User::factory()->manager()->create($data));

        foreach ($managers as $manager) {
            User::factory()->tl()->create(['manager_id' => $manager->id]);

            $developers = User::factory()
                ->count(3)
                ->developer()
                ->create(['manager_id' => $manager->id]);

            $projects = Project::factory()
                ->count(2)
                ->create(['manager_id' => $manager->id]);

            foreach ($projects as $project) {
                $project->developers()->attach($developers->pluck('id'));

                Task::factory()->count(4)->create([
                    'project_id' => $project->id,
                    'created_by' => $manager->id,
                    'assigned_to' => $developers->random()->id,
                ]);
            }
        }
    }
}
