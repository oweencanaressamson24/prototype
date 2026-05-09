<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Projects') }}
            </h2>
            @if (Auth::user()->hasRole('editor'))
                <a href="{{ route('project.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Add') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="overflow-x-auto">
                        <table class="w-full table-auto divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        No.</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        College</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Project Type</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Project Title</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Start</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        End</th>
                                    @if (Auth::user()->hasRole('editor') || Auth::user()->hasRole('admin'))
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($projects as $index => $project)
                                    <tr>
                                        <td class="px-6 py-4 break-words text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 break-words text-sm text-gray-900">
                                            {{ $project->college?->college }}</td>
                                        <td class="px-6 py-4 break-words text-sm text-gray-500">
                                            {{ $project->project_type }}</td>
                                        <td class="px-6 py-4 break-words text-sm text-gray-900">
                                            {{ $project->project_title }}</td>
                                        <td class="px-6 py-4 break-words text-sm text-gray-500">
                                            {{ $project->start_date }}</td>
                                        <td class="px-6 py-4 break-words text-sm text-gray-500">{{ $project->end_date }}
                                        </td>
                                        @if (Auth::user()->hasRole('editor') || Auth::user()->hasRole('admin'))
                                            <td class="px-6 py-4 break-words text-sm font-medium">
                                                <a href="{{ route('project.edit', $project->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
                                                @if (Auth::user()->hasRole('admin'))
                                                    <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ !Auth::user()->hasRole('viewer') ? 7 : 6 }}"
                                            class="px-6 py-4 text-center text-sm text-gray-500">No projects found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
