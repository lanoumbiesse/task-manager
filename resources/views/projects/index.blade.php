
<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div class="flex justify-between items-center">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Projects') }}
            </h2>

            {{-- Link to the project creation page --}}
            <a href="{{ route('projects.create') }}"
               class="px-4 py-2 bg-white text-indigo-600 font-semibold border border-indigo-600 rounded-md hover:bg-indigo-50">
                Create Project
            </a>

        </div>
    </x-slot>

    {{-- Main content --}}

{{-- Success flash notification --}}
@if (session('success'))
    <div id="success-toast"
         class="fixed top-6 right-6 z-50 w-full max-w-md
                bg-white border border-green-200 rounded-2xl
                shadow-2xl overflow-hidden">

        <div class="p-5 flex items-start gap-4">

            {{-- Success icon --}}
            <div class="flex-shrink-0 w-11 h-11 rounded-full
                        bg-green-100 flex items-center justify-center
                        animate-success-icon">

                <svg class="w-6 h-6 text-green-600"
                     fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2.5"
                          d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            {{-- Notification content --}}
            <div class="flex-1 pt-0.5">

                <h3 class="text-base font-bold text-gray-900">
                    Success!
                </h3>

                <p class="mt-1 text-sm text-gray-600 leading-relaxed">
                    {{ session('success') }}
                </p>

            </div>

            {{-- Close button --}}
            <button type="button"
                    onclick="closeSuccessToast()"
                    class="flex-shrink-0 text-gray-400
                           hover:text-gray-700 transition">

                <svg class="w-5 h-5" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>

            </button>

        </div>

        {{-- Countdown progress bar --}}
        <div class="h-1.5 bg-green-100">
            <div id="toast-progress"
                 class="h-full bg-green-500 w-full">
            </div>
        </div>

    </div>

    <style>
        /* Notification entrance animation */
        @keyframes success-toast-enter {
            from {
                opacity: 0;
                transform: translateX(100%) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        /* Notification exit animation */
        @keyframes success-toast-exit {
            from {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateX(100%) scale(0.95);
            }
        }

        /* Icon animation */
        @keyframes success-icon-pop {
            0% { transform: scale(0); }
            70% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }

        /* Progress countdown */
        @keyframes toast-countdown {
            from { width: 100%; }
            to { width: 0%; }
        }

        #success-toast {
            animation: success-toast-enter 0.5s ease-out forwards;
        }

        #success-toast.is-leaving {
            animation: success-toast-exit 0.5s ease-in forwards;
        }

        .animate-success-icon {
            animation: success-icon-pop 0.5s ease-out 0.2s both;
        }

        #toast-progress {
            animation: toast-countdown 8s linear forwards;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const toast = document.getElementById('success-toast');

            if (!toast) return;

            // Keep the notification visible for 8 seconds.
            setTimeout(function () {

                if (!toast.isConnected) return;

                // Start the exit animation.
                toast.classList.add('is-leaving');

                // Remove the notification after the fade-out.
                setTimeout(function () {
                    toast.remove();
                }, 8000);

            }, 8000);

        });

        // Allow the user to close the notification manually.
        function closeSuccessToast() {
            const toast = document.getElementById('success-toast');

            if (toast) {
                toast.remove();
            }
        }
    </script>
@endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Projects table container --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                @if ($projects->isEmpty())

                    {{-- Displayed when the user has no projects --}}
                    <div class="p-6 text-center text-gray-500">
                        You don't have any projects yet.
                    </div>

                @else

                    {{-- Projects table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            {{-- Table header --}}
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase">
                                        Project Name
                                    </th>

                                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase">
                                        Deadline
                                    </th>

                                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase">
                                        Total Tasks
                                    </th>

                                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase">
                                        Completed Tasks
                                    </th>

                                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase">
                                        Show
                                    </th>

                                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase">
                                        Edit
                                    </th>

                                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase">
                                        Delete
                                    </th>
                                </tr>
                            </thead>

                            {{-- Table body --}}
                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach ($projects as $project)

                                    <tr>

                                        {{-- Project name --}}
                                        <td class="px-6 py-4 text-center whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $project->name }}
                                        </td>

                                        {{-- Project deadline --}}
                                        <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-600">
                                            {{ $project->deadline?->format('d M Y') ?? 'No deadline' }}
                                        </td>

                                        {{-- Total number of tasks --}}
                                        <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-600">
                                            {{ $project->tasks_count }}
                                        </td>

                                        {{-- Number of completed tasks --}}
                                        <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-600">
                                            {{ $project->completed_tasks_count }}
                                        </td>

                                        {{-- Show action --}}
                                        <td class="px-6 py-4 text-center text-sm">
                                            <a href="{{ route('projects.show', $project) }}"
                                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                                Show
                                            </a>
                                        </td>

                                        {{-- Edit action --}}
                                        <td class="px-6 py-4 text-center text-sm">
                                            <a href="{{ route('projects.edit', $project) }}"
                                               class="text-blue-600 hover:text-blue-900 font-medium">
                                                Edit
                                            </a>
                                        </td>

                                        {{-- Delete action --}}
                                        <td class="px-6 py-4 text-center text-sm">
                                            <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this project?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-900 font-medium">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                @endif

            </div>

            {{-- Pagination links --}}
            <div class="mt-6">
                {{ $projects->links() }}
            </div>

        </div>
    </div>

</x-app-layout>
