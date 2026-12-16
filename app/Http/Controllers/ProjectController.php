<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Http\Requests\ProjectStoreRequest;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ProjectUpdateRequest;
use App\Http\Requests\ProjectTaskFilterRequest;


class ProjectController extends Controller
{

 /**
     * Inject the ProjectService through dependency injection.
     * The controller delegates business operations to this service.
     */

    public function __construct(
        private ProjectService $projectService
    ) {}

        /**
     * Display the authenticated user's projects.
     *
     * @param Request $request The current HTTP request.
     * @return View The projects listing view.
     */
    public function index(Request $request):View
    {
         // Retrieve the authenticated user's ID.
        $userId = $request->user()->id;

        // Retrieve the user's projects through the service.
        $projects = $this->projectService->getUserProjects($userId);

        // Pass the projects collection to the Blade view.
        return view('projects.index', compact('projects'));
    }

    /**
    * Display the project creation form.
    *
    * @return View The project creation view.
    */
    public function create(): View
   {
       // Display the project creation form.
       return view('projects.create');
    }

    /**
    * Store a newly created project.
    */
    public function store(ProjectStoreRequest $request): RedirectResponse
    {
        // Retrieve the authenticated user's ID.
         $userId = $request->user()->id;

      // Create the project using validated data.
        $project = $this->projectService->createProject(
        $userId,
        $request->validated()
    );

        // Redirect to the newly created project's details page.
         return redirect()
        ->route('projects.show', $project)
        ->with('success', 'Project created successfully.');
   }


   /**
   * Display the details of a specific project and its tasks.
   *
   * @param ProjectTaskFilterRequest $request The validated filter request.
   * @param Project $project The project resolved through route model binding.
   * @return View The project details view.
   */
   public function show(
        ProjectTaskFilterRequest $request,
        Project $project
    ): View {

         // Retrieve the project details through the service layer.
        $project = $this->projectService->getProjectDetails($project);

        // Retrieve the validated status filter.
        $status = $request->validated('status');

       // Retrieve the project's tasks using backend filtering and pagination.
        $tasks = $this->projectService->getProjectTasks(
            $project,
            $status
        );

        // Pass the project, tasks and selected filter to the Blade view.
        return view('projects.show', compact('project', 'tasks', 'status'));
    }

   /**
   * Display the form for editing an existing project.
   */
   public function edit(Project $project): View
   {
      // Ensure that only the project owner can edit this project.
      $this->authorize('update', $project);

      // Display the edit form with the selected project.
     return view('projects.edit', compact('project'));
    }

    /**
    * Update an existing project.
   */
    public function update(
        ProjectUpdateRequest $request,
        Project $project
       ): RedirectResponse
    {

       // Update the project using validated data.
        $this->projectService->updateProject(
            $project,
            $request->validated()
        );

         // Redirect to the project details page with a success message.
        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
}

    /**
    * Delete an existing project.
    */
    public function destroy(Project $project): RedirectResponse
    {
       // Ensure that only the project owner can delete this project.
       $this->authorize('delete', $project);

       // Delete the project through the service layer.
       $this->projectService->deleteProject($project);

       // Redirect to the project list with a success message.
        return redirect()
        ->route('projects.index')
        ->with('success', 'Project deleted successfully.');
    }

}
