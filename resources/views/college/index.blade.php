<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Colleges') }}
            </h2>
            @if (!Auth::user()->hasRole('author') || !Auth::user()->hasRole('viewer'))
                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-college')"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Add') }}
                </button>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="overflow-x-auto">
                        <table class="w-full table-fixed divide-y divide-gray-200">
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
                                        Description</th>
                                    @if (!Auth::user()->hasRole('viewer'))
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($colleges as $index => $item)
                                    <tr>
                                        <td class="px-6 py-4 break-words text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 break-words text-sm text-gray-500">{{ $item->college }}
                                        </td>
                                        <td class="px-6 py-4 break-words text-sm text-gray-900">{{ $item->description }}
                                        </td>
                                        @if (!Auth::user()->hasRole('viewer') || !Auth::user()->hasRole('author'))
                                            <td class="px-6 py-4 break-words text-sm font-medium">
                                                <a href="#"
                                                    class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
                                                @if (Auth::user()->hasRole('admin'))
                                                    <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ !Auth::user()->hasRole('viewer') || !Auth::user()->hasRole('author') ? 4 : 3 }}"
                                            class="px-6 py-4 text-center text-sm text-gray-500">No colleges found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Add College Modal -->
    <x-modal name="add-college" :show="$errors->isNotEmpty()" focusable>
        <form method="POST" action="{{ route('college.store') }}" class="p-6">
            @csrf

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Add College') }}
            </h2>

            <div class="mt-6">
                <x-input-label for="college" :value="__('College')" />
                <x-text-input id="college" name="college" type="text" class="mt-1 block w-full" :value="old('college')"
                    required autofocus />
                <x-input-error :messages="$errors->get('college')" class="mt-2" />
            </div>

            <div class="mt-6">
                <x-input-label for="description" :value="__('Description')" />

                <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                    :value="old('description')" required autofocus />
                {{-- <textarea id="description" name="description"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    rows="3" required>{{ old('description') }}</textarea> --}}
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ms-3">
                    {{ __('Save') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
