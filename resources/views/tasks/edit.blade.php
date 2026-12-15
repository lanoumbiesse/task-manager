
<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Task Management
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Edit task: {{ $task->title }}
                </p>
            </div>

            {{-- Return to the task details --}}
            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
               class="inline-flex items-center justify-center px-4 py-2
                      bg-white border border-gray-300 rounded-lg
                      text-sm font-semibold text-gray-700
                      hover:bg-gray-50 transition">
                Back to Task
            </a>
        </div>
    </x-slot>

    {{-- Main page content --}}
    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Form card --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                {{-- Card heading --}}
                <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-800">
                        Update Task
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Modify the task information below.
                    </p>
                </div>

                {{-- Task update form --}}
                <form method="POST"
                      action="{{ route('projects.tasks.update', [$project, $task]) }}"
                      class="p-6 space-y-6">

                    @csrf
                    @method('PUT')

                    {{-- Task title --}}
                    <div>
                        <label for="title"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Task Title <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $task->title) }}"
                               required
                               maxlength="255"
                               placeholder="Enter the task title"
                               class="w-full rounded-lg border-gray-300 shadow-sm
                                      focus:border-indigo-500 focus:ring-indigo-500">

                        @error('title')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Task description --}}
                    <div>
                        <label for="description"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Description
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Describe the task..."
                                  class="w-full rounded-lg border-gray-300 shadow-sm
                                         focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status and priority --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        {{-- Task status --}}
                        <div>
                            <label for="status"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>

                            <select id="status"
                                    name="status"
                                    required
                                    class="w-full rounded-lg border-gray-300 shadow-sm
                                           focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="todo"
                                    @selected(old('status', $task->status) === 'todo')>
                                    To Do
                                </option>

                                <option value="in_progress"
                                    @selected(old('status', $task->status) === 'in_progress')>
                                    In Progress
                                </option>

                                <option value="done"
                                    @selected(old('status', $task->status) === 'done')>
                                    Done
                                </option>

                            </select>

                            @error('status')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Task priority --}}
                        <div>
                            <label for="priority"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Priority <span class="text-red-500">*</span>
                            </label>

                            <select id="priority"
                                    name="priority"
                                    required
                                    class="w-full rounded-lg border-gray-300 shadow-sm
                                           focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="low"
                                    @selected(old('priority', $task->priority) === 'low')>
                                    Low
                                </option>

                                <option value="medium"
                                    @selected(old('priority', $task->priority) === 'medium')>
                                    Medium
                                </option>

                                <option value="high"
                                    @selected(old('priority', $task->priority) === 'high')>
                                    High
                                </option>

                            </select>

                            @error('priority')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Due date and assigned user --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        {{-- Due date --}}
                        <div>
                            <label for="due_date"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Due Date
                            </label>

                            <input type="date"
                                   id="due_date"
                                   name="due_date"
                                   value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                                   class="w-full rounded-lg border-gray-300 shadow-sm
                                          focus:border-indigo-500 focus:ring-indigo-500">

                            @error('due_date')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Assigned user --}}
                        <div>
                            <label for="assigned_to"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Assign To
                            </label>

                            <select id="assigned_to"
                                    name="assigned_to"
                                    class="w-full rounded-lg border-gray-300 shadow-sm
                                           focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="">Unassigned</option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        @selected((string) old('assigned_to', $task->assigned_to) === (string) $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('assigned_to')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Task tags --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Tags
                        </label>

                        {{-- Display available tags as multiple checkboxes --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3
                                    p-4 bg-gray-50 border border-gray-200 rounded-lg">

                            @foreach ($tags as $tag)
                                <label for="tag_{{ $tag->id }}"
                                       class="flex items-center gap-3 p-3 bg-white
                                              border border-gray-200 rounded-lg
                                              cursor-pointer hover:border-indigo-400
                                              hover:bg-indigo-50 transition">

                                    <input type="checkbox"
                                           id="tag_{{ $tag->id }}"
                                           name="tags[]"
                                           value="{{ $tag->id }}"
                                           @checked(in_array(
                                               $tag->id,
                                               old('tags', $task->tags->pluck('id')->all())
                                           ))
                                           class="rounded border-gray-300 text-indigo-600
                                                  shadow-sm focus:ring-indigo-500">

                                    <span class="text-sm font-medium text-gray-700">
                                        {{ $tag->name }}
                                    </span>

                                </label>
                            @endforeach

                        </div>

                        <p class="text-xs text-gray-500 mt-2">
                            Select one or more tags for this task.
                        </p>

                        @error('tags')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror

                        @error('tags.*')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Form actions --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-5 border-t border-gray-100">

                        <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                           class="inline-flex items-center justify-center px-5 py-2.5
                                  bg-white border border-gray-300 rounded-lg
                                  text-sm font-semibold text-gray-700
                                  hover:bg-gray-50 transition">
                            Cancel
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center px-5 py-2.5
                                       bg-indigo-600 text-white rounded-lg
                                       text-sm font-semibold shadow-sm
                                       hover:bg-indigo-700 transition">
                            Update Task
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
