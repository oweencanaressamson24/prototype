<x-app-layout>
    <x-slot name="header">

        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Presentations') }}
            </h2>
            @if (Auth::user()->hasRole('author'))
                <a href="{{ route('presentations.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Submit') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900">
                    <a href="/presentations">
                        <span
                            class="inline-flex items-center rounded-md bg-gray-400/10 px-2 py-1 text-xs font-medium text-gray-400 inset-ring inset-ring-gray-400/20 mb-2">All
                        </span>
                    </a>
                    <a href="/presentations?status=pending">
                        <span
                            class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 inset-ring inset-ring-blue-400/30 mb-2">Pending
                        </span>
                    </a>
                    <a href="/presentations?status=under review">
                        <span
                            class="inline-flex items-center rounded-md bg-yellow-400/10 px-2 py-1 text-xs font-medium text-yellow-500 inset-ring inset-ring-yellow-400/20 mb-2">Under
                            Review
                        </span>
                    </a>
                    <a href="/presentations?status=for revision">
                        <span
                            class="inline-flex items-center rounded-md bg-red-400/10 px-2 py-1 text-xs font-medium text-red-400 inset-ring inset-ring-red-400/20 mb-2">For
                            Revision
                        </span>
                    </a>
                    <a href="/presentations?status=approved">
                        <span
                            class="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 inset-ring inset-ring-green-500/20 mb-2">Approved
                        </span>
                    </a>

                    <div class="overflow-x-auto">
                        <table class="w-full table-auto divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        No.</th>
                                    {{-- <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        College</th> --}}
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Presentation</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Event</th>
                                    {{-- <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Venue</th> --}}
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                        Date Presented</th>
                                    {{-- <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Project</th> --}}
                                    {{-- <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Documents</th> --}}
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                        Status</th>
                                    {{-- @if (!Auth::user()->hasRole('viewer')) --}}
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                        Action</th>
                                    {{-- @endif --}}
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($presentations as $index => $presentation)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 w-px">
                                            {{ $index + 1 }}</td>
                                        {{-- <td class="px-6 py-4 break-words text-sm text-gray-500">
                                            {{ $presentation->college?->college ?? ($presentation->user?->author?->college?->college ?? 'N/A') }}
                                        </td> --}}
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            {{ $presentation->paper_title }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $presentation->event_name }}</td>
                                        {{-- <td class="px-6 py-4 break-words text-sm text-gray-900">
                                            {{ $presentation->venue }}</td> --}}
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $presentation->date_presented }}</td>
                                        {{-- <td class="px-6 py-4 break-words text-sm text-gray-500">
                                            {{ $presentation->project?->project_title }}
                                        </td> --}}
                                        {{-- <td class="px-6 py-4 break-words text-sm text-gray-500">
                                            @foreach ($presentation->documents as $document)
                                                <a href="{{ asset('storage/' . $document->file_path) }}"
                                                    target="_blank"
                                                    class="text-indigo-600 hover:text-indigo-900 hover:underline block truncate"
                                                    title="{{ $document->file_name }}">
                                                    {{ $document->file_name }}
                                                </a>
                                            @endforeach
                                        </td> --}}
                                        <td class="px-6 py-4 text-sm text-gray-500 capitalize">
                                            {{ $presentation->status ?? 'submitted' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium w-px">
                                            @if (Auth::user()->hasRole('editor') && ($presentation->status === 'pending' || $presentation->status === 'revised'))
                                                <form action="{{ route('presentations.review', $presentation->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="text-indigo-600 hover:text-indigo-900 mr-2 bg-transparent border-0 p-0 cursor-pointer font-medium">
                                                        Review
                                                    </button>
                                                </form>
                                            @elseif (Auth::user()->hasRole('author') && $presentation->status === 'for revision')
                                                <a href="{{ route('presentations.revise', $presentation->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 mr-2">Revise</a>
                                            @else
                                                <a href="{{ route('presentations.show', $presentation->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 mr-2">View</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ !Auth::user()->hasRole('viewer') ? 10 : 9 }}"
                                            class="px-6 py-4 text-center text-sm text-gray-500">No presentations
                                            found.
                                        </td>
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
