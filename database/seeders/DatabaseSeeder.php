<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@example.com'], ['name' => 'Demo Admin', 'password' => 'Admin123!', 'role' => 'admin']);
        $user = User::updateOrCreate(['email' => 'user@example.com'], ['name' => 'Demo User', 'password' => 'User123!', 'role' => 'user']);
        $project = \App\Models\Project::firstOrCreate(['name' => 'Website refresh'], ['description' => 'A sample project for evaluating the task manager.', 'created_by' => $admin->id]);
        $project->members()->syncWithoutDetaching([$user->id]);
        \App\Models\Task::firstOrCreate(['title' => 'Review landing page'], [
            'project_id' => $project->id, 'description' => 'Review the new landing page and share feedback.',
            'status' => 'IN_PROGRESS', 'priority' => 'HIGH', 'due_date' => now()->addDays(3)->toDateString(), 'assigned_user_id' => $user->id,
        ]);
    }
}
