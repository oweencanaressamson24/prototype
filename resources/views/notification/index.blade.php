<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notifications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <ul class="divide-y divide-gray-200 px-4">
                        @forelse ($notifications as $notification)
                            <li
                                class="flex items-center hover:bg-gray-50 transition duration-150 ease-in-out px-4 -mx-4 rounded-md {{ $notification->read_at ? 'opacity-75' : 'bg-blue-50 font-semibold' }}">
                                <a href="{{ route('notifications.show', $notification->id) }}"
                                    class="py-4 flex flex-1 items-center w-full">
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $notification->data['message'] ?? 'New notification' }}
                                        </p>
                                        @if (isset($notification->data['paper_title']))
                                            <p class="text-sm text-gray-500">
                                                {{ $notification->data['paper_title'] }}
                                            </p>
                                        @endif
                                        @if (isset($notification->data['event_name']))
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                Event: {{ $notification->data['event_name'] }}
                                            </p>
                                        @endif
                                        @if (isset($notification->data['article_title']))
                                            <p class="text-sm text-gray-500">
                                                {{ $notification->data['article_title'] }}
                                            </p>
                                        @endif
                                        @if (isset($notification->data['journal_name']))
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                Journal: {{ $notification->data['journal_name'] }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500 pr-4">
                                        <time
                                            datetime="{{ $notification->created_at }}">{{ $notification->created_at->diffForHumans() }}</time>
                                    </div>
                                </a>
                                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST"
                                    class="ml-2"
                                    onsubmit="return confirm('Are you sure you want to delete this notification?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 focus:outline-none"
                                        title="Delete Notification">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="py-4 text-center text-gray-500 text-sm">
                                You have no notifications.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
