<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Determine whether the user can view a project.
     */
    public function view(User $user, Project $project): bool
    {
        // Only the project owner can view the project.
        return $user->id === $project->user_id;
    }

    /**
     * Determine whether the user can update a project.
     */
    public function update(User $user, Project $project): bool
    {
        // Only the project owner can update the project.
        return $user->id === $project->user_id;
    }

    /**
     * Determine whether the user can delete a project.
     */
    public function delete(User $user, Project $project): bool
    {
        // Only the project owner can delete the project.
        return $user->id === $project->user_id;
    }
}
