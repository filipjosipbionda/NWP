<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Moji projekti') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">

        {{-- Projekti gdje sam voditelj --}}
        <h3 class="text-2xl font-bold mb-4 text-white">Projekti koje sam otvorio</h3>

        @forelse ($myProjects as $project)
            <div class="bg-gray-800 rounded p-4 mb-3 shadow">
                <a href="{{ route('projects.show', $project) }}" class="text-xl font-semibold text-white">
                    {{ $project->name }}
                </a>
                <p class="text-gray-400">{{ $project->description }}</p>
            </div>
        @empty
            <p class="text-gray-400">Nema projekata koje si otvorio.</p>
        @endforelse

        <hr class="my-6 border-gray-600">

        {{-- Projekti gdje sam član --}}
        <h3 class="text-2xl font-bold mb-4 text-white">Projekti na kojima sam član</h3>

        @forelse ($memberProjects as $project)
            <div class="bg-gray-800 rounded p-4 mb-3 shadow">
                <a href="{{ route('projects.show', $project) }}" class="text-xl font-semibold text-white">
                    {{ $project->name }}
                </a>
                <p class="text-gray-400">{{ $project->description }}</p>
            </div>
        @empty
            <p class="text-gray-400">Nema projekata na kojima si član.</p>
        @endforelse

        <div class="mt-6">
            <a href="{{ route('projects.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Novi projekt
            </a>
        </div>

    </div>
</x-app-layout>
