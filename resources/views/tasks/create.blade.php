<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('tasks.create_heading') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-300">
                            {{ __('tasks.title') }}
                        </label>
                        <input type="text" name="title" class="w-full mt-1 p-2 rounded border" />
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-300">
                            {{ __('tasks.title_en') }}
                        </label>
                        <input type="text" name="title_en" class="w-full mt-1 p-2 rounded border" />
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-300">
                            {{ __('tasks.description') }}
                        </label>
                        <textarea name="description" class="w-full mt-1 p-2 rounded border"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-300">
                            {{ __('tasks.study_type') }}
                        </label>
                        <select name="study_type" class="w-full mt-1 p-2 rounded border">
                            <option value="stručni">{{ __('tasks.study_type_strucni') }}</option>
                            <option value="preddiplomski">{{ __('tasks.study_type_preddiplomski') }}</option>
                            <option value="diplomski">{{ __('tasks.study_type_diplomski') }}</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        {{ __('tasks.save') }}
                    </button>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
