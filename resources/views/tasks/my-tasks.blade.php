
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

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Success flash message --}}
            @if (session('success'))
                <div id="successMessage"
                     class="relative overflow-hidden flex items-center gap-3 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl shadow-sm">

                    <div class="flex-shrink-0 w-9 h-9 flex items-center justify-center bg-green-200 rounded-full">
                        <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <p class="font-semibold text-sm">
                        {{ session('success') }}
                    </p>

                    <div class="absolute bottom-0 left-0 h-1 bg-green-500"
                         id="successProgress"></div>
                </div>
            @endif

            {{-- Global task filters --}}
            <div class="bg-white shadow-sm rounded-xl p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    Filter My Tasks
                </h3>

                <form action="{{ route('tasks.my-tasks') }}" method="GET">

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                        {{-- Search by task title --}}
                        <div>
                            <label for="search"
                                   class="block text-sm font-medium text-gray-700 mb-2">
                                Search task
                            </label>

                            <input type="text"
                                   name="search"
                                   id="search"
                                   value="{{ request('search') }}"
                                   placeholder="Enter task title..."
                                   class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        {{-- Filter by status --}}
                        <div>
                            <label for="status"
                                   class="block text-sm font-medium text-gray-700 mb-2">
                                Status
                            </label>

                            <select name="status"
                                    id="status"
                                    class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">

                                <option value="">All statuses</option>

                                <option value="todo"
                                    {{ request('status') === 'todo' ? 'selected' : '' }}>
                                    To do
                                </option>

                                <option value="in_progress"
                                    {{ request('status') === 'in_progress' ? 'selected' : '' }}>
                                    In progress
                                </option>

                                <option value="done"
                                    {{ request('status') === 'done' ? 'selected' : '' }}>
                                    Done
                                </option>

                            </select>
                        </div>

                        {{-- Filter by priority --}}
                        <div>
                            <label for="priority"
                                   class="block text-sm font-medium text-gray-700 mb-2">
                                Priority
                            </label>

                            <select name="priority"
                                    id="priority"
                                    class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">

                                <option value="">All priorities</option>

                                <option value="low"
                                    {{ request('priority') === 'low' ? 'selected' : '' }}>
                                    Low
                                </option>

                                <option value="medium"
                                    {{ request('priority') === 'medium' ? 'selected' : '' }}>
                                    Medium
                                </option>

                                <option value="high"
                                    {{ request('priority') === 'high' ? 'selected' : '' }}>
                                    High
                                </option>

                            </select>
                        </div>

                        {{-- Filter actions --}}
                        <div class="flex items-end gap-2">

                            <button type="submit"
                                    class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-semibold">
                                Apply Filters
                            </button>

                            <a href="{{ route('tasks.my-tasks') }}"
                               class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-semibold">
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

            </div>

            {{-- Tasks grouped by project --}}
            @forelse ($groupedTasks as $projectId => $projectTasks)

                @php
                    // Retrieve the project from the first task on the current page.
                    $project = $projectTasks->getCollection()->first()?->project;
                @endphp

                @if ($project)

                    {{-- Project section --}}
                    <div class="bg-white shadow-sm rounded-xl overflow-hidden">

                        {{-- Project header --}}
                        <div class="px-6 py-5 border-b border-gray-200">

                            <h3 class="text-lg font-bold text-gray-800">
                                {{ $project->name }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $projectTasks->total() }}
                                {{ Str::plural('task', $projectTasks->total()) }} assigned to you
                            </p>

                        </div>

                        {{-- Tasks table --}}
                        <div class="p-6 overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200 text-sm">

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

                                    @forelse ($projectTasks as $task)

                                        <tr class="hover:bg-gray-50 transition">

                                            {{-- Task title --}}
                                            <td class="px-6 py-4 font-medium text-gray-800">
                                                {{ $task->title }}
                                            </td>

                                            {{-- Status --}}
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                    @if ($task->status === 'todo')
                                                        bg-gray-100 text-gray-700
                                                    @elseif ($task->status === 'in_progress')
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
                                                    @if ($task->priority === 'low')
                                                        bg-green-100 text-green-700
                                                    @elseif ($task->priority === 'medium')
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

                                                            <option value="todo"
                                                                {{ $task->status === 'todo' ? 'selected' : '' }}>
                                                                To do
                                                            </option>

                                                            <option value="in_progress"
                                                                {{ $task->status === 'in_progress' ? 'selected' : '' }}>
                                                                In progress
                                                            </option>

                                                            <option value="done"
                                                                {{ $task->status === 'done' ? 'selected' : '' }}>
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

                                    @empty

                                        <tr>
                                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                                No tasks found for this project.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- Project-specific pagination --}}
                        @if ($projectTasks->hasPages())
                            <div class="px-6 pb-6">
                                {{ $projectTasks->withQueryString()->links() }}
                            </div>
                        @endif

                    </div>

                @endif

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

    {{-- Success flash message script --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Get the success message and its progress bar.
                const successMessage = document.getElementById('successMessage');
                const successProgress = document.getElementById('successProgress');

                if (successMessage && successProgress) {

                    // Animate the progress bar over 8 seconds.
                    successProgress.style.width = '100%';
                    successProgress.style.transition = 'width 8s linear';

                    requestAnimationFrame(() => {
                        successProgress.style.width = '0%';
                    });

                    // Automatically dismiss the success message after 8 seconds.
                    setTimeout(() => {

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
