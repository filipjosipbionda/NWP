<x-app-layout>

    <h1 class="text-3xl font-bold mb-4">{{ $project->name }}</h1>

    <p><strong>Opis:</strong> {{ $project->description }}</p>
    <p><strong>Cijena:</strong> {{ $project->price }} €</p>
    <p><strong>Obavljeni poslovi:</strong> {{ $project->completed_tasks }}</p>
    <p><strong>Početak:</strong> {{ $project->start_date }}</p>
    <p><strong>Završetak:</strong> {{ $project->end_date }}</p>

    <p><strong>Voditelj projekta:</strong> {{ $project->leader->name }}</p>

    <p class="mt-4 font-semibold">Članovi tima:</p>
    <ul>
        @foreach($project->members as $member)
            <li>- {{ $member->name }}</li>
        @endforeach
    </ul>

    <a href="{{ route('projects.edit', $project) }}"
       class="bg-blue-600 text-white px-4 py-2 rounded block w-max mt-6">
        Uredi projekt
    </a>

</x-app-layout>
