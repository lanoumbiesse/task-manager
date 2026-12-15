<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine whether the user can view tasks of a project.
     */
    public function viewAny(User $user, Project $project): bool
    {
        // Only the project owner can access the project's task listing.
        return $project->user_id === $user->id;
    }

    /**
     * Determine whether the user can view a task.
     */
    public function view(User $user, Task $task): bool
    {
        // The project owner and the assigned user can view the task.
        return $task->project->user_id === $user->id
            || $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can create tasks in a project.
     */
    public function create(User $user, Project $project): bool
    {
        // Only the project owner can create tasks.
        return $project->user_id === $user->id;
    }

    /**
     * Determine whether the user can update a task.
     */
    public function update(User $user, Task $task): bool
    {
        // Only the project owner can modify general task information.
        return $task->project->user_id === $user->id;
    }

    /**
     * Determine whether the user can update the task status.
     */
    public function updateStatus(User $user, Task $task): bool
    {
        // The project owner and the assigned user can update the status.
        return $task->project->user_id === $user->id
            || $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can delete a task.
     */
    public function delete(User $user, Task $task): bool
    {
        // Only the project owner can delete tasks.
        return $task->project->user_id === $user->id;
    }
}
