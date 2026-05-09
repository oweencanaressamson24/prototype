<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Project') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('project.update', $project->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- College -->
                        <div>
                            <x-input-label for="college_id" :value="__('College')" />
                            <select id="college_id" name="college_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required autofocus>
                                <option value="" disabled
                                    {{ old('college_id', $project->college_id) == '' ? 'selected' : '' }}>
                                    {{ __('Select a College') }}</option>
                                @foreach (\App\Models\College::all() as $college)
                                    <option value="{{ $college->id }}"
                                        {{ old('college_id', $project->college_id) == $college->id ? 'selected' : '' }}>
                                        {{ $college->college }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('college_id')" class="mt-2" />
                        </div>

                        <!-- Project Type -->
                        <div class="mt-4">
                            <x-input-label for="project_type" :value="__('Project Type')" />
                            <select id="project_type" name="project_type"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required>
                                <option value="" disabled
                                    {{ old('project_type', $project->project_type) == '' ? 'selected' : '' }}>
                                    {{ __('Select a Project Type') }}</option>
                                <option value="Research"
                                    {{ old('project_type', $project->project_type) == 'Research' ? 'selected' : '' }}>
                                    {{ __('Research') }}</option>
                                <option value="Extension"
                                    {{ old('project_type', $project->project_type) == 'Extension' ? 'selected' : '' }}>
                                    {{ __('Extension') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('project_type')" class="mt-2" />
                        </div>

                        <!-- Project Title -->
                        <div class="mt-4">
                            <x-input-label for="project_title" :value="__('Project Title')" />
                            <x-text-input id="project_title" class="block mt-1 w-full" type="text"
                                name="project_title" :value="old('project_title', $project->project_title)" required />
                            <x-input-error :messages="$errors->get('project_title')" class="mt-2" />
                        </div>

                        <!-- Start Date -->
                        <div class="mt-4 flex gap-4">
                            <div class="w-1/2">
                                <x-input-label for="start_date" :value="__('Start Date')" />
                                <x-text-input id="start_date" class="block mt-1 w-full" type="date" name="start_date"
                                    :value="old('start_date', $project->start_date)" required />
                                <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                            </div>

                            <!-- End Date -->
                            <div class="w-1/2">
                                <x-input-label for="end_date" :value="__('End Date')" />
                                <x-text-input id="end_date" class="block mt-1 w-full" type="date" name="end_date"
                                    :value="old('end_date', $project->end_date)" required />
                                <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('project.index') }}"
                                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-4">
                                {{ __('Cancel') }}
                            </a>

                            <x-primary-button>
                                {{ __('Save Project') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
