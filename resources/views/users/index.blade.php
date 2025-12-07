<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Popis korisnika') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('status'))
                <div class="mb-4 text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                        <th class="px-4 py-2 border dark:border-gray-600">ID</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Ime</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Email</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Uloga</th>
                        <th class="px-4 py-2 border dark:border-gray-600">Promijeni ulogu</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($users as $user)
                        <tr class="text-gray-800 dark:text-gray-200">
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $user->id }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $user->name }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $user->email }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">{{ $user->role }}</td>
                            <td class="px-4 py-2 border dark:border-gray-700">
                                <form method="POST" action="{{ route('users.updateRole', $user) }}">
                                    @csrf

                                    <select
                                        name="role"
                                        class="p-2 border rounded dark:bg-gray-900 dark:border-gray-700"
                                    >
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="nastavnik" {{ $user->role == 'nastavnik' ? 'selected' : '' }}>Nastavnik</option>
                                        <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Student</option>
                                    </select>

                                    <button
                                        type="submit"
                                        class="ml-2 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                                    >
                                        Spremi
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
