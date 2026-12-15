 <x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-purple-100 rounded-xl">
                <span class="text-2xl">🏷️</span>
            </div>
            <div>
                <h2 class="font-bold text-2xl text-gray-800">
                    Create New Tag
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Add a new tag to organize tasks across the application.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 via-purple-50 to-gray-100 py-12">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Main card --}}
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">

                {{-- Card header --}}
                <div class="relative bg-gradient-to-r from-purple-700 to-indigo-600 px-8 py-8">

                    <div class="absolute top-0 right-0 opacity-10 text-9xl -mt-8 -mr-4">
                        🏷️
                    </div>

                    <div class="relative">
                        <span class="inline-flex items-center px-3 py-1 rounded-full
                                     bg-white/20 text-white text-xs font-bold uppercase tracking-wider">
                            Tag Management
                        </span>

                        <h3 class="text-2xl font-bold text-white mt-3">
                            Create a New Tag
                        </h3>

                        <p class="text-purple-100 text-sm mt-2">
                            Define a name that will help categorize and organize tasks.
                        </p>
                    </div>
                </div>

                {{-- Form --}}
                <form action="{{ route('tags.store') }}"
                      method="POST"
                      class="p-8 sm:p-10">

                    @csrf

                    {{-- Information section --}}
                    <div class="mb-8 p-5 bg-purple-50 border border-purple-100 rounded-2xl">
                        <p class="text-xs font-bold text-purple-600 uppercase tracking-wider mb-2">
                            New tag
                        </p>

                        <div class="flex items-center gap-3">
                            <span class="text-2xl">✨</span>
                            <p class="text-sm text-purple-900 font-medium">
                                Create a reusable tag available to all users.
                            </p>
                        </div>
                    </div>

                    {{-- Tag name --}}
                    <div>
                        <label for="name"
                               class="block text-sm font-bold text-gray-700 mb-3">
                            Tag Name
                            <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-purple-500">
                                🏷️
                            </span>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="e.g. Urgent, Development, Bug Fix"
                                class="w-full pl-12 pr-4 py-4 rounded-xl border-2 border-gray-200
                                       bg-gray-50 text-gray-800 font-medium
                                       focus:bg-white focus:border-purple-500
                                       focus:ring-4 focus:ring-purple-100
                                       transition duration-200
                                       @error('name') border-red-500 focus:border-red-500 focus:ring-red-100 @enderror"
                                required
                                autofocus
                            >
                        </div>

                        @error('name')
                            <div class="mt-3 flex items-center gap-2 text-sm text-red-600">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror

                        <p class="text-xs text-gray-400 mt-3">
                            Choose a short, clear and descriptive name.
                        </p>
                    </div>

                    {{-- Form actions --}}
                    <div class="flex flex-col-reverse sm:flex-row justify-between
                                items-center gap-4 mt-12 pt-8 border-t border-gray-100">

                        <a href="{{ route('tags.index') }}"
                           style="background-color: #f3f4f6; color: #374151;"
                           class="w-full sm:w-auto inline-flex justify-center items-center
                                  px-6 py-3.5 font-bold rounded-xl
                                  hover:bg-gray-200 transition duration-200">
                            ← Cancel
                        </a>

                        <button type="submit"
                                style="background-color: #6d28d9; color: #ffffff;"
                                class="w-full sm:w-auto inline-flex justify-center items-center
                                       px-8 py-3.5 font-bold rounded-xl shadow-lg
                                       hover:shadow-xl hover:-translate-y-0.5
                                       transition duration-200">
                            ✓ Create Tag
                        </button>

                    </div>

                </form>
            </div>

            {{-- Bottom information --}}
            <p class="text-center text-sm text-gray-400 mt-6">
                Tags can be reused across multiple tasks.
            </p>

        </div>
    </div>

</x-app-layout>
