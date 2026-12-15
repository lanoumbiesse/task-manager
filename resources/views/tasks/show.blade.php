<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">

{{-- Success flash notification --}}
@if (session('success'))
    <div id="success-alert"
         class="fixed top-6 right-6 z-50 w-full max-w-md
                bg-gradient-to-r from-white to-green-50
                border border-green-400 rounded-xl
                shadow-2xl overflow-hidden
                animate-[slideInRight_0.5s_ease-out]">

        <div class="flex items-center gap-4 p-5">

            {{-- Animated success icon --}}
            <div class="flex-shrink-0 w-12 h-12 rounded-full
                        bg-green-100 flex items-center justify-center
                        animate-bounce">
                <svg class="w-7 h-7 text-green-600"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="3"
                          d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            {{-- Notification message --}}
            <div class="flex-1">
                <h3 class="text-lg font-bold text-green-800">
                    Success!
                </h3>

                <p class="text-sm font-medium text-green-700 mt-1">
                    {{ session('success') }}
                </p>
            </div>

            {{-- Close button --}}
            <button type="button"
                    onclick="document.getElementById('success-alert').remove()"
                    class="text-green-600 hover:text-green-900
                           text-xl font-bold">
                &times;
            </button>
        </div>

        {{-- Eight-second progress bar --}}
        <div class="h-1.5 bg-green-100">
            <div class="h-full bg-green-500
                        animate-[progress_8s_linear_forwards]">
            </div>
        </div>
    </div>

    <style>
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes progress {
            from { width: 100%; }
            to { width: 0%; }
        }
    </style>

    <script>
        // Keep the notification visible for 8 seconds.
        setTimeout(() => {
            const alert = document.getElementById('success-alert');

            if (alert) {
                // Start the fade-out animation.
                alert.classList.add(
                    'transition-all',
                    'duration-[8000ms]',
                    'ease-in-out',
                    'opacity-0',
                    'translate-x-full',
                    'scale-95'
                );

                // Remove the notification after the 8-second fade-out.
                setTimeout(() => alert.remove(), 8000);
            }
        }, 8000);
    </script>
@endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Task Details
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $task->title }}
                </p>
            </div>
        @if (auth()->id() === $task->project->user_id)
            {{-- Edit task button --}}
             <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                  class="inline-flex items-center justify-center px-4 py-2
                  bg-indigo-600 text-white rounded-lg
                  text-sm font-semibold
                  hover:bg-indigo-700 transition">
                 Edit Task
            </a>

            {{-- Return to the parent project --}}
            <a href="{{ route('projects.show', $project) }}"
               class="inline-flex items-center justify-center px-4 py-2
                      bg-white border border-gray-300 rounded-lg
                      text-sm font-semibold text-gray-700
                      hover:bg-gray-50 transition">
                Back to Project
            </a>
        @endif
        </div>
    </x-slot>

    {{-- Main page content --}}
    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Task overview --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-800">
                        Task Overview
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        General information about this task.
                    </p>
                </div>

                <div class="p-6 space-y-6">

                 {{-- Associated project --}}
                    <div>
                        <p class="text-sm font-semibold text-gray-500 mb-1">
                            Project
                        </p>

                        <a href="{{ route('projects.show', $project) }}"
                           class="text-indigo-600 font-semibold hover:text-indigo-800 transition">
                            {{ $project->name }}
                        </a>
                    </div>

                    {{-- Task title --}}
                    <div>
                        <p class="text-sm font-semibold text-gray-500 mb-1">
                            Task Title
                        </p>

                        <p class="text-lg font-bold text-gray-800">
                            {{ $task->title }}
                        </p>
                    </div>

                    {{-- Task description --}}
                    <div>
                        <p class="text-sm font-semibold text-gray-500 mb-2">
                            Description
                        </p>

                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ $task->description ?: 'No description provided.' }}
                        </p>
                    </div>

                    {{-- Status and priority --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm font-semibold text-gray-500 mb-2">
                                Status
                            </p>

                            <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold
                                {{ $task->status === 'done'
                                    ? 'bg-green-100 text-green-700'
                                    : ($task->status === 'in_progress'
                                        ? 'bg-blue-100 text-blue-700'
                                        : 'bg-gray-100 text-gray-700') }}">
                                {{ ucwords(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-500 mb-2">
                                Priority
                            </p>

                            <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold
                                {{ $task->priority === 'high'
                                    ? 'bg-red-100 text-red-700'
                                    : ($task->priority === 'medium'
                                        ? 'bg-yellow-100 text-yellow-700'
                                        : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>

                    </div>

                    {{-- Due date and assigned user --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm font-semibold text-gray-500 mb-1">
                                Due Date
                            </p>

                            <p class="text-gray-800">
                                {{ $task->due_date?->format('d M Y') ?? 'No due date' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-500 mb-1">
                                Assigned To
                            </p>

                            <p class="text-gray-800">
                                {{ $task->assignee?->name ?? 'Unassigned' }}
                            </p>
                        </div>

                    </div>



                </div>
            </div>

            {{-- Task tags --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-800">
                        Associated Tags
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Tags assigned to this task.
                    </p>
                </div>

                <div class="p-6">

                    @forelse ($task->tags as $tag)
                        <span class="inline-flex items-center px-3 py-1 mr-2 mb-2
                                     rounded-full bg-indigo-100 text-indigo-700
                                     text-sm font-medium">
                            {{ $tag->name }}
                        </span>
                    @empty
                        <p class="text-sm text-gray-500">
                            No tags assigned to this task.
                        </p>
                    @endforelse

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
