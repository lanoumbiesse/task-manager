
<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Project Management
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $project->name }}
                </p>
            </div>

            {{-- Return to the project listing --}}
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center justify-center px-4 py-2
                      bg-white border border-gray-300 rounded-lg
                      text-sm font-semibold text-gray-700
                      hover:bg-gray-50 transition">
                Back to Projects
            </a>
        </div>
    </x-slot>

    {{-- Main page content --}}
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Display an animated success notification after project creation or update --}}
            @if (session('success'))
                <style>
                    /* Bring the notification into view with a smooth entrance. */
                    @keyframes success-toast-enter {
                        from { opacity: 0; transform: translateX(40px) scale(0.96); }
                        to   { opacity: 1; transform: translateX(0) scale(1); }
                    }

                    /* Give the confirmation icon a short pop animation. */
                    @keyframes success-icon-pop {
                        0%   { transform: scale(0.5); }
                        70%  { transform: scale(1.15); }
                        100% { transform: scale(1); }
                    }

                    /* The progress bar indicates the initial 8-second display time. */
                    @keyframes success-progress {
                        from { width: 100%; }
                        to   { width: 0%; }
                    }

                    /* After 8 seconds, slowly fade and slide the notification away over 8 seconds. */
                    @keyframes success-toast-exit {
                        from { opacity: 1; transform: translateX(0) scale(1); }
                        to   { opacity: 0; transform: translateX(40px) scale(0.96); }
                    }

                    #success-alert {
                        animation: success-toast-enter 600ms ease-out both;
                    }

                    #success-alert .success-icon {
                        animation: success-icon-pop 500ms 150ms ease-out both;
                    }

                    #success-alert .success-progress {
                        animation: success-progress 8s linear forwards;
                    }

                    #success-alert.is-leaving {
                        animation: success-toast-exit 8s ease-in-out forwards;
                        pointer-events: none;
                    }
                </style>

                <div
                    id="success-alert"
                    role="alert"
                    aria-live="polite"
                    class="fixed top-6 right-6 z-50 w-[calc(100%-3rem)] max-w-md overflow-hidden rounded-xl border border-green-300 bg-white shadow-2xl ring-1 ring-green-100"
                >
                    <div class="flex items-center justify-between gap-4 bg-gradient-to-r from-green-50 to-white px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="success-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700 ring-4 ring-green-50">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <div>

                                <p class="mt-1 text-sm text-green-700">{{ session('success') }}</p>
                            </div>
                        </div>

                        <button
                            type="button"
                            onclick="document.getElementById('success-alert')?.remove()"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-gray-400 transition hover:bg-green-100 hover:text-green-800 focus:outline-none focus:ring-2 focus:ring-green-500"
                            aria-label="Close notification"
                        >
                            <span aria-hidden="true" class="text-2xl leading-none">&times;</span>
                        </button>
                    </div>

                    {{-- Visual countdown for the 8-second fully visible period. --}}
                    <div class="h-1.5 w-full bg-green-100">
                        <div class="success-progress h-full bg-green-500"></div>
                    </div>
                </div>

                <script>
                    // Keep the notification fully visible for 8 seconds.
                    setTimeout(() => {
                        const alert = document.getElementById('success-alert');

                        if (alert) {
                            // Start the 8-second animated exit after the display period.
                            alert.classList.add('is-leaving');

                            // Remove the notification when its exit animation finishes.
                            setTimeout(() => alert.remove(), 8000);
                        }
                    }, 8000);
                </script>
            @endif
            {{-- Project overview card --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">

                <div class="flex flex-col lg:flex-row lg:justify-between gap-6">

                    {{-- Project information --}}
                    <div class="flex-1">

                        <div class="flex items-center gap-3 mb-4">
                            <h3 class="text-2xl font-bold text-gray-800">
                                {{ $project->name }}
                            </h3>

                            <span class="px-3 py-1 text-xs font-semibold
                                         rounded-full bg-indigo-50 text-indigo-700">
                                Project
                            </span>
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            {{ $project->description ?: 'No description provided for this project.' }}
                        </p>

                        {{-- Project metadata --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-6">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                    Project Owner
                                </p>
                                <p class="mt-1 text-sm font-medium text-gray-800">
                                    {{ $project->owner->name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                    Deadline
                                </p>
                                <p class="mt-1 text-sm font-medium text-gray-800">
                                    {{ $project->deadline?->format('d M Y') ?? 'No deadline' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                    Created On
                                </p>
                                <p class="mt-1 text-sm font-medium text-gray-800">
                                    {{ $project->created_at->format('d M Y') }}
                                </p>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- Project progress --}}
                @php
                    // Calculate the project's completion percentage.
                    $totalTasks = $project->tasks_count;
                    $completedTasks = $project->completed_tasks_count;

                    $progress = $totalTasks > 0
                        ? round(($completedTasks / $totalTasks) * 100)
                        : 0;
                @endphp

                <div class="mt-8 pt-6 border-t border-gray-100">

                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-semibold text-gray-700">
                            Project Progress
                        </span>

                        <span class="text-sm font-bold text-indigo-600">
                            {{ $progress }}%
                        </span>
                    </div>

                    <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
                        <div class="bg-indigo-600 h-3 rounded-full transition-all duration-500"
                             style="width: {{ $progress }}%">
                        </div>
                    </div>

                </div>

            </div>

            {{-- Project task statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">

                {{-- Total tasks --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Total Tasks
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $project->tasks_count }}
                    </p>
                </div>

                {{-- Completed tasks --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Completed Tasks
                    </p>

                    <p class="mt-2 text-3xl font-bold text-green-600">
                        {{ $project->completed_tasks_count }}
                    </p>
                </div>

                {{-- Remaining tasks --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Remaining Tasks
                    </p>

                    <p class="mt-2 text-3xl font-bold text-orange-500">
                        {{ $project->tasks_count - $project->completed_tasks_count }}
                    </p>
                </div>

            </div>

            {{-- Project tasks section --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                {{-- Tasks section heading --}}
                <div class="px-6 py-5 border-b border-gray-200
                            flex flex-col sm:flex-row sm:items-center
                            sm:justify-between gap-4">

                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Project Tasks
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Tasks associated with this project.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">

                        {{-- Number of tasks --}}
                        <span class="px-3 py-2 rounded-full bg-indigo-50
                                     text-indigo-700 text-sm font-semibold">
                            {{ $project->tasks_count }} Tasks
                        </span>

                        {{-- Add a task to the current project --}}
                        <a href="{{ route('projects.tasks.create', $project) }}"
                           class="inline-flex items-center px-4 py-2
                                  bg-indigo-600 text-white text-sm font-semibold
                                  rounded-lg hover:bg-indigo-700 transition">
                            + Add Task
                        </a>

                    </div>

                </div>

                {{-- Unified controls row --}}
                <div id="taskTableControls"
                     class="px-6 py-5 bg-gray-50 border-b border-gray-200
                            flex flex-col lg:flex-row lg:items-center
                            lg:justify-between gap-4">

                    {{-- Status filter --}}
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2">

                        <label for="taskStatusFilter"
                               class="text-sm font-semibold text-gray-700 whitespace-nowrap">
                            Filter by Status
                        </label>

                        <select id="taskStatusFilter"
                                class="rounded-lg border-gray-300 text-sm
                                       focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Statuses</option>
                            <option value="To Do">To Do</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Done">Done</option>

                        </select>

                    </div>

                    {{-- DataTables search and page-length controls will be moved here --}}
                </div>

                {{-- Tasks table --}}
                <div class="overflow-x-auto">

                    <table id="projectTasksTable" class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-100">
                            <tr>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Task
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Priority
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Assigned To
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Tags
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Due Date
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">
                                    Action
                                </th>

                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">

                            @forelse ($project->tasks as $task)

                                <tr class="hover:bg-gray-50 transition">

                                    {{-- Task title and description --}}
                                    <td class="px-6 py-5 text-center">
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $task->title }}
                                        </p>

                                        @if ($task->description)
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $task->description }}
                                            </p>
                                        @endif
                                    </td>

                                    {{-- Task status --}}
                                    <td class="px-6 py-5 text-center">

                                        @php
                                            // Format the stored status for display.
                                            $statusLabel = ucfirst(
                                                str_replace('_', ' ', $task->status)
                                            );

                                            $statusClasses = match ($task->status) {
                                                'todo' => 'bg-gray-100 text-gray-700',
                                                'in_progress' => 'bg-blue-100 text-blue-700',
                                                'done' => 'bg-green-100 text-green-700',
                                                default => 'bg-gray-100 text-gray-700',
                                            };
                                        @endphp

                                        <span class="inline-flex px-3 py-1 rounded-full
                                                     text-xs font-semibold {{ $statusClasses }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </td>

                                    {{-- Task priority --}}
                                    <td class="px-6 py-5 text-center">

                                        @php
                                            // Assign a visual style according to priority.
                                            $priorityClasses = match ($task->priority) {
                                                'low' => 'bg-green-100 text-green-700',
                                                'medium' => 'bg-yellow-100 text-yellow-700',
                                                'high' => 'bg-red-100 text-red-700',
                                                default => 'bg-gray-100 text-gray-700',
                                            };
                                        @endphp

                                        <span class="inline-flex px-3 py-1 rounded-full
                                                     text-xs font-semibold {{ $priorityClasses }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>

                                    </td>

                                    {{-- Assigned user --}}
                                    <td class="px-6 py-5 text-center text-sm text-gray-700">
                                        {{ $task->assignee?->name ?? 'Unassigned' }}
                                    </td>

                                    {{-- Task tags --}}
                                    <td class="px-6 py-5 text-center">

                                        <div class="flex flex-wrap justify-center gap-1">

                                            @forelse ($task->tags as $tag)

                                                <span class="px-2 py-1 rounded-md
                                                             bg-indigo-50 text-indigo-700
                                                             text-xs font-medium">
                                                    {{ $tag->name }}
                                                </span>

                                            @empty

                                                <span class="text-xs text-gray-400">
                                                    No tags
                                                </span>

                                            @endforelse

                                        </div>

                                    </td>

                                    {{-- Due date --}}
                                    <td class="px-6 py-5 text-center text-sm text-gray-700">
                                        {{ $task->due_date?->format('d M Y') ?? 'No date' }}
                                    </td>

                                    {{-- Task actions --}}
                                    <td class="px-6 py-5 text-center">

                                        <div class="flex items-center justify-center gap-2">

                                            {{-- View task details (to be implemented later) --}}
                                            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                               class="inline-flex items-center px-3 py-2
                                                      bg-blue-50 text-blue-600 text-xs font-semibold
                                                      rounded-lg border border-blue-200
                                                      hover:bg-blue-100 transition">
                                                Show
                                            </a>

                                            {{-- Edit task (to be implemented later) --}}
                                            <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                               class="inline-flex items-center px-3 py-2
                                                      bg-amber-50 text-amber-600 text-xs font-semibold
                                                      rounded-lg border border-amber-200
                                                      hover:bg-amber-100 transition">
                                                Edit
                                            </a>

                                            {{-- Delete task (to be implemented later) --}}
                                           {{-- Delete task --}}
                                        <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this task?');">

                                           @csrf
                                           @method('DELETE')

                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-semibold">
                                                 Delete
                                            </button>
                                        </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center">

                                        <p class="text-gray-500 font-medium">
                                            No tasks found for this project.
                                        </p>

                                        <p class="text-sm text-gray-400 mt-1">
                                            Tasks will appear here once they are created.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

    {{-- DataTables initialization --}}
    @if ($project->tasks->isNotEmpty())

        @push('scripts')

            <script>
                document.addEventListener('DOMContentLoaded', function () {

                    // Get the tasks table.
                    const tableElement = document.querySelector('#projectTasksTable');

                    // Prevent DataTables from being initialized more than once.
                    if (DataTable.isDataTable(tableElement)) {
                        return;
                    }

                    // Initialize DataTables with its default search and page-length controls.
                    const table = new DataTable(tableElement, {
                        pageLength: 10,
                        ordering: true,
                        searching: true,

                        language: {
                            search: "Search tasks:",
                            lengthMenu: "Show _MENU_ tasks",
                            info: "Showing _START_ to _END_ of _TOTAL_ tasks",
                            emptyTable: "No tasks available",
                            zeroRecords: "No matching tasks found",
                            paginate: {
                                previous: "Previous",
                                next: "Next"
                            }
                        }
                    });

                    // Get the unified controls container.
                    const controlsContainer = document.getElementById('taskTableControls');

                    // Get the DataTables search and page-length controls.
                    const lengthControl = document.querySelector(
                        '#projectTasksTable_wrapper .dt-length'
                    );

                    const searchControl = document.querySelector(
                        '#projectTasksTable_wrapper .dt-search'
                    );

                    // Create a flex container for the two DataTables controls.
                    const dataTableControls = document.createElement('div');

                    dataTableControls.className =
                        'flex flex-col sm:flex-row sm:items-center gap-4';

                    // Move the page-length control into the unified controls row.
                    if (lengthControl) {
                        dataTableControls.appendChild(lengthControl);
                    }

                    // Move the search control into the unified controls row.
                    if (searchControl) {
                        dataTableControls.appendChild(searchControl);
                    }

                    // Add both controls beside the status filter.
                    controlsContainer.appendChild(dataTableControls);

                    // Remove the now-empty DataTables top controls row.
                    const topLayoutRow = document.querySelector(
                        '#projectTasksTable_wrapper > .dt-layout-row:first-child'
                    );

                    if (topLayoutRow && !topLayoutRow.textContent.trim()) {
                        topLayoutRow.remove();
                    }

                    // Filter tasks according to the selected status.
                    document.getElementById('taskStatusFilter')
                        .addEventListener('change', function () {

                            // Status is the second table column (index 1).
                            table.column(1).search(this.value).draw();

                        });

                });
            </script>

        @endpush

    @endif

</x-app-layout>
