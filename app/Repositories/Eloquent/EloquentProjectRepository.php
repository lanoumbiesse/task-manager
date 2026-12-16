<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;

class EloquentProjectRepository implements ProjectRepositoryInterface

    /**
     * Count the total number of projects for a specific user.
     */
{
    public function countUserProjects(int $userId): int
    {
        return Project::where('user_id', $userId)->count();
    }
    /**
     * Retrieve the authenticated user's projects with task statistics.
     * @param int $userId The ID of the authenticated user.
     * @param int $perPage The number of projects to display per page (default: 10).
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated collection of projects.
     */
       public function getUserProjects(int $userId, int $perPage = 10)
    {
        return Project::query()
            ->where('user_id', $userId)
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'done');
                },
            ])
            ->latest()
            ->paginate($perPage);
    }
    /**
     * Retrieve a project with its related data and task statistics.
     *
     * @param Project $project The project resolved through route model binding.
     * @return Project The project with its owner, tasks, assignees and tags.
     */
    public function getProjectDetails(Project $project): Project
   {
      return $project->load([
          'owner',
          'tasks.assignee',
          'tasks.tags',
        ])->loadCount([
          'tasks',
          'tasks as completed_tasks_count' => function ($query) {
            $query->where('status', 'done');
        },
      ]);
    }

    /**
    * Retrieve a project's tasks filtered by status and paginated.
    *
    * @param Project $project The project whose tasks are being retrieved.
    * @param string|null $status The optional task status filter.
    * @param int $perPage The number of tasks per page.
    * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
    */
    public function getProjectTasks(
        Project $project,
        ?string $status = null,
        int $perPage = 10
    ) {
       // Start the query from the current project's tasks relationship.
         $query = $project->tasks()
             ->with(['assignee', 'tags']);

        // Apply the status filter only when a status has been selected.
         if ($status !== null) {
            $query->where('status', $status);
        }

        // Retrieve only the requested page of tasks from the database.
        return $query->latest()->paginate($perPage);
    }
    /**
    * Create a new project.
    * @param array $data The validated project data.
    * @return Project The newly created project.
    */

    public function create(array $data): Project
    {
        return Project::create($data);
    }
    /**
    * Update an existing project.
    * @param Project $project The project to update.
    * @param array $data The validated project data.
    * @return bool True if the update was successful, false otherwise.
    */

    public function update(Project $project, array $data): bool
    {
        return $project->update($data);
    }

    /**
    * Delete an existing project.
    * @param Project $project The project to delete.
    * @return bool True if the deletion was successful, false otherwise.
    */

    public function delete(Project $project): bool
    {
        return $project->delete();
    }
}
