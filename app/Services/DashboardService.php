<?php

namespace App\Services;

use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Models\User;


class DashboardService
{
    public function __construct(
        private ProjectService $projectService,
        private TaskService $taskService,
    ) {}

    public function getStatistics(User $user): array
    {

        return [
            'projectsCount' => $this->projectService->countUserProjects($user),

            'assignedTasksCount' => $this->taskService->countAssignedTasks($user),

            'openTasksCount' => $this->taskService->countOpenAssignedTasks($user),
        ];
    }
}
