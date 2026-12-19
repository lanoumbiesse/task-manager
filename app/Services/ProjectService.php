<?php

namespace App\Services;
use App\Models\User;

use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Models\Project;


class ProjectService
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository
    ) {}

    /**
     * Count the total number of projects for a specific user.
     *
     * @param User $user The authenticated user.
     * @return int The total number of projects for the user.
     */
    public function countUserProjects(User $user): int
    {
        return $this->projectRepository->countUserProjects($user);
    }

    /**
     * Retrieve the authenticated user's projects with task statistics.
     *
     * @param int $userId The ID of the authenticated user.
     * @param int $perPage The number of projects to display per page (default: 10).
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated collection of projects.
     */


    public function getUserProjects(User $user, int $perPage = 10)
    {

        return $this->projectRepository->getUserProjects(
            $user,
            $perPage
        );
    }

     /**
     * Retrieve a project with its related data and task statistics.
     *
     * @param Project $project The project resolved through route model binding.
     * @return Project The project with its owner, tasks, assignees and tags.
     */

    public function getProjectDetails(Project $project): Project
    {
         // Delegate project details retrieval to the repository.
         return $this->projectRepository->getProjectDetails($project);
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
    // Delegate task retrieval and filtering to the repository.
    return $this->projectRepository->getProjectTasks(
        $project,
        $status,
        $perPage
    );
}

    /**
    * Create a new project for the authenticated user.
    *
    * @param int $userId The ID of the authenticated user.
    * @param array $data The validated project data.
    * @return Project The newly created project.
    */
    public function createProject(int $userId, array $data): Project
    {
       // Associate the project with its authenticated owner.
       $data['user_id'] = $userId;

       // Delegate project creation to the repository.
       return $this->projectRepository->create($data);
   }

     /**
   * Edit an existing project.
   */
   public function editProject(Project $project): bool
  {
       // Delegate the update operation to the repository.
       if  (auth()->user()->cannot('update', $project)){
           abort(403, 'You are not authorized to update this project');
           return false;
      }
      else return true;

  }

   /**
   * Update an existing project.
   */
   public function updateProject(Project $project, array $data): bool
  {
       // Delegate the update operation to the repository.
       return $this->projectRepository->update($project, $data);
  }

   /**
    * Delete an existing project.
    */
   public function deleteProject(Project $project): bool
  {
    // Ensure that only the project owner can delete this project.
      if  (auth()->user()->cannot('delete', $project)){
           abort(403, 'You are not authorized to delete this project');
           return false;
      }

    // Delegate the deletion operation to the repository.
     return $this->projectRepository->delete($project);
  }



}
