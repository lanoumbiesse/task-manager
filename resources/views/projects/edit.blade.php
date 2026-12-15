
<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                    <a href="{{ route('projects.index') }}"
                       class="hover:text-indigo-600 transition">
                        My Projects
                    </a>

                    <span>/</span>

                    <a href="{{ route('projects.show', $project) }}"
                       class="hover:text-indigo-600 transition">
                        {{ $project->name }}
                    </a>

                    <span>/</span>

                    <span class="text-indigo-600 font-medium">
                        Edit Project
                    </span>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">
                    Edit project
                </h2>
            </div>

            {{-- Back to projects --}}
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center justify-center gap-2
                      px-4 py-2.5 bg-white border border-gray-200
                      rounded-lg text-sm font-semibold text-gray-600
                      shadow-sm hover:bg-gray-50 hover:text-indigo-600
                      transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Projects
            </a>

        </div>
    </x-slot>

    {{-- Main page content --}}
    <div class="min-h-screen bg-gray-50 py-12">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Introductory section --}}
            <div class="mb-8 max-w-2xl">

                <div class="inline-flex items-center gap-2 px-3 py-1.5
                            bg-indigo-50 border border-indigo-100
                            rounded-full text-indigo-700 text-xs font-bold
                            uppercase tracking-wider mb-4">

                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                    Project Settings

                </div>

                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">
                    Keep your project up to date.
                </h1>

                <p class="mt-3 text-gray-500 leading-relaxed">
                    Update your project information, refine its objectives
                    and adjust its target completion date.
                </p>

            </div>

            {{-- Main form card --}}
            <div class="bg-white rounded-2xl border border-gray-200
                        shadow-sm overflow-hidden">

                <form method="POST" action="{{ route('projects.update', $project) }}">

                    @csrf
                    @method('PUT')

                    {{-- Form section header --}}
                    <div class="px-8 py-7 border-b border-gray-100
                                flex items-center gap-4">

                        <div class="w-12 h-12 rounded-xl bg-indigo-50
                                    flex items-center justify-center">

                            <svg class="w-6 h-6 text-indigo-600"
                                 fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>

                            </svg>

                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Project details
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Modify the essential information of your project.
                            </p>
                        </div>

                    </div>

                    {{-- Form fields --}}
                    <div class="px-8 py-8 space-y-8">

                        {{-- Project name --}}
                        <div>

                            <label for="name"
                                   class="block text-sm font-semibold text-gray-800 mb-2">
                                Project name
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $project->name) }}"
                                   required
                                   maxlength="150"
                                   placeholder="e.g. Website Development"
                                   class="w-full px-4 py-3.5 bg-gray-50
                                          border border-gray-200 rounded-xl
                                          text-sm text-gray-800
                                          placeholder-gray-400
                                          focus:bg-white focus:border-indigo-500
                                          focus:ring-4 focus:ring-indigo-50
                                          transition
                                          @error('name') border-red-400 focus:border-red-500 focus:ring-red-50 @enderror">

                            <div class="flex items-start justify-between mt-2 gap-3">

                                <p class="text-xs text-gray-400">
                                    Give your project a clear and recognizable name.
                                </p>

                                @error('name')
                                    <p class="text-xs text-red-600 font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                        {{-- Project description --}}
                        <div>

                            <div class="flex items-center justify-between mb-2">

                                <label for="description"
                                       class="block text-sm font-semibold text-gray-800">
                                    Project description
                                </label>

                                <span class="text-xs font-medium text-gray-400">
                                    OPTIONAL
                                </span>

                            </div>

                            <textarea name="description"
                                      id="description"
                                      rows="5"
                                      placeholder="What is this project about? Describe its goals, scope and expected outcomes..."
                                      class="w-full px-4 py-3.5 bg-gray-50
                                             border border-gray-200 rounded-xl
                                             text-sm text-gray-800
                                             placeholder-gray-400 resize-y
                                             focus:bg-white focus:border-indigo-500
                                             focus:ring-4 focus:ring-indigo-50
                                             transition
                                             @error('description') border-red-400 focus:border-red-500 focus:ring-red-50 @enderror">{{ old('description', $project->description) }}</textarea>

                            @error('description')
                                <p class="text-xs text-red-600 font-medium mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Project deadline --}}
                        <div>

                            <div class="flex items-center justify-between mb-2">

                                <label for="deadline"
                                       class="block text-sm font-semibold text-gray-800">
                                    Target completion date
                                </label>

                                <span class="text-xs font-medium text-gray-400">
                                    OPTIONAL
                                </span>

                            </div>

                            <div class="relative">

                                <input type="date"
                                       name="deadline"
                                       id="deadline"
                                       value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}"
                                       class="w-full px-4 py-3.5 bg-gray-50
                                              border border-gray-200 rounded-xl
                                              text-sm text-gray-800
                                              focus:bg-white focus:border-indigo-500
                                              focus:ring-4 focus:ring-indigo-50
                                              transition
                                              @error('deadline') border-red-400 focus:border-red-500 focus:ring-red-50 @enderror">

                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                Set the date by which you expect the project to be completed.
                            </p>

                            @error('deadline')
                                <p class="text-xs text-red-600 font-medium mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                    {{-- Form footer --}}
                    <div class="px-8 py-6 bg-gray-50 border-t border-gray-100
                                flex flex-col-reverse sm:flex-row
                                sm:items-center sm:justify-between gap-4">

                        <p class="text-xs text-gray-400">
                            <span class="text-red-500">*</span>
                            Required information
                        </p>

                        <div class="flex items-center gap-3">

                            {{-- Cancel --}}
                            <a href="{{ route('projects.show', $project) }}"
                               class="px-5 py-3 rounded-xl border border-gray-200
                                      bg-white text-sm font-semibold text-gray-600
                                      hover:bg-gray-100 hover:text-gray-800
                                      transition">
                                Cancel
                            </a>

                            {{-- Update project --}}
                            <button type="submit"
                                    class="inline-flex items-center justify-center
                                           gap-2 px-6 py-3 rounded-xl
                                           bg-indigo-600 text-white text-sm
                                           font-bold shadow-sm
                                           hover:bg-indigo-700 hover:shadow-md
                                           active:scale-[0.98]
                                           focus:outline-none focus:ring-4
                                           focus:ring-indigo-100 transition">

                                Save Changes

                                <svg class="w-4 h-4" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M5 12h14m-7-7l7 7-7 7"/>
                                </svg>

                            </button>

                        </div>

                    </div>

                </form>

            </div>

            {{-- Additional information --}}
            <div class="mt-6 flex items-start gap-3 px-1">

                <svg class="w-5 h-5 text-indigo-500 flex-shrink-0"
                     fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 9v3m0 4h.01M10.3 3.9L2.8 17.5A2 2 0 004.5 20h15a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>

                </svg>

                <p class="text-xs text-gray-500 leading-relaxed">
                    Changes will be saved to your project.
                    Its tasks, assignments and progress will remain unchanged.
                </p>

            </div>

        </div>

    </div>

</x-app-layout>
