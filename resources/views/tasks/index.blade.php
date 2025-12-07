<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dostupni radovi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                        <th class="px-4 py-2 border dark:border-gray-600">Naziv rada</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Naziv EN</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Opis</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Tip studija</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Nastavnik</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($tasks as $task)
                        <tr class="text-gray-800 dark:text-gray-200">
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $task->title }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $task->title_en }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $task->description }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $task->study_type }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $task->user->name }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">
                                <form method="POST" action="{{ route('applications.store', $task->id) }}">
                                    @csrf
                                    <button class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                                        Prijavi se
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>

        </div>
    </div>

</x-app-layout>
