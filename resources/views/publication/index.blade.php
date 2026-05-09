<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Publication') }}
            </h2>
            @if (Auth::user()->hasRole('author'))
                <a href="{{ route('publications.create') }}"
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
                    <a href="/publications">
                        <span
                            class="inline-flex items-center rounded-md bg-gray-400/10 px-2 py-1 text-xs font-medium text-gray-400 inset-ring inset-ring-gray-400/20 mb-2">All
                        </span>
                    </a>
                    <a href="/publications?status=pending">
                        <span
                            class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 inset-ring inset-ring-blue-400/30 mb-2">Pending
                        </span>
                    </a>
                    <a href="/publications?status=under review">
                        <span
                            class="inline-flex items-center rounded-md bg-yellow-400/10 px-2 py-1 text-xs font-medium text-yellow-500 inset-ring inset-ring-yellow-400/20 mb-2">Under
                            Review
                        </span>
                    </a>
                    <a href="/publications?status=for revision">
                        <span
                            class="inline-flex items-center rounded-md bg-red-400/10 px-2 py-1 text-xs font-medium text-red-400 inset-ring inset-ring-red-400/20 mb-2">For
                            Revision
                        </span>
                    </a>
                    <a href="/publications?status=approved">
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
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Article</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Journal</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                        Date Published</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                        Status</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($publications as $index => $publication)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 w-px">
                                            {{ $index + 1 }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            {{ $publication->article_title }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $publication->journal_name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $publication->date_published }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 capitalize">
                                            {{ $publication->status ?? 'submitted' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium w-px">
                                            @if (Auth::user()->hasRole('editor') && ($publication->status === 'pending' || $publication->status === 'revised'))
                                                <form action="{{ route('publications.review', $publication->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="text-indigo-600 hover:text-indigo-900 mr-2 bg-transparent border-0 p-0 cursor-pointer font-medium">
                                                        Review
                                                    </button>
                                                </form>
                                            @elseif (Auth::user()->hasRole('author') && $publication->status === 'for revision')
                                                <a href="{{ route('publications.revise', $publication->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 mr-2">Revise</a>
                                            @else
                                                <a href="{{ route('publications.show', $publication->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 mr-2">View</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ !Auth::user()->hasRole('viewer') ? 10 : 9 }}"
                                            class="px-6 py-4 text-center text-sm text-gray-500">No publications found.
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
