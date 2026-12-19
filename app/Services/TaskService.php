<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private TagRepositoryInterface $tagRepository,
        private UserRepositoryInterface $userRepository
    ) {}


    /**
     * Count the total number of tasks assigned to a specific user.
     *
     * @param User $user The authenticated user.
     * @return int The total number of tasks assigned to the user.
     */
    public function countAssignedTasks(User $user): int
    {
        return $this->taskRepository->countAssignedTasks($user);
    }
     /**
     * Count the number of open tasks assigned to a specific user.
     *     * @param User $user The authenticated user.
     * @return int The number of open tasks assigned to the user.
     */
    public function countOpenAssignedTasks(User $user): int
    {
        return $this->taskRepository->countOpenAssignedTasks($user);
    }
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
   public function getTaskDetails(Project $project, Task $task): Task
  {

       // Ensure that only authorized users can view the task.
      if (!auth()->user()->can('view', $task)) {
           abort(403 , 'You are not authorized to view this task');
       }
     // Delegate task retrieval to the repository.
    return $this->taskRepository->getTaskDetails($task);
  }

     public function getTaskDetailsForEdit(Project $project, Task $task): Task
  {

       // Ensure that only authorized users can update the task.
      if (!auth()->user()->can('update', $task)) {
           abort(403,'You are not authorized to update this task' );
       }
     // Delegate task retrieval to the repository.
    return $this->taskRepository->getTaskDetails($task);
  }

  /**
  * Delete an existing task.
  */
   public function deleteTask(Project $project, Task $task): bool
   {
    // Ensure that only the project owner can delete the task.
    if (!auth()->user()->can('delete', $task)) {
        abort(403,'You are not authorized to delete this task');
    }
    // Delegate task deletion to the repository.
    return $this->taskRepository->delete($task);
   }


  /**
 * Retrieve tasks assigned to a user with optional filters and pagination.
 *
 * @param int $userId The ID of the authenticated user.
 * @param string|null $status Optional task status filter.
 * @param string|null $priority Optional task priority filter.
 * @param string|null $search Optional task title search.
 * @param int $perPage Number of tasks per page.
 * @return LengthAwarePaginator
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

    // Delegate task retrieval and filtering to the repository.
    return $this->taskRepository->getAssignedTasks(
        $userId,
        $projectId,
        $status,
        $priority,
        $search,
        $perPage,
        $pageName
    );
}

/**
 * Retrieve the IDs of projects containing tasks assigned to a user.
 *
 * @param int $userId The ID of the authenticated user.
 * @return Collection
 */
public function getAssignedProjectIds(int $userId): Collection
{
    // Delegate project ID retrieval to the repository.
    return $this->taskRepository->getAssignedProjectIds($userId);
}

  /**
 * Update the status of an assigned task.
 */
    public function updateTaskStatus(Task $task, string $status): bool
    {
       // Delegate the status update to the repository.
       return $this->taskRepository->updateStatus($task, $status);
    }
     // orchestration of the retrievment of the user assigned task per Projet

    public function myTasks(array $filters):collection {

    // Retrieve all project IDs containing tasks assigned to the user.
    $projectIds = $this->getAssignedProjectIds(auth()->id());

    // Initialize the collection of grouped tasks.
    $groupedTasks = collect();
     // Retrieve filtered and paginated tasks for each project.
    foreach ($projectIds as $projectId) {

        // Apply the same global filters to tasks in each project.
        $tasks = $this->getAssignedTasks(
            auth()->id(),
            (int) $projectId,
            $filters['status'] ?? null,
            $filters['priority'] ?? null,
            $filters['search'] ?? null,
            10,
            'page_' . $projectId
        );

        // Store the paginated tasks under their project ID.
         $groupedTasks->put($projectId, $tasks);
    }
       return $groupedTasks;

    }


    }

