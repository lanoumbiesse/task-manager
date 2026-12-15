<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private TagRepositoryInterface $tagRepository,
        private UserRepositoryInterface $userRepository
    ) {}


    /**
     * Create a new task for a project.
     */


    public function createTask(Project $project, array $data): Task
    {
       // Extract tag IDs before creating the task.
       $tagIds = $data['tags'] ?? [];

        // Remove tags from the task attributes.
        unset($data['tags']);

        // Associate the task with its parent project.
        $data['project_id'] = $project->id;

        // Delegate task creation and tag association to the repository.
        return $this->taskRepository->create($data, $tagIds);
    }
    /**
    * Update an existing task.
    */
    public function updateTask(Task $task, array $data): bool
    {
        // Extract tag IDs before updating the task.
        $tagIds = $data['tags'] ?? [];

       // Remove tags from the task attributes.
       unset($data['tags']);

       // Delegate the update and tag synchronization to the repository.
       return $this->taskRepository->update($task, $data, $tagIds);
    }
    /**
    * Retrieve all available tags.
    */
    public function getAllTags(): Collection
    {
       // Delegate tag retrieval to the tag repository.
       return $this->tagRepository->getAll();
    }

    /**
    * Retrieve all users available for task assignment.
    */
    public function getAllUsers(): Collection
   {
       // Delegate user retrieval to the user repository.
      return $this->userRepository->getAll();
   }

   /**
   * Retrieve a task with its related data.
   */
   public function getTaskDetails(Task $task): Task
  {
    // Delegate task retrieval to the repository.
    return $this->taskRepository->getTaskDetails($task);
  }

  /**
  * Delete an existing task.
  */
   public function deleteTask(Task $task): bool
   {
    // Delegate task deletion to the repository.
    return $this->taskRepository->delete($task);
   }

   /**
   * Retrieve all tasks assigned to a specific user.
   */
   public function getAssignedTasks(int $userId): Collection
  {
    // Delegate task retrieval to the repository.
    return $this->taskRepository->getAssignedTasks($userId);
  }

  /**
 * Update the status of an assigned task.
 */
    public function updateTaskStatus(Task $task, string $status): bool
    {
       // Delegate the status update to the repository.
       return $this->taskRepository->updateStatus($task, $status);
    }
}
