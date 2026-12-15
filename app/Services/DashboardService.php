<?php

namespace App\Services;

use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;

class DashboardService
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function getStatistics(int $userId): array
    {
        return [
            'projectsCount' => $this->projectRepository->countUserProjects($userId),

            'assignedTasksCount' => $this->taskRepository->countAssignedTasks($userId),

            'openTasksCount' => $this->taskRepository->countOpenAssignedTasks($userId),
        ];
    }
}
