<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentTaskRepository implements TaskRepositoryInterface
{
    /**
     * Count the total number of tasks assigned to a specific user.
     */
    public function countAssignedTasks(int $userId): int
    {
        return Task::where('assigned_to', $userId)->count();
    }

    /**
     * Count the number of open tasks assigned to a specific user.
     */
    public function countOpenAssignedTasks(int $userId): int
    {
        return Task::where('assigned_to', $userId)
            ->where('status', '!=', 'done')
            ->count();
    }

    /**
    * Create a task and associate its tags.
    */
    public function create(array $data, array $tagIds = []): Task
    {
       // Create the task.
        $task = Task::create($data);

       // Associate the selected tags with the task.
       $task->tags()->sync($tagIds);

       return $task;
    }

    /**
   * Retrieve a task with its related data.
   */
    public function getTaskDetails(Task $task): Task
   {
    // Load the project, assigned user, and tags to avoid N+1 queries.
    return $task->load([
        'project',
        'assignee',
        'tags',
    ]);
   }

   /**
   * Update a task and synchronize its tags.
   */
   public function update(Task $task, array $data, array $tagIds = []): bool
  {
       // Update the task attributes.
       $updated = $task->update($data);

      // Synchronize the selected tags with the task.
      $task->tags()->sync($tagIds);

      return $updated;
  }

    /**
    * Delete a task.
    */
    public function delete(Task $task): bool
    {
      // Delete the task from the database.
      return $task->delete();
    }

    /**
    * Retrieve all tasks assigned to a specific user.
   */
    public function getAssignedTasks(int $userId): Collection
    {
       // Retrieve all assigned tasks with their related project and tags.
    return Task::with(['project', 'tags'])
        ->where('assigned_to', $userId)
        ->latest()
        ->get();
    }

    /**
    * Update only the status of a task.
    */
    public function updateStatus(Task $task, string $status): bool
    {
       // Update only the status column.
       return $task->update([
        'status' => $status,
      ]);
     }

}
