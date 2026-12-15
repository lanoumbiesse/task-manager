<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create 3 random users.
        $users = User::factory(3)->create();

        // 2. Create a dedicated demo account.
        // Reuse it if it already exists to avoid duplicate demo accounts.
        $demoUser = User::where('email', 'demo@taskmanager.com')->first();

        if (!$demoUser) {
            $demoUser = User::factory()->create([
                'name' => 'Demo User',
                'email' => 'demo@taskmanager.com',
                'password' => Hash::make('Demo@123456'),
            ]);
        }

        // Include the demo user among the available project owners and assignees.
        $users->push($demoUser);

        // 3. Create 5 projects.
        $projects = collect();

        foreach (range(1, 5) as $index) {

            // Ensure the demo user owns at least one project.
            $owner = $index === 1
                ? $demoUser
                : $users->random();

            $projects->push(
                Project::factory()->create([
                    'user_id' => $owner->id,
                ])
            );
        }

        // 4. Create 6 shared tags.
        $tags = collect([
            'Bug',
            'Urgent',
            'Design',
            'Feature',
            'Backend',
            'Frontend',
        ])->map(fn ($name) => Tag::create([
            'name' => $name,
        ]));

        // 5. Create 30 tasks.
        foreach (range(1, 30) as $index) {

            $project = $projects->random();

            $task = Task::factory()->create([
                'project_id' => $project->id,

                // Ensure the demo user has at least one assigned task.
                'assigned_to' => $index === 1
                    ? $demoUser->id
                    : $users->random()->id,
            ]);

            // Attach between 1 and 3 random tags to each task.
            $task->tags()->sync(
                $tags->random(rand(1, 3))->pluck('id')->all()
            );
        }
    }
}
