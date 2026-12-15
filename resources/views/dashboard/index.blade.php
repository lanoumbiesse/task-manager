<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex flex-row gap-6 w-full">

                <!-- My Projects -->
                <div class="flex-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500">
                        My Projects
                    </h3>

                    <p class="mt-2 text-3xl font-bold text-gray-900 text-align-center">
                        {{ $statistics['projectsCount'] }}
                    </p>
                </div>

                <!-- Tasks Assigned to Me -->
                <div class="flex-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500 ">
                        Tasks Assigned to Me
                    </h3>

                    <p class="mt-2 text-3xl font-bold text-gray-900 text-align-center">
                        {{ $statistics['assignedTasksCount'] }}
                    </p>
                </div>

                <!-- My Open Tasks -->
                <div class="flex-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500 ">
                        My Open Tasks
                    </h3>

                    <p class="mt-2 text-3xl font-bold text-gray-900 text-align-center">
                        {{ $statistics['openTasksCount'] }}
                    </p>
                </div>

            </div>

                     {{-- Quick access section --}}
        <div class="mt-8">

            {{-- Section title --}}
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Quick Access
            </h3>

            {{-- Navigation buttons --}}
            <div class="flex flex-row gap-4">

                {{-- Navigate to user's projects --}}
                 <a href="{{ route('projects.index') }}"
                    class="flex-1 text-center px-6 py-4 bg-white text-teal-700
                          font-semibold rounded-lg border border-teal-700 hover:bg-teal-50"">
                    My Projects
                </a>



            {{-- Navigate to user's assigned tasks --}}
                <a href="{{ route('tasks.my-tasks') }}"
                    class="flex-1 text-center px-6 py-4 bg-white text-teal-700
                            font-semibold rounded-lg border border-teal-700 hover:bg-teal-50">
                         My Tasks
                 </a>

                 {{-- My Tags --}}
                <a href="{{ route('tags.index') }}"
                  class="flex-1 text-center px-6 py-4 bg-white text-teal-700
                            font-semibold rounded-lg border border-teal-700 hover:bg-teal-50">
                   Tags
                </a>

            </div>
        </div>

        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
