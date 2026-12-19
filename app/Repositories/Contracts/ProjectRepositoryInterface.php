<?php

namespace App\Repositories\Contracts;
use App\Models\Project;
use App\Models\User;

interface ProjectRepositoryInterface
{

    // Count the total number of projects for a specific user.
    public function countUserProjects(User $user): int;

    // Retrieve the authenticated user's projects with task statistics.
    public function getUserProjects(User $user, int $perPage = 10);

    // Retrieve a project with its related data and task statistics.
    public function getProjectDetails(Project $project);

    // Create a new project.
    public function create(array $data);

    // Update an existing project.
    public function update(Project $project, array $data);

    // Delete an existing project.
    public function delete(Project $project);

    // Retrieve a project's tasks filtered by status and paginated.
    public function getProjectTasks(
    Project $project,
    ?string $status = null,
    int $perPage = 10
);
}
