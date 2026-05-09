<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Presentations Stats -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Presentations') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <a href="{{ route('presentations.index') }}">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">
                                {{ __('Total Submissions') }}</div>
                            <div class="mt-2 text-3xl font-bold text-gray-900">{{ $presentationStats['total'] }}</div>
                        </div>
                    </a>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">
                            {{ __('Under Review') }}</div>
                        <div class="mt-2 text-3xl font-bold text-blue-600">{{ $presentationStats['under_review'] }}
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">
                            {{ __('For Revision') }}</div>
                        <div class="mt-2 text-3xl font-bold text-orange-600">
                            {{ $presentationStats['for_revision'] }}
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">
                            {{ __('Approved') }}
                        </div>
                        <div class="mt-2 text-3xl font-bold text-green-600">{{ $presentationStats['approved'] }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Publications Stats -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Publications') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <a href="{{ route('publications.index') }}">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">
                                {{ __('Total Submissions') }}</div>
                            <div class="mt-2 text-3xl font-bold text-gray-900">{{ $publicationStats['total'] }}</div>
                        </div>
                    </a>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">
                            {{ __('Under Review') }}</div>
                        <div class="mt-2 text-3xl font-bold text-blue-600">{{ $publicationStats['under_review'] }}
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">
                            {{ __('For Revision') }}</div>
                        <div class="mt-2 text-3xl font-bold text-orange-600">{{ $publicationStats['for_revision'] }}
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm font-semibold uppercase tracking-wide">{{ __('Approved') }}
                        </div>
                        <div class="mt-2 text-3xl font-bold text-green-600">{{ $publicationStats['approved'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
