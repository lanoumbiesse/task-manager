
<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Tasks
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                View and manage all tasks assigned to you.
            </p>
        </div>
    </x-slot>

    {{-- Group assigned tasks by project --}}
    @php
        $groupedTasks = $tasks->groupBy('project_id');
    @endphp

    {{-- Main content --}}
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Success flash message --}}
            @if (session('success'))
                <div id="successMessage"
                     class="relative overflow-hidden flex items-center gap-3 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl shadow-sm">

                    {{-- Success icon --}}
                    <div class="flex-shrink-0 w-9 h-9 flex items-center justify-center bg-green-200 rounded-full">
                        <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    {{-- Message --}}
                    <p class="font-semibold text-sm">
                        {{ session('success') }}
                    </p>

                    {{-- Progress bar --}}
                    <div class="absolute bottom-0 left-0 h-1 bg-green-500"
                         id="successProgress"></div>

                </div>
            @endif

            @forelse ($groupedTasks as $projectId => $projectTasks)

                {{-- Project section --}}
                <div class="bg-white shadow-sm rounded-xl overflow-hidden">

                    {{-- Project header --}}
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">
                            {{ $projectTasks->first()->project->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $projectTasks->count() }}
                            {{ Str::plural('task', $projectTasks->count()) }} assigned to you
                        </p>
                    </div>

                    {{-- Table controls --}}
                    <div class="px-6 pt-6">
                        <div id="myTasksControls-{{ $projectId }}"
                             class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                            {{-- Status filter --}}
                            <div class="flex items-center gap-2">
                                <label for="statusFilter-{{ $projectId }}"
                                       class="text-sm font-medium text-gray-600">
                                    Status:
                                </label>

                                <select id="statusFilter-{{ $projectId }}"
                                        class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All statuses</option>
                                    <option value="To do">To do</option>
                                    <option value="In progress">In progress</option>
                                    <option value="Done">Done</option>
                                </select>
                            </div>

                            {{-- Priority filter --}}
                            <div class="flex items-center gap-2">
                                <label for="priorityFilter-{{ $projectId }}"
                                       class="text-sm font-medium text-gray-600">
                                    Priority:
                                </label>

                                <select id="priorityFilter-{{ $projectId }}"
                                        class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All priorities</option>
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                </select>
                            </div>

                            {{-- DataTable controls --}}
                            <div id="dataTableControls-{{ $projectId }}"
                                 class="flex flex-col sm:flex-row sm:items-center gap-4">
                            </div>

                        </div>
                    </div>

                    {{-- Tasks table --}}
                    <div class="p-6 overflow-x-auto">

                        <table id="myTasksTable-{{ $projectId }}"
                               class="min-w-full divide-y divide-gray-200 text-sm">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">
                                        Task Title
                                    </th>

                                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">
                                        Status
                                    </th>

                                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">
                                        Priority
                                    </th>

                                    <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">
                                        Due Date
                                    </th>

                                    <th class="px-6 py-3 text-center font-semibold text-gray-600 uppercase">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">

                                @foreach ($projectTasks as $task)

                                    <tr class="hover:bg-gray-50 transition">

                                        {{-- Task title --}}
                                        <td class="px-6 py-4 font-medium text-gray-800">
                                            {{ $task->title }}
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                @if($task->status === 'todo')
                                                    bg-gray-100 text-gray-700
                                                @elseif($task->status === 'in_progress')
                                                    bg-blue-100 text-blue-700
                                                @else
                                                    bg-green-100 text-green-700
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </span>
                                        </td>

                                        {{-- Priority --}}
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                @if($task->priority === 'low')
                                                    bg-green-100 text-green-700
                                                @elseif($task->priority === 'medium')
                                                    bg-yellow-100 text-yellow-700
                                                @else
                                                    bg-red-100 text-red-700
                                                @endif">
                                                {{ ucfirst($task->priority) }}
                                            </span>
                                        </td>

                                        {{-- Due date --}}
                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $task->due_date?->format('d M Y') ?? 'No deadline' }}
                                        </td>

                                        {{-- Actions --}}
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">

                                                {{-- View task --}}
                                                <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}"
                                                   class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-xs font-semibold">
                                                    View
                                                </a>

                                                {{-- Update task status --}}
                                                <form action="{{ route('projects.tasks.update-status', [$task->project, $task]) }}"
                                                      method="POST"
                                                      class="inline-flex items-center gap-2">

                                                    @csrf
                                                    @method('PATCH')

                                                    <select name="status"
                                                            required
                                                            class="border-gray-300 rounded-lg text-xs focus:ring-blue-500 focus:border-blue-500">

                                                        <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>
                                                            To do
                                                        </option>

                                                        <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>
                                                            In progress
                                                        </option>

                                                        <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>
                                                            Done
                                                        </option>

                                                    </select>

                                                    <button type="submit"
                                                            class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-xs font-semibold">
                                                        Update Status
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>
                        </table>

                    </div>

                </div>

            @empty

                {{-- Empty state --}}
                <div class="bg-white rounded-xl shadow-sm p-10 text-center">
                    <h3 class="text-lg font-semibold text-gray-800">
                        No tasks assigned to you
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Tasks assigned to you will appear here.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- DataTables and flash message scripts --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Initialize each project's DataTable independently.
                document.querySelectorAll('table[id^="myTasksTable-"]').forEach(function (tableElement) {

                    if (DataTable.isDataTable(tableElement)) {
                        return;
                    }

                    const projectId = tableElement.id.replace('myTasksTable-', '');

                    // Initialize the current project's table.
                    const table = new DataTable(tableElement, {
                        pageLength: 10,
                        ordering: true,
                        searching: true,

                        // Disable sorting on the Action column.
                        columnDefs: [
                            { targets: 4, orderable: false }
                        ],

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

                    // Get the controls belonging to this project.
                    const controlsContainer = document.getElementById(
                        'dataTableControls-' + projectId
                    );

                    const wrapper = document.getElementById(
                        tableElement.id + '_wrapper'
                    );

                    // Get DataTables search and length controls.
                    const lengthControl = wrapper.querySelector('.dt-length');
                    const searchControl = wrapper.querySelector('.dt-search');

                    // Move both controls into the same container.
                    if (lengthControl) {
                        controlsContainer.appendChild(lengthControl);
                    }

                    if (searchControl) {
                        controlsContainer.appendChild(searchControl);
                    }

                    // Remove the now-empty original controls row.
                    const topLayoutRow = wrapper.querySelector(
                        '.dt-layout-row:first-child'
                    );

                    if (topLayoutRow && !topLayoutRow.textContent.trim()) {
                        topLayoutRow.remove();
                    }

                    // Status filter for this project only.
                    document.getElementById('statusFilter-' + projectId)
                        .addEventListener('change', function () {
                            table.column(1).search(this.value).draw();
                        });

                    // Priority filter for this project only.
                    document.getElementById('priorityFilter-' + projectId)
                        .addEventListener('change', function () {
                            table.column(2).search(this.value).draw();
                        });

                });

                // Success flash message animation.
                const successMessage = document.getElementById('successMessage');
                const successProgress = document.getElementById('successProgress');

                if (successMessage && successProgress) {

                    // Animate the progress bar over 8 seconds.
                    successProgress.style.width = '100%';
                    successProgress.style.transition = 'width 8s linear';

                    requestAnimationFrame(() => {
                        successProgress.style.width = '0%';
                    });

                    // Keep the message visible for 8 seconds.
                    setTimeout(() => {

                        // Fade and slide the message away.
                        successMessage.style.transition =
                            'opacity 0.6s ease, transform 0.6s ease';

                        successMessage.style.opacity = '0';
                        successMessage.style.transform = 'translateY(-10px)';

                        setTimeout(() => {
                            successMessage.remove();
                        }, 600);

                    }, 8000);
                }

            });
        </script>
    @endpush

</x-app-layout>
