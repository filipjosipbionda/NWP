<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Uredi projekt: {{ $project->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('projects.update', $project) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Ako je voditelj projekta --}}
                @if(auth()->id() === $project->leader_id)

                    <div class="mb-4">
                        <label class="block font-medium">Naziv</label>
                        <input type="text" name="name" class="w-full border rounded p-2"
                               value="{{ $project->name }}">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Opis</label>
                        <textarea name="description" class="w-full border rounded p-2">{{ $project->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Cijena</label>
                        <input type="number" name="price" class="w-full border rounded p-2"
                               value="{{ $project->price }}">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Datum početka</label>
                        <input type="date" name="start_date" class="w-full border rounded p-2"
                               value="{{ $project->start_date }}">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Datum završetka</label>
                        <input type="date" name="end_date" class="w-full border rounded p-2"
                               value="{{ $project->end_date }}">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Članovi tima</label>

                        <select name="members[]" class="w-full border rounded p-2" multiple>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ $project->members->contains($user->id) ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                @endif

                {{-- Ovo svi mogu mijenjati --}}
                <div class="mb-4">
                    <label class="block font-medium">Obavljeni poslovi</label>
                    <textarea name="completed_tasks" class="w-full border rounded p-2">{{ $project->completed_tasks }}</textarea>
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Spremi promjene
                </button>

            </form>

        </div>
    </div>
</x-app-layout>
s
