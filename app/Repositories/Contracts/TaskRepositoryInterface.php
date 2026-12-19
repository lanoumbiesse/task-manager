<?php

namespace App\Repositories\Contracts;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


interface TaskRepositoryInterface
{   // Count the total number of tasks assigned to a specific user.
    public function countAssignedTasks(User $user): int;

    // Count the number of open tasks assigned to a specific user.
    public function countOpenAssignedTasks(User $user): int;


     /**
     * Create a task and associate its tags.
     */
    public function create(array $data, array $tagIds = []): Task;
    public function getTaskDetails(Task $task): Task;
    /**
    * Update a task and synchronize its tags.
    */
    public function update(Task $task, array $data, array $tagIds = []): bool;
    /**
    * Delete a task.
   */
    public function delete(Task $task): bool;

  /**
  * Retrieve tasks assigned to a user with optional filters and pagination.
  *
  * @param int $userId The ID of the authenticated user.
  * @param string|null $status Optional task status filter.
  * @param string|null $priority Optional task priority filter.
  * @param string|null $search Optional task title search.
  * @param int $perPage Number of tasks per page.
  * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
  */
 public function getAssignedTasks(
    int $userId,
    ?int $projectId = null,
    ?string $status = null,
    ?string $priority = null,
    ?string $search = null,
    int $perPage = 10,
    string $pageName = 'page'
 ):LengthAwarePaginator;

   /**
   * Update only the status of a task.
   */
public function updateStatus(Task $task, string $status): bool;

/**
 * Retrieve the IDs of projects containing tasks assigned to a user.
 *
 * @param int $userId The ID of the authenticated user.
 * @return Collection
 */
public function getAssignedProjectIds(int $userId): Collection;

}
