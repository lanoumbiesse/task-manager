<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\TaskService;
use App\Http\Requests\TaskStoreRequest;
use App\Models\Task;
use App\Http\Requests\TaskUpdateRequest;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\TaskStatusUpdateRequest;
use App\Http\Requests\MyTasksFilterRequest;
use Illuminate\Support\Collection;

class TaskController extends Controller
{

    public function __construct(
    private TaskService $taskService
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
        * Display the form for creating a new task.
        *
        * @param Project $project The project to which the task will be associated.
        * @return View The task creation view.
        */
    public function create(Project $project): View
    {
         // Ensure that only the project owner can create tasks.
        $this->authorize('create', [Task::class, $project]);

         // Retrieve users and tags through the service layer.
        $users = $this->taskService->getAllUsers();
        $tags = $this->taskService->getAllTags();

        // Display the task creation form.
        return view('tasks.create', compact('project', 'users', 'tags'));
    }

    /**
    * Store a newly created task.
    */
    public function store(TaskStoreRequest $request, Project $project)
    {
       // Create the task through the service layer.
        $task = $this->taskService->createTask(
            $project,
            $request->validated()
        );

         // Redirect back to the project details with a success message.
        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task created successfully.');
    }

   /**
   * Display the specified task.
   */
    public function show(Project $project, Task $task): View
   {
        // Ensure that the task belongs to the specified project.
        abort_unless($task->project_id === $project->id, 403);

       // Ensure that only authorized users can view the task.
       $this->authorize('view', $task);

       // Retrieve the task with its related data.
       $task = $this->taskService->getTaskDetails($task);

       // Display the task details.
      return view('tasks.show', compact('project', 'task'));
    }

    /**
    * Show the form for editing the specified task.
    */
    public function edit(Project $project, Task $task): View
    {
        // Ensure that the task belongs to the specified project.
        abort_unless($task->project_id === $project->id, 403);

        // Ensure that only the project owner can edit the task.
       $this->authorize('update', $task);

       // Retrieve the task with its related data.
       $task = $this->taskService->getTaskDetails($task);

       // Retrieve users and tags through the service layer.
       $users = $this->taskService->getAllUsers();
       $tags = $this->taskService->getAllTags();

       // Display the task editing form.
       return view('tasks.edit', compact('project', 'task', 'users', 'tags'));
    }

    /**
    * Update the specified task.
    */
    public function update(
        TaskUpdateRequest $request,
        Project $project,
        Task $task
    ): RedirectResponse {

         // Ensure that the task belongs to the specified project.
         abort_unless($task->project_id === $project->id, 404);

        // Update the task through the service layer.
        $this->taskService->updateTask(
            $task,
            $request->validated()
        );

        // Redirect to the task details with a success message.
         return redirect()
           ->route('projects.tasks.show', [$project, $task])
           ->with('success', 'Task updated successfully.');
    }

    /**
    * Remove the specified task.
   */
  public function destroy(Project $project, Task $task): RedirectResponse
{
    // Ensure that the task belongs to the specified project.
    abort_unless($task->project_id === $project->id, 404);

    // Ensure that only the project owner can delete the task.
    $this->authorize('delete', $task);

    // Delete the task through the service layer.
    $this->taskService->deleteTask($task);

    // Redirect to the project details with a success message.
    return redirect()
        ->route('projects.show', $project)
        ->with('success', 'Task deleted successfully.');
}
/**
 * Display tasks assigned to the authenticated user, grouped by project.
 *
 * @param MyTasksFilterRequest $request The validated filter request.
 * @return View The user's tasks view.
 */
/**
 * Display tasks assigned to the authenticated user, grouped by project.
 *
 * @param MyTasksFilterRequest $request The validated filter request.
 * @return View The user's tasks view.
 */
/**
 * Display tasks assigned to the authenticated user, grouped by project.
 *
 * @param MyTasksFilterRequest $request The validated filter request.
 * @return View The user's tasks view.
 */
public function myTasks(MyTasksFilterRequest $request): View
{
    // Retrieve the validated global filter values.
    $filters = $request->validated();

    // Retrieve all project IDs containing tasks assigned to the user.
    $projectIds = $this->taskService->getAssignedProjectIds(auth()->id());

    // Initialize the collection of grouped tasks.
    $groupedTasks = collect();

    // Retrieve filtered and paginated tasks for each project.
    foreach ($projectIds as $projectId) {

        // Apply the same global filters to tasks in each project.
        $tasks = $this->taskService->getAssignedTasks(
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

    // Display the user's tasks grouped by project.
    return view('tasks.my-tasks', compact('groupedTasks'));
}

/**
 * Update the status of an assigned task.
 */
public function updateStatus(
    TaskStatusUpdateRequest $request,
    Project $project,
    Task $task
): RedirectResponse {

    // Ensure that the task belongs to the specified project.
    abort_unless($task->project_id === $project->id, 404);

    // Update the task status through the service.
    $this->taskService->updateTaskStatus(
        $task,
        $request->validated('status')
    );

    // Redirect back with a success message.
    return back()->with('success', 'Task status updated successfully.');
}

}
