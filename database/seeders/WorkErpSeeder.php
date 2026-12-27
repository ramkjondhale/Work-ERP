<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WorkErpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cto = User::create([
            'name' => 'CTO',
            'email' => 'cto@workerp.test',
            'password' => Hash::make('password'),
            'role' => UserRole::CTO,
        ]);

        $hr = User::create([
            'name' => 'HR',
            'email' => 'hr@workerp.test',
            'password' => Hash::make('password'),
            'role' => UserRole::HR,
        ]);

        $manager = User::create([
            'name' => 'John Manager',
            'email' => 'manager@workerp.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Manager,
        ]);

        $tl = User::create([
            'name' => 'Team Leader',
            'email' => 'tl@workerp.test',
            'password' => Hash::make('password'),
            'role' => UserRole::TL,
            'manager_id' => $manager->id,
        ]);

        $developer = User::create([
            'name' => 'Developer',
            'email' => 'developer@workerp.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Developer,
            'manager_id' => $manager->id,
        ]);

        $project = Project::create([
            'name' => 'Work ERP',
            'description' => 'Internal ERP application.',
            'manager_id' => $manager->id,
            'status' => 1,
        ]);

        $project->developers()->attach($developer->id);

        Task::create([
            'project_id' => $project->id,
            'assigned_to' => $developer->id,
            'created_by' => $manager->id,
            'title' => 'Build Dashboard',
            'description' => 'Create the Work ERP dashboard.',
        ]);
    }
}
