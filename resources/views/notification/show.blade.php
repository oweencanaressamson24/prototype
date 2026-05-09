<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notification Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ $notification->data['message'] ?? 'Notification' }}</h3>

                    <div class="mb-6 space-y-2">
                        @if (isset($notification->data['paper_title']))
                            <p class="text-sm text-gray-600"><span class="font-semibold">Title:</span>
                                {{ $notification->data['paper_title'] }}</p>
                        @endif
                        @if (isset($notification->data['event_name']))
                            <p class="text-sm text-gray-600"><span class="font-semibold">Event:</span>
                                {{ $notification->data['event_name'] }}</p>
                        @endif
                        @if (isset($notification->data['article_title']))
                            <p class="text-sm text-gray-600"><span class="font-semibold">Title:</span>
                                {{ $notification->data['article_title'] }}</p>
                        @endif
                        @if (isset($notification->data['journal_name']))
                            <p class="text-sm text-gray-600"><span class="font-semibold">Journal:</span>
                                {{ $notification->data['journal_name'] }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-4">Received:
                            {{ $notification->created_at->format('F j, Y, g:i a') }}
                            ({{ $notification->created_at->diffForHumans() }})</p>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3 border-t pt-4">
                        @if (isset($notification->data['presentation_id']))
                            @php
                                $presentation = \App\Models\Presentation::find($notification->data['presentation_id']);
                            @endphp
                            @if ($presentation)
                                @if (auth()->user()->hasRole('author') && $presentation->status === 'for revision')
                                    <a href="{{ route('presentations.revise', $presentation->id) }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Revise Presentation
                                    </a>
                                @elseif (auth()->user()->hasRole('editor') && in_array($presentation->status ?? 'pending', ['pending', 'revised']))
                                    <form action="{{ route('presentations.review', $presentation->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Review Presentation
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('presentations.show', $presentation->id) }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        View Presentation
                                    </a>
                                @endif
                            @endif
                        @elseif (isset($notification->data['publication_id']))
                            @php
                                $publication = \App\Models\Publication::find($notification->data['publication_id']);
                            @endphp
                            @if ($publication)
                                @if (auth()->user()->hasRole('author') && $publication->status === 'for revision')
                                    <a href="{{ route('publications.revise', $publication->id) }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Revise Publication
                                    </a>
                                @elseif (auth()->user()->hasRole('editor') && in_array($publication->status ?? 'pending', ['pending', 'revised']))
                                    <form action="{{ route('publications.review', $publication->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Review Publication
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('publications.show', $publication->id) }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        View Publication
                                    </a>
                                @endif
                            @endif
                        @endif

                        <a href="{{ route('notifications.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            Back to Notifications
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
