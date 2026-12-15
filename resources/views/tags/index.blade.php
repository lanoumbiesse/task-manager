<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Tag Management
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Manage all tags available across the application.
                </p>
            </div>

            {{-- Create Tag button --}}
            <a href="{{ route('tags.create') }}"
               class="px-4 py-2 bg-white text-indigo-600 font-semibold border border-indigo-600 rounded-md hover:bg-indigo-50">
                + Create Tag
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success notification --}}
            @if (session('success'))
                <div id="successMessage"
                     class="mb-6 bg-green-100 border border-green-300 text-green-800
                            px-5 py-4 rounded-xl shadow-sm relative overflow-hidden">

                    <div class="flex items-center gap-3">
                        <span class="text-xl">✓</span>
                        <p class="font-semibold">
                            {{ session('success') }}
                        </p>
                    </div>

                    {{-- Notification duration indicator --}}
                    <div id="successProgress"
                         class="absolute bottom-0 left-0 h-1 bg-green-600 w-full">
                    </div>
                </div>
            @endif

            {{-- Tags table --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800">
                        Available Tags
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $tags->count() }} {{ Str::plural('tag', $tags->count()) }} registered.
                    </p>
                </div>

                <div class="p-6 overflow-x-auto">
                    <table id="tagsTable" class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">
                                    #
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">
                                    Tag Name
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">
                                    Created At
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">

                            @forelse ($tags as $tag)
                                <tr class="hover:bg-purple-50 transition duration-150">

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1
                                                     rounded-full text-sm font-semibold
                                                     bg-purple-100 text-purple-800">
                                            {{ $tag->name }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $tag->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-3">

                                            {{-- Edit Tag --}}
                                            <a href="{{ route('tags.edit', $tag) }}"
                                               class="px-3 py-2 bg-blue-100 text-blue-700
                                                      rounded-lg text-sm font-semibold
                                                      hover:bg-blue-200 transition">
                                                Edit
                                            </a>

                                            {{-- Delete Tag --}}
                                            <form action="{{ route('tags.destroy', $tag) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this tag?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 bg-red-100 text-red-700
                                                               rounded-lg text-sm font-semibold
                                                               hover:bg-red-200 transition">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="text-gray-400 text-4xl mb-3">
                                            #
                                        </div>

                                        <p class="text-gray-600 font-semibold">
                                            No tags found.
                                        </p>

                                        <p class="text-sm text-gray-400 mt-1">
                                            Create your first tag to get started.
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

    {{-- DataTables and notification scripts --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Initialize DataTables only when the table exists.
                const tableElement = document.querySelector('#tagsTable');

                if (tableElement && !DataTable.isDataTable(tableElement)) {
                    new DataTable(tableElement, {
                        pageLength: 10,
                        ordering: true,
                        searching: true,
                        language: {
                            search: "Search tags:",
                            lengthMenu: "Show _MENU_ tags",
                            info: "Showing _START_ to _END_ of _TOTAL_ tags",
                            emptyTable: "No tags available",
                            zeroRecords: "No matching tags found",
                            paginate: {
                                previous: "Previous",
                                next: "Next"
                            }
                        },
                        columnDefs: [
                            {
                                orderable: false,
                                searchable: false,
                                targets: [0, 3]
                            }
                        ]
                    });
                }

                // Display the success notification for 8 seconds.
                const message = document.getElementById('successMessage');
                const progress = document.getElementById('successProgress');

                if (message && progress) {

                    // Animate the progress bar.
                    progress.style.transition = 'width 8s linear';

                    setTimeout(() => {
                        progress.style.width = '0%';
                    }, 100);

                    // Hide the notification after 8 seconds.
                    setTimeout(() => {
                        message.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                        message.style.opacity = '0';
                        message.style.transform = 'translateY(-10px)';

                        setTimeout(() => {
                            message.remove();
                        }, 600);

                    }, 8000);
                }

            });
        </script>
    @endpush

</x-app-layout>
