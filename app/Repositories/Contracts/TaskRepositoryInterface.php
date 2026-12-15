<?php

namespace App\Repositories\Contracts;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{   // Count the total number of tasks assigned to a specific user.
    public function countAssignedTasks(int $userId): int;

    // Count the number of open tasks assigned to a specific user.
    public function countOpenAssignedTasks(int $userId): int;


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
    * Retrieve all tasks assigned to a specific user.
   */
   public function getAssignedTasks(int $userId): Collection;

   /**
   * Update only the status of a task.
   */
public function updateStatus(Task $task, string $status): bool;

}
