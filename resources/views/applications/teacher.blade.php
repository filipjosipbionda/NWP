<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Prijave studenata
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @foreach ($tasks as $task)
                <div class="bg-white dark:bg-gray-800 p-6 shadow rounded mb-6">

                    <h3 class="text-lg font-semibold mb-4">
                        Rad: {{ $task->title }}
                    </h3>

                    @if($task->applications->isEmpty())
                        <p>Nema prijavljenih studenata.</p>
                    @else
                        <table class="w-full text-left border-collapse">
                            <thead>
                            <tr>
                                <th class="px-4 py-2 border">Student</th>
                                <th class="px-4 py-2 border">Akcija</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($task->applications as $application)
                                <tr>
                                    <td class="px-4 py-2 border">
                                        {{ $application->student->name }}
                                    </td>

                                    <td class="px-4 py-2 border">
                                        @if(!$application->accepted)
                                            <form action="{{ route('applications.accept', $application->id) }}" method="POST">
                                                @csrf
                                                <button class="px-3 py-1 bg-blue-600 text-white rounded">
                                                    Prihvati
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-green-600 font-semibold">
                                                    Prihvaćen
                                                </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            @endforeach

        </div>
    </div>

</x-app-layout>
