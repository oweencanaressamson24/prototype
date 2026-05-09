<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Publication') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('publications.update', $publication->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Article Title -->
                        <div>
                            <x-input-label for="article_title" :value="__('Article Title')" />
                            <x-text-input id="article_title" class="block mt-1 w-full" type="text"
                                name="article_title" :value="old('article_title', $publication->article_title)" required autofocus />
                            <x-input-error :messages="$errors->get('article_title')" class="mt-2" />
                        </div>

                        <!-- Journal Name -->
                        <div class="mt-4">
                            <x-input-label for="journal_name" :value="__('Event Name')" />
                            <x-text-input id="journal_name" class="block mt-1 w-full" type="text" name="journal_name"
                                :value="old('journal_name', $publication->journal_name)" required />
                            <x-input-error :messages="$errors->get('journal_name')" class="mt-2" />
                        </div>

                        <!-- Date Published -->
                        <div class="mt-4">
                            <x-input-label for="date_published" :value="__('Date Presented')" />
                            <x-text-input id="date_published" class="block mt-1 w-full" type="date"
                                name="date_published" :value="old('date_published', $publication->date_published)" required />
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
                                        {{ old('project_id', $publication->project_id) == $project->id ? 'selected' : '' }}>
                                        {{ $project->project_title }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
                        </div>

                        <!-- Existing Documents -->
                        @if ($publication->publication_documents && $publication->publication_documents->count() > 0)
                            <div class="mt-4">
                                <x-input-label :value="__('Existing Documents')" />
                                <ul class="list-disc list-inside text-sm text-gray-600 mt-1 pl-4">
                                    @foreach ($publication->publication_documents as $publication_document)
                                        <li>
                                            <a href="{{ asset('storage/' . $publication_document->file_path) }}"
                                                target="_blank"
                                                class="text-indigo-600 hover:text-indigo-900 hover:underline">
                                                {{ $publication_document->file_name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Add New Supporting Documents -->
                        <div class="mt-4">
                            <x-input-label for="publication_documents" :value="__('Add New Supporting Documents (Optional)')" />
                            <input id="publication_documents" type="file" name="publication_documents[]"
                                class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                                multiple />
                            <x-input-error :messages="$errors->get('publication_documents')" class="mt-2" />
                            <x-input-error :messages="$errors->get('publication_documents.*')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('publications.index') }}"
                                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-4">
                                {{ __('Cancel') }}
                            </a>

                            <x-primary-button>
                                {{ __('Update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
