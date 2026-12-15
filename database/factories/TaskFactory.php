<?php
namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),

            'assigned_to' => fake()->optional()->randomElement(
                User::query()->pluck('id')->all()
            ),

            'title' => fake()->sentence(5),

            'description' => fake()->optional()->paragraph(),

            'status' => fake()->randomElement([
                'todo',
                'in_progress',
                'done',
            ]),

            'priority' => fake()->randomElement([
                'low',
                'medium',
                'high',
            ]),

            'due_date' => fake()->optional()->dateTimeBetween('now', '+3 months'),
        ];
    }
}
