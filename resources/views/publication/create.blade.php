<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Submit Publication') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('publications.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Article Title -->
                        <div>
                            <x-input-label for="article_title" :value="__('Article Title')" />
                            <x-text-input id="article_title" class="block mt-1 w-full" type="text"
                                name="article_title" :value="old('article_title')" required autofocus />
                            <x-input-error :messages="$errors->get('article_title')" class="mt-2" />
                        </div>

                        <!-- Journal Name -->
                        <div class="mt-4">
                            <x-input-label for="journal_name" :value="__('Journal Name')" />
                            <x-text-input id="journal_name" class="block mt-1 w-full" type="text" name="journal_name"
                                :value="old('journal_name')" required />
                            <x-input-error :messages="$errors->get('journal_name')" class="mt-2" />
                        </div>

                        <!-- Date Published -->
                        <div class="mt-4">
                            <x-input-label for="date_published" :value="__('Date Published')" />
                            <x-text-input id="date_published" class="block mt-1 w-full" type="date"
                                name="date_published" :value="old('date_published')" required />
                            <x-input-error :messages="$errors->get('date_published')" class="mt-2" />
                        </div>

                        <!-- Project -->
                        <div class="mt-4">
                            <x-input-label for="project_id" :value="__('Project')" />
                            <select id="project_id" name="project_id"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required>
                                <option value="">Select a project</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->project_title }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
                        </div>

                        <!-- Supporting Documents -->
                        <div class="mt-4">
                            <x-input-label for="publication_documents" :value="__('Supporting Documents')" />
                            <input id="publication_documents" type="file" name="publication_documents[]"
                                class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                                multiple required />
                            <x-input-error :messages="$errors->get('publication_documents')" class="mt-2" />
                            <x-input-error :messages="$errors->get('publication_documents.*')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('publications.index') }}"
                                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-4">
                                {{ __('Cancel') }}
                            </a>

                            <x-primary-button>
                                {{ __('Submit') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
