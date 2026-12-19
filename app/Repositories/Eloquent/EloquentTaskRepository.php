<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Models\User;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


class EloquentTaskRepository implements TaskRepositoryInterface
{
    /**
     * Count the total number of tasks assigned to a specific user.
     */
    public function countAssignedTasks(User $user): int
    {
        return $user->assignedTasks()->count();
    }

    /**
     * Count the number of open tasks assigned to a specific user.
     */
     public function countOpenAssignedTasks(User $user): int
    {
        return $user->assignedTasks()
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
 * Retrieve tasks assigned to a user with optional filters and pagination.
 */
public function getAssignedTasks(
    int $userId,
    ?int $projectId = null,
    ?string $status = null,
    ?string $priority = null,
    ?string $search = null,
    int $perPage = 10,
    string $pageName = 'page'
): LengthAwarePaginator {

    // Start the query with the required relationships.
    $query = Task::with(['project', 'tags'])
        ->where('assigned_to', $userId);
     // Filter tasks by projectid when projectid is provided.
    if ($projectId !== null) {
        $query->where('project_id', $projectId );
    }
    // Filter tasks by status when a status is provided.
    if ($status !== null) {
        $query->where('status', $status);
    }

    // Filter tasks by priority when a priority is provided.
    if ($priority !== null) {
        $query->where('priority', $priority);
    }

    // Search tasks by title when a search term is provided.
    if ($search !== null) {
        $query->where('title', 'LIKE', '%' . $search . '%');
    }

    // Retrieve paginated tasks using a project-specific page parameter.
       return $query->latest()->paginate(
       $perPage,
       ['*'],
       $pageName
     )->withQueryString();
  }

/**
 * Retrieve the IDs of projects containing tasks assigned to a user.
 *
 * @param int $userId The ID of the authenticated user.
 * @return Collection
 */
public function getAssignedProjectIds(int $userId): Collection
{
    // Retrieve distinct project IDs for tasks assigned to the user.
    return Task::where('assigned_to', $userId)
        ->distinct()
        ->pluck('project_id');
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
